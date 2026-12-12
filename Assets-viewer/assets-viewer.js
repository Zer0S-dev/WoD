import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { FBXLoader } from 'three/addons/loaders/FBXLoader.js';

const canvas = document.querySelector('#stage');
const status = document.querySelector('#status');
const select = document.querySelector('#modelSelect');
const emptyState = document.querySelector('#emptyState');
const pauseButton = document.querySelector('#pauseButton');
const randomButton = document.querySelector('#randomButton');
const debugButton = document.querySelector('#debugButton');
const debugPanel = document.querySelector('#debugPanel');

const scene = new THREE.Scene();
scene.background = null;

const camera = new THREE.PerspectiveCamera(35, 1, 0.01, 1000);
camera.position.set(0, 1.5, 5);

// Limit the drawing resolution: high-DPI screens otherwise render far more
// pixels than the viewer needs, with a large GPU cost.
const renderer = new THREE.WebGLRenderer({
  canvas,
  antialias: true,
  alpha: true,
  powerPreference: 'high-performance'
});
renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
renderer.outputColorSpace = THREE.SRGBColorSpace;
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1;

// Ombres réelles avec filtrage doux.
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;

const controls = new OrbitControls(camera, renderer.domElement);
controls.enableDamping = true;
controls.target.set(0, 1, 0);
controls.minDistance = 0.3;
controls.maxDistance = 30;

scene.add(new THREE.HemisphereLight(0xffffff, 0x626b7a, 1.6));

const keyLight = new THREE.DirectionalLight(0xffffff, 3);
keyLight.position.set(4, 8, 5);
keyLight.castShadow = true;
keyLight.target.position.set(0, 1, 0);

// Réglages de la caméra d'ombre : zone centrée sur le personnage.
keyLight.shadow.mapSize.set(2048, 2048);
keyLight.shadow.camera.left = -4;
keyLight.shadow.camera.right = 4;
keyLight.shadow.camera.top = 4;
keyLight.shadow.camera.bottom = -4;
keyLight.shadow.camera.near = 0.1;
keyLight.shadow.camera.far = 25;
keyLight.shadow.bias = -0.00015;
keyLight.shadow.normalBias = 0.025;
keyLight.shadow.radius = 4;
keyLight.target.updateMatrixWorld();

scene.add(keyLight);
scene.add(keyLight.target);

// Plan de réception : transparent, il ne montre que les ombres projetées.
// Il est très légèrement sous Y=0 pour éviter les conflits avec les pieds.
const shadowGround = new THREE.Mesh(
  new THREE.PlaneGeometry(200, 200),
  new THREE.ShadowMaterial({ color: 0x000000, opacity: 0.32 })
);
shadowGround.name = 'ShadowReceivingGround';
shadowGround.rotation.x = -Math.PI / 2;
shadowGround.position.y = -0.003;
shadowGround.receiveShadow = true;
shadowGround.renderOrder = 1;
scene.add(shadowGround);
const fillLight = new THREE.DirectionalLight(0x9dbbff, 1.1);
fillLight.position.set(-5, 3, -4);
scene.add(fillLight);

let currentModel = null;
let currentAnchor = null;
let mixer = null;
let clips = [];
let activeAction = null;
let currentType = '';
let isPaused = false;
let randomMode = false;
let randomTimer = null;
let initialCamera = null;
let modelGeneration = 0;
let renderRequest = 0;
let debugMode = false;
let debugBox = null;
let debugGrid = null;
let debugOrigin = null;

const aliases = {
  idle: ['idle', 'standing', 'stand', 'breath'],
  walk: ['walk', 'walking'],
  run: ['run', 'running'],
  jump: ['jump', 'jumping']
};
const weights = [
  { type: 'walk', weight: 45 },
  { type: 'idle', weight: 20 },
  { type: 'jump', weight: 5 },
  { type: 'run', weight: 25 },
  { type: 'pause', weight: 5 }
];
const durations = {
  walk: [3000, 8000],
  idle: [2000, 5000],
  run: [3000, 8000],
  pause: [1000, 3000]
};
const actionButtons = [...document.querySelectorAll('[data-action]')];
const zoomButtons = ['zoomOut', 'zoomIn', 'zoomReset'].map(id => document.getElementById(id));

function setStatus(message) {
  status.textContent = message;
}

