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

// Real-time shadow map: the character casts its silhouette onto an invisible
// receiver plane. This works for GLB, GLTF and FBX meshes and follows animation.
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;

const groundMaterial = new THREE.ShadowMaterial({
  color: 0x000000,
  opacity: 0.42
});
const ground = new THREE.Mesh(
  new THREE.PlaneGeometry(200, 200),
  groundMaterial
);
ground.rotation.x = -Math.PI / 2;
ground.position.y = 0.002;
ground.receiveShadow = true;
ground.renderOrder = 1;
scene.add(ground);

const controls = new OrbitControls(camera, renderer.domElement);
controls.enableDamping = true;
controls.target.set(0, 1, 0);
controls.minDistance = 0.3;
controls.maxDistance = 30;

scene.add(new THREE.HemisphereLight(0xffffff, 0x626b7a, 2));
const keyLight = new THREE.DirectionalLight(0xffffff, 3);
keyLight.position.set(4, 8, 5);
keyLight.castShadow = true;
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
keyLight.target.position.set(0, 1, 0);
scene.add(keyLight);
scene.add(keyLight.target);
const fillLight = new THREE.DirectionalLight(0x9dbbff, 1.1);
fillLight.position.set(-5, 3, -4);
scene.add(fillLight);

let currentModel = null;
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
let debugFoot = null;
let debugFloor = null;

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

  if (activeAction && activeAction !== next) activeAction.fadeOut(0.2);
  next.fadeIn(0.2).play();

  activeAction = next;
  currentType = type;
  isPaused = false;
  mixer.timeScale = 1;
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
    if (activeAction) activeAction.fadeOut(0.15);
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
    scene.remove(currentModel);
    disposeModel(currentModel);
  }

  currentModel = null;
  clips = [];
  activeAction = null;
  currentType = '';
  isPaused = false;
  initialCamera = null;
  updateActionButtons();
  requestRender();
}

function clearDebugHelpers() {
  for (const helper of [debugBox, debugGrid, debugOrigin, debugFoot, debugFloor]) {
    if (helper) { scene.remove(helper); helper.geometry?.dispose?.(); helper.material?.dispose?.(); }
  }
  debugBox = debugGrid = debugOrigin = debugFoot = debugFloor = null;
  debugPanel.hidden = true;
}

function updateDebugInfo(bounds) {
  if (!debugMode || !currentModel || !bounds) return;
  const size = bounds.getSize(new THREE.Vector3());
  const center = bounds.getCenter(new THREE.Vector3());
  const groundY = ground.position.y;
  debugPanel.textContent = [
    'DEBUG GÉOMÉTRIE',
    `Bounds min Y : ${bounds.min.y.toFixed(5)}`,
    `Bounds max Y : ${bounds.max.y.toFixed(5)}`,
    `Hauteur : ${size.y.toFixed(5)}`,
    `Centre Y : ${center.y.toFixed(5)}`,
    `Sol ombre Y : ${groundY.toFixed(5)}`,
    `Écart pieds / sol : ${(bounds.min.y - groundY).toFixed(5)}`,
    `Origine modèle Y : ${currentModel.position.y.toFixed(5)}`,
    `Échelle Y : ${currentModel.scale.y.toFixed(5)}`,
    'Rouge = Y 0 | Bleu = plan ombre | Vert = bas modèle'
  ].join('\n');
}