function setControlsEnabled(enabled) {
  pauseButton.disabled = !enabled;
  randomButton.disabled = !enabled;
  zoomButtons.forEach(button => button.disabled = !enabled);
}

function requestRender() {
  if (!renderRequest && !document.hidden) {
    renderRequest = requestAnimationFrame(renderFrame);
  }
}

function stopRandomTimer() {
  if (randomTimer) clearTimeout(randomTimer);
  randomTimer = null;
}

function stopRandom() {
  randomMode = false;
  stopRandomTimer();
  randomButton.classList.remove('active');
}

function findClip(type) {
  const names = aliases[type];
  return clips.find(clip => names.some(alias => clip.name.toLowerCase().includes(alias)));
}

function updateActionButtons() {
  actionButtons.forEach(button => {
    const clip = findClip(button.dataset.action);
    button.disabled = !clip;
    button.classList.toggle('active', !!clip && activeAction?.getClip() === clip);
  });
  randomButton.disabled = !currentModel || clips.length === 0;
}

function playAnimation(type) {
  const clip = findClip(type);
  if (!clip || !mixer) return false;

  const next = mixer.clipAction(clip);
  next.reset();
  next.enabled = true;
  next.setLoop(type === 'jump' ? THREE.LoopOnce : THREE.LoopRepeat, type === 'jump' ? 1 : Infinity);
  next.clampWhenFinished = type === 'jump';

  // Ne pas mélanger deux clips dont les racines peuvent avoir des hauteurs
  // différentes : le fondu faisait remonter/descendre le personnage à chaque
  // transition Random. On arrête l'ancien clip avant d'évaluer le nouveau.
  if (activeAction && activeAction !== next) activeAction.stop();
  next.play();

  activeAction = next;
  currentType = type;
  isPaused = false;
  mixer.timeScale = 1;

  // Appliquer la première pose du clip avant de recalculer le sol.
  // Les animations de saut gardent leur déplacement vertical volontaire.
  mixer.update(0);
  if (type !== 'jump') alignModelToGround();
  pauseButton.textContent = 'Pause';
  updateActionButtons();
  setStatus(randomMode ? 'Random actif — ' + clip.name : 'Animation : ' + clip.name);
  requestRender();
  return true;
}

function chooseRandom() {
  const total = weights.reduce((sum, item) => sum + item.weight, 0);
  let value = Math.random() * total;
  for (const item of weights) {
    value -= item.weight;
    if (value < 0) return item.type;
  }
  return 'walk';
}

function randomDuration(type) {
  const range = durations[type];
  return range[0] + Math.random() * (range[1] - range[0]);
}

function scheduleRandom() {
  stopRandomTimer();
  if (!randomMode || isPaused) return;

  const type = chooseRandom();
  if (type === 'pause') {
    if (activeAction) activeAction.stop();
    activeAction = null;
    currentType = 'pause';
    setStatus('Random — pause');
    requestRender();
    randomTimer = setTimeout(scheduleRandom, randomDuration('pause'));
    return;
  }

  if (!playAnimation(type)) {
    randomTimer = setTimeout(scheduleRandom, 250);
    return;
  }
  if (type !== 'jump') randomTimer = setTimeout(scheduleRandom, randomDuration(type));
}

function disposeModel(model) {
  if (!model) return;
  const geometries = new Set();
  const materials = new Set();
  const textures = new Set();

  model.traverse(object => {
    if (!object.isMesh) return;
    if (object.geometry) geometries.add(object.geometry);
    for (const material of (Array.isArray(object.material) ? object.material : [object.material])) {
      if (!material) continue;
      materials.add(material);
      for (const value of Object.values(material)) {
        if (value?.isTexture) textures.add(value);
      }
    }
  });

  geometries.forEach(geometry => geometry.dispose());
  materials.forEach(material => material.dispose());
  textures.forEach(texture => texture.dispose());
}

function clearCurrentModel() {
  stopRandom();
  clearDebugHelpers();
  if (mixer) {
    mixer.stopAllAction();
    mixer = null;
  }
  if (currentModel) {
    if (currentAnchor) scene.remove(currentAnchor);
    else scene.remove(currentModel);
    disposeModel(currentModel);
  }

  currentModel = null;
  currentAnchor = null;
  clips = [];
  activeAction = null;
  currentType = '';
  isPaused = false;
  initialCamera = null;
  updateActionButtons();
  requestRender();
}

function clearDebugHelpers() {
  for (const helper of [debugBox, debugGrid, debugOrigin]) {
    if (helper) { scene.remove(helper); helper.geometry?.dispose?.(); helper.material?.dispose?.(); }
  }
  debugBox = debugGrid = debugOrigin = null;
  debugPanel.hidden = true;
}

function getWorldModelBounds() {
  const target = currentAnchor || currentModel;
  if (!target) return null;
  target.updateWorldMatrix(true, true);
  return new THREE.Box3().setFromObject(target, true);
}

function alignModelToGround() {
  if (!currentAnchor || !currentModel) return;
  const bounds = getWorldModelBounds();
  if (!bounds || !Number.isFinite(bounds.min.y)) return;

  // Corrige aussi les translations verticales appliquées à la racine
  // par certaines animations (notamment Idle/Walk/Run).
  currentAnchor.position.y -= bounds.min.y;
  currentAnchor.updateWorldMatrix(true, true);
}

function updateDebugInfo(bounds) {
  if (!debugMode || !currentModel || !bounds) return;
  const size = bounds.getSize(new THREE.Vector3());
  const center = bounds.getCenter(new THREE.Vector3());
  debugPanel.textContent = [
    'DEBUG GÉOMÉTRIE',
    `Bounds min Y : ${bounds.min.y.toFixed(5)}`,
    `Bounds max Y : ${bounds.max.y.toFixed(5)}`,
    `Hauteur : ${size.y.toFixed(5)}`,
    `Centre Y : ${center.y.toFixed(5)}`,
    `Écart bas modèle / sol : ${bounds.min.y.toFixed(5)}`,
    `Décalage ancre Y : ${(currentAnchor?.position.y ?? 0).toFixed(5)}`,
    `Échelle Y : ${currentModel.scale.y.toFixed(5)}`,
    'Rouge = Y 0 | Jaune = boîte modèle'
  ].join('\n');
}

function setDebugMode(enabled) {
  debugMode = enabled;
  debugButton.textContent = enabled ? 'Debug : ON' : 'Debug : OFF';
  debugButton.classList.toggle('active', enabled);
  clearDebugHelpers();
  if (!enabled || !currentModel) { requestRender(); return; }
  debugBox = new THREE.BoxHelper(currentAnchor || currentModel, 0xffd34e);
  scene.add(debugBox);
  debugGrid = new THREE.GridHelper(10, 20, 0xff5555, 0x884444);
  debugGrid.position.y = 0;
  scene.add(debugGrid);
  debugOrigin = new THREE.AxesHelper(0.5);
  debugOrigin.position.set(0, 0.015, 0);
  scene.add(debugOrigin);
  debugPanel.hidden = false;
  updateDebugInfo(getWorldModelBounds());
  requestRender();
}

debugButton.addEventListener('click', () => setDebugMode(!debugMode));

function frameModel(model, anchor) {
  // Mesurer le modèle dans sa pose importée, avant de lancer les animations.
  model.updateMatrixWorld(true);

  const originalBounds = new THREE.Box3().setFromObject(model, true);
  const originalSize = originalBounds.getSize(new THREE.Vector3());
  const originalCenter = originalBounds.getCenter(new THREE.Vector3());

  // Normaliser la taille du modèle.
  const maxDim = Math.max(originalSize.x, originalSize.y, originalSize.z) || 1;
  const scale = 2.2 / maxDim;
  model.scale.multiplyScalar(scale);

  // Centrer le personnage horizontalement, sans toucher à son origine verticale.
  model.position.x -= originalCenter.x * scale;
  model.position.z -= originalCenter.z * scale;
  model.updateMatrixWorld(true);

  // Le décalage vertical est porté par le groupe parent.
  // Ainsi, les animations qui modifient la racine du modèle ne détruisent
  // pas le recalage initial du personnage au niveau du sol.
  const scaledBounds = new THREE.Box3().setFromObject(model, true);
  anchor.position.y = -scaledBounds.min.y;
  anchor.updateMatrixWorld(true);

  // Vérification après translation : le bas géométrique doit être à Y=0.
  const finalBounds = new THREE.Box3().setFromObject(model, true);
  anchor.position.y -= finalBounds.min.y;
  anchor.updateMatrixWorld(true);

  if (debugMode) setDebugMode(true);

  const normalizedHeight = originalSize.y * scale;
  controls.target.set(0, Math.max(0.7, normalizedHeight * 0.48), 0);
  camera.position.set(
    0,
    Math.max(1.3, normalizedHeight * 0.75),
    Math.max(3.2, normalizedHeight * 2.6)
  );
  controls.minDistance = 0.4;
  controls.maxDistance = 30;
  controls.update();

  initialCamera = {
    position: camera.position.clone(),
    target: controls.target.clone()
  };
}