function setDebugMode(enabled) {
  debugMode = enabled;
  debugButton.textContent = enabled ? 'Debug : ON' : 'Debug : OFF';
  debugButton.classList.toggle('active', enabled);
  clearDebugHelpers();
  if (!enabled || !currentModel) { requestRender(); return; }
  debugBox = new THREE.BoxHelper(currentModel, 0xffd34e);
  scene.add(debugBox);
  debugGrid = new THREE.GridHelper(10, 20, 0xff5555, 0x884444);
  debugGrid.position.y = 0;
  scene.add(debugGrid);
  debugOrigin = new THREE.AxesHelper(0.5);
  debugOrigin.position.set(0, 0.015, 0);
  scene.add(debugOrigin);
  debugFoot = new THREE.Mesh(new THREE.SphereGeometry(0.035, 12, 8), new THREE.MeshBasicMaterial({color:0x35ff65}));
  debugFoot.position.set(ground.position.x, ground.position.y + 0.015, ground.position.z);
  scene.add(debugFoot);
  debugFloor = new THREE.Mesh(new THREE.SphereGeometry(0.035, 12, 8), new THREE.MeshBasicMaterial({color:0x35aaff}));
  debugFloor.position.set(ground.position.x + 0.15, ground.position.y, ground.position.z);
  scene.add(debugFloor);
  debugPanel.hidden = false;
  updateDebugInfo(new THREE.Box3().setFromObject(currentModel, true));
  requestRender();
}

debugButton.addEventListener('click', () => setDebugMode(!debugMode));

function frameModel(model) {
  // Update world transforms before measuring the imported hierarchy.
  model.updateMatrixWorld(true);
  // Use precise vertex bounds: the default bounds can include stale or oversized
  // geometry bounds (especially on rigged GLB/FBX characters), making the feet
  // appear to float even when the reported bounding-box minimum is at ground.
  const box = new THREE.Box3().setFromObject(model, true);
  const size = box.getSize(new THREE.Vector3());
  const center = box.getCenter(new THREE.Vector3());
  const maxDim = Math.max(size.x, size.y, size.z) || 1;
  const scale = 2.2 / maxDim;

  model.scale.multiplyScalar(scale);
  model.position.x -= center.x * scale;
  model.position.z -= center.z * scale;

  // One bounds calculation at load time only. Never calculate skinned bounds
  // on every animation frame: that was the main source of the slowdown.
  model.updateMatrixWorld(true);
  const scaledBox = new THREE.Box3().setFromObject(model, true);
  model.position.y -= scaledBox.min.y;
  model.updateMatrixWorld(true);

  // Re-read the ordinary (non-skinned) bounds once after positioning. The
  // shadow is placed at the actual bottom-centre of this model, not assumed
  // world origin: some FBX/GLB files have an offset root/pivot.
  const finalBounds = new THREE.Box3().setFromObject(model, true);
  const finalCenter = finalBounds.getCenter(new THREE.Vector3());
  const finalSize = finalBounds.getSize(new THREE.Vector3());

  // Keep the invisible shadow receiver exactly at the character's feet.
  // The tiny offset prevents z-fighting while remaining close enough to catch
  // the complete silhouette.
  ground.position.set(finalCenter.x, finalBounds.min.y + 0.002, finalCenter.z);
  if (debugMode) setDebugMode(true);

  controls.target.set(0, Math.max(0.7, size.y * scale * 0.48), 0);
  camera.position.set(
    0,
    Math.max(1.3, size.y * scale * 0.75),
    Math.max(3.2, size.y * scale * 2.6)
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
      object.receiveShadow = false;
    }
  });

  scene.add(model);
  frameModel(model);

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

  if (findClip('idle')) {
    playAnimation('idle');
  } else if (clips.length) {
    activeAction = mixer.clipAction(clips[0]);
    activeAction.play();
    currentType = '';
    requestRender();
    setStatus('Animations : ' + clips.map(clip => clip.name).join(', '));
  } else {
    setStatus('Modèle chargé — aucune animation détectée.');
  }

  updateActionButtons();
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
    const liveBounds = new THREE.Box3().setFromObject(currentModel, true);
    debugFoot.position.set(liveBounds.min.x + (liveBounds.max.x-liveBounds.min.x)/2, liveBounds.min.y + 0.015, liveBounds.min.z + (liveBounds.max.z-liveBounds.min.z)/2);
    updateDebugInfo(liveBounds);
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