function prepareModel(model, animations) {
  currentModel = model;

  // Keep the imported material settings. Forcing DoubleSide on every material
  // increases overdraw and is unnecessary for correctly exported characters.
  model.traverse(object => {
    if (object.isMesh) {
      object.castShadow = true;
      object.receiveShadow = true;
    }
  });

  // Un parent dédié conserve l'alignement au sol indépendamment des pistes
  // d'animation qui peuvent déplacer la racine du personnage.
  currentAnchor = new THREE.Group();
  currentAnchor.name = 'ModelGroundAnchor';
  currentAnchor.add(model);
  scene.add(currentAnchor);
  frameModel(model, currentAnchor);

  // Ignore the bind-pose animation.
  clips = (animations || []).filter(clip => clip.name?.trim().toLowerCase() !== 't-pose');
  mixer = clips.length ? new THREE.AnimationMixer(model) : null;

  if (mixer) {
    mixer.addEventListener('finished', event => {
      if (event.action !== activeAction) return;
      if (currentType === 'jump') {
        if (randomMode) scheduleRandom();
        else if (findClip('idle')) playAnimation('idle');
      }
    });
  }

  updateActionButtons();
  emptyState.style.display = 'none';
  setControlsEnabled(true);

  // Préparer et évaluer l'animation initiale AVANT le premier affichage.
  // Sans cela, le modèle reste dans sa pose de bind (souvent décalée en Y)
  // jusqu'au clic sur un bouton d'action.
  const initialClip = findClip('idle') || clips[0] || null;

  if (initialClip && mixer) {
    const initialType = findClip('idle') === initialClip
      ? 'idle'
      : (Object.keys(aliases).find(type => findClip(type) === initialClip) || 'idle');

    activeAction = mixer.clipAction(initialClip);
    activeAction.reset();
    activeAction.enabled = true;
    activeAction.setLoop(
      initialType === 'jump' ? THREE.LoopOnce : THREE.LoopRepeat,
      initialType === 'jump' ? 1 : Infinity
    );
    activeAction.clampWhenFinished = initialType === 'jump';
    activeAction.play();

    currentType = initialType;
    mixer.timeScale = 1;

    // Un petit pas suffit à appliquer les pistes d'animation et leurs
    // transformations avant de mesurer les pieds.
    mixer.update(0.001);
    alignModelToGround();

    pauseButton.textContent = 'Pause';
    setStatus('Animation : ' + initialClip.name);
  } else {
    // Même sans animation, la pose importée doit être posée sur Y = 0.
    alignModelToGround();
    setStatus('Modèle chargé — aucune animation détectée.');
  }

  updateActionButtons();
  if (debugMode) setDebugMode(true);
  requestRender();
}

async function loadModel(url, type, label) {
  const generation = ++modelGeneration;
  clearCurrentModel();
  setControlsEnabled(false);
  emptyState.style.display = 'grid';
  emptyState.innerHTML = '<strong>Chargement du modèle…</strong>' + label;
  setStatus('Chargement de ' + label + '…');

  try {
    let model;
    let animations = [];

    if (type === 'fbx') {
      const loaded = await new FBXLoader().loadAsync(url);
      model = loaded;
      animations = loaded.animations || [];
    } else {
      const gltf = await new GLTFLoader().loadAsync(url);
      model = gltf.scene;
      animations = gltf.animations || [];
    }

    // If another model was selected while this one loaded, release its GPU
    // resources instead of leaving an unused model in memory.
    if (generation !== modelGeneration) {
      disposeModel(model);
      return;
    }

    prepareModel(model, animations);
    setStatus('Chargé : ' + label + ' — ' + clips.length + ' animation(s)');
  } catch (error) {
    console.error(error);
    if (generation !== modelGeneration) return;
    emptyState.style.display = 'grid';
    emptyState.innerHTML = '<strong>Impossible de charger ce modèle</strong>Vérifie le fichier et les chemins des textures.';
    setStatus('Erreur de chargement : ' + label);
  }
}

select.addEventListener('change', () => {
  const option = select.selectedOptions[0];
  if (!option?.value) return;
  loadModel(option.value, option.dataset.type, option.textContent.trim());
});

document.getElementById('reloadList').addEventListener('click', () => location.reload());

actionButtons.forEach(button => button.addEventListener('click', () => {
  stopRandom();
  playAnimation(button.dataset.action);
}));

randomButton.addEventListener('click', () => {
  if (!currentModel) return;
  randomMode = !randomMode;
  randomButton.classList.toggle('active', randomMode);

  if (randomMode) {
    isPaused = false;
    if (mixer) mixer.timeScale = 1;
    pauseButton.textContent = 'Pause';
    scheduleRandom();
  } else {
    stopRandomTimer();
    if (currentType === 'pause' && findClip('idle')) playAnimation('idle');
    setStatus('Mode Random désactivé');
  }
});

pauseButton.addEventListener('click', () => {
  if (!mixer) return;

  isPaused = !isPaused;
  mixer.timeScale = isPaused ? 0 : 1;
  pauseButton.textContent = isPaused ? 'Lecture' : 'Pause';

  if (isPaused) {
    stopRandomTimer();
    setStatus('Lecture en pause');
  } else if (randomMode) {
    if (currentType === 'pause') scheduleRandom();
    else if (currentType !== 'jump') randomTimer = setTimeout(scheduleRandom, 1500);
    setStatus('Random actif');
    requestRender();
  } else {
    setStatus('Animation : ' + (activeAction?.getClip().name || '—'));
    requestRender();
  }
});

function zoom(factor) {
  camera.position.sub(controls.target).multiplyScalar(factor).add(controls.target);
  controls.update();
  requestRender();
}

document.getElementById('zoomIn').addEventListener('click', () => zoom(0.8));
document.getElementById('zoomOut').addEventListener('click', () => zoom(1.25));
document.getElementById('zoomReset').addEventListener('click', () => {
  if (!initialCamera) return;
  camera.position.copy(initialCamera.position);
  controls.target.copy(initialCamera.target);
  controls.update();
  requestRender();
});

function resize() {
  const width = canvas.clientWidth || window.innerWidth;
  const height = canvas.clientHeight || window.innerHeight;
  renderer.setSize(width, height, false);
  camera.aspect = width / height;
  camera.updateProjectionMatrix();
  requestRender();
}

window.addEventListener('resize', resize);
const resizeObserver = new ResizeObserver(resize);
resizeObserver.observe(document.getElementById('viewer'));
controls.addEventListener('change', requestRender);

const clock = new THREE.Clock();

function renderFrame() {
  renderRequest = 0;
  if (document.hidden) return;

  const delta = Math.min(clock.getDelta(), 0.05);
  if (mixer && !isPaused) mixer.update(delta);

  // OrbitControls.update() returns true while damping still has movement.
  const controlsMoving = controls.update();
  if (debugMode && currentModel && debugBox) {
    debugBox.update();
    updateDebugInfo(getWorldModelBounds());
  }
  renderer.render(scene, camera);

  // Keep rendering only while an animation is playing or the camera is
  // settling. A paused or static model no longer consumes a full GPU loop.
  if ((mixer && !isPaused) || controlsMoving) requestRender();
}

document.addEventListener('visibilitychange', () => {
  if (document.hidden) {
    if (renderRequest) cancelAnimationFrame(renderRequest);
    renderRequest = 0;
    clock.stop();
  } else {
    clock.start();
    requestRender();
  }
});

resize();
setControlsEnabled(false);

if (select.options.length <= 1) {
  setStatus('Aucun modèle trouvé — ajoute des fichiers dans le dossier /assets.');
  emptyState.innerHTML = '<strong>Dossier assets vide ou absent</strong>Crée /assets à côté de index.php puis ajoute tes fichiers .glb, .gltf ou .fbx.';
} else {
  requestRender();
}
