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

const scene = new THREE.Scene();
scene.background = null;

const camera = new THREE.PerspectiveCamera(35, 1, 0.01, 1000);
camera.position.set(0, 1.5, 5);

const renderer = new THREE.WebGLRenderer({canvas, antialias:true, alpha:true});
renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;
renderer.outputColorSpace = THREE.SRGBColorSpace;
renderer.toneMapping = THREE.ACESFilmicToneMapping;
renderer.toneMappingExposure = 1;

const controls = new OrbitControls(camera, renderer.domElement);
controls.enableDamping = true;
controls.target.set(0, 1, 0);
controls.minDistance = 0.3;
controls.maxDistance = 30;

scene.add(new THREE.HemisphereLight(0xffffff, 0x626b7a, 2));
const keyLight = new THREE.DirectionalLight(0xffffff, 3);
keyLight.position.set(2, 10, 2);
keyLight.shadow.bias = -0.0001;
keyLight.shadow.normalBias = 0.02;
keyLight.castShadow = true;
keyLight.shadow.mapSize.set(2048,2048);
keyLight.shadow.camera.left = -8;
keyLight.shadow.camera.right = 8;
keyLight.shadow.camera.top = 8;
keyLight.shadow.camera.bottom = -8;
scene.add(keyLight);
const fillLight = new THREE.DirectionalLight(0x9dbbff, 1.1);
fillLight.position.set(-5,3,-4);
scene.add(fillLight);

const ground = new THREE.Mesh(
  new THREE.PlaneGeometry(200,200),
  new THREE.ShadowMaterial({opacity:0.28})
);
ground.rotation.x = -Math.PI/2;
ground.position.y = 0;
ground.receiveShadow = true;
scene.add(ground);

let currentModel = null;
let mixer = null;
let clips = [];
let actions = {};
let activeAction = null;
let currentType = '';
let isPaused = false;
let randomMode = false;
let randomTimer = null;
let initialCamera = null;
let modelGeneration = 0;

const aliases = {
  idle:['idle','standing','stand','breath'],
  walk:['walk','walking'],
  run:['run','running'],
  jump:['jump','jumping']
};
const weights = [
  {type:'walk',weight:45},
  {type:'idle',weight:20},
  {type:'jump',weight:5},
  {type:'run',weight:25},
  {type:'pause',weight:5}
];
const durations = {walk:[3000,8000],idle:[2000,5000],run:[3000,8000],pause:[1000,3000]};
const actionButtons = [...document.querySelectorAll('[data-action]')];
const zoomButtons = ['zoomOut','zoomIn','zoomReset'].map(id=>document.getElementById(id));

function setStatus(message){status.textContent=message}
function setControlsEnabled(enabled){
  pauseButton.disabled=!enabled;
  randomButton.disabled=!enabled;
  zoomButtons.forEach(b=>b.disabled=!enabled);
}
function stopRandomTimer(){if(randomTimer)clearTimeout(randomTimer);randomTimer=null}
function stopRandom(){
  randomMode=false;stopRandomTimer();
  randomButton.classList.remove('active');
}
function findClip(type){
  const names=aliases[type];
  return clips.find(clip=>names.some(alias=>clip.name.toLowerCase().includes(alias)));
}
function updateActionButtons(){
  actionButtons.forEach(button=>{
    const clip=findClip(button.dataset.action);
    button.disabled=!clip;
    button.classList.toggle('active',!!clip && activeAction?.getClip()===clip);
  });
  randomButton.disabled=!currentModel || clips.length===0;
}
function playAnimation(type){
  const clip=findClip(type);
  if(!clip || !mixer)return false;
  const next=mixer.clipAction(clip);
  next.reset();
  next.enabled=true;
  next.setLoop(type==='jump'?THREE.LoopOnce:THREE.LoopRepeat, type==='jump'?1:Infinity);
  next.clampWhenFinished=type==='jump';
  if(activeAction && activeAction!==next)activeAction.fadeOut(0.2);
  next.fadeIn(0.2).play();
  activeAction=next;
  currentType=type;
  isPaused=false;
  pauseButton.textContent='Pause';
  updateActionButtons();
  setStatus(randomMode?'Random actif — '+clip.name:'Animation : '+clip.name);
  return true;
}
function chooseRandom(){
  const total=weights.reduce((sum,item)=>sum+item.weight,0);
  let value=Math.random()*total;
  for(const item of weights){value-=item.weight;if(value<0)return item.type}
  return 'walk';
}
function randomDuration(type){
  const range=durations[type];
  return range[0]+Math.random()*(range[1]-range[0]);
}
function scheduleRandom(){
  stopRandomTimer();
  if(!randomMode || isPaused)return;
  const type=chooseRandom();
  if(type==='pause'){
    if(activeAction)activeAction.fadeOut(0.15);
    activeAction=null;currentType='pause';
    setStatus('Random — pause');
    randomTimer=setTimeout(scheduleRandom,randomDuration('pause'));
    return;
  }
  if(!playAnimation(type)){
    randomTimer=setTimeout(scheduleRandom,250);
    return;
  }
  if(type!=='jump')randomTimer=setTimeout(scheduleRandom,randomDuration(type));
}
function clearCurrentModel(){
  stopRandom();
  if(mixer){mixer.stopAllAction();mixer=null}
  if(currentModel){
    scene.remove(currentModel);
    currentModel.traverse(object=>{
      if(object.isMesh){
        object.geometry?.dispose();
        for(const material of (Array.isArray(object.material)?object.material:[object.material])){
          if(!material)continue;
          for(const value of Object.values(material))if(value?.isTexture)value.dispose();
          material.dispose();
        }
      }
    });
  }
  currentModel=null;clips=[];actions={};activeAction=null;currentType='';isPaused=false;
  updateActionButtons();
}
function frameModel(model){
  const box=new THREE.Box3().setFromObject(model);
  const size=box.getSize(new THREE.Vector3());
  const center=box.getCenter(new THREE.Vector3());
  const maxDim=Math.max(size.x,size.y,size.z)||1;
  const scale=2.2/maxDim;
  model.scale.multiplyScalar(scale);
  model.position.x-=center.x*scale;
  model.position.z-=center.z*scale;

  // Recalculate the real world-space bounds after scaling and place the
  // lowest point of the model exactly on the shadow-receiving ground (Y = 0).
  model.updateMatrixWorld(true);
  const scaledBox = new THREE.Box3().setFromObject(model);
  model.position.y -= scaledBox.min.y;
  model.updateMatrixWorld(true);

  controls.target.set(0,Math.max(0.7,size.y*scale*0.48),0);
  camera.position.set(0,Math.max(1.3,size.y*scale*0.75),Math.max(3.2,size.y*scale*2.6));
  controls.minDistance=0.4;
  controls.maxDistance=30;
  controls.update();
  initialCamera={position:camera.position.clone(),target:controls.target.clone()};
}
function prepareModel(model,animations){
  currentModel=model;
  model.traverse(object=>{
    if(object.isMesh){
      object.castShadow=true;
      object.receiveShadow=true;
      if(object.material){
        for(const material of (Array.isArray(object.material)?object.material:[object.material])){
          if(material && 'side' in material)material.side=THREE.DoubleSide;
        }
      }
    }
  });
  scene.add(model);
  frameModel(model);
  // Ignore the bind-pose animation: it must never be played or selected by Random.
  clips=(animations||[]).filter(clip=>clip.name?.trim().toLowerCase()!=='t-pose');
  mixer=clips.length?new THREE.AnimationMixer(model):null;
  updateActionButtons();
  emptyState.style.display='none';
  setControlsEnabled(true);
  if(findClip('idle'))playAnimation('idle');
  else if(clips.length){
    const first=mixer.clipAction(clips[0]);
    first.play();activeAction=first;currentType='';
    setStatus('Animations : '+clips.map(c=>c.name).join(', '));
  }else setStatus('Modèle chargé — aucune animation détectée.');
  updateActionButtons();
}
async function loadModel(url,type,label){
  const generation=++modelGeneration;
  clearCurrentModel();
  setControlsEnabled(false);
  emptyState.style.display='grid';
  emptyState.innerHTML='<strong>Chargement du modèle…</strong>'+label;
  setStatus('Chargement de '+label+'…');
  try{
    let model,animations=[];
    if(type==='fbx'){
      const loader=new FBXLoader();
      model=await loader.loadAsync(url);
      animations=model.animations||[];
    }else{
      const loader=new GLTFLoader();
      const gltf=await loader.loadAsync(url);
      model=gltf.scene;
      animations=gltf.animations||[];
    }
    if(generation!==modelGeneration)return;
    prepareModel(model,animations);
    setStatus('Chargé : '+label+' — '+clips.length+' animation(s)');
  }catch(error){
    console.error(error);
    if(generation!==modelGeneration)return;
    emptyState.style.display='grid';
    emptyState.innerHTML='<strong>Impossible de charger ce modèle</strong>Vérifie le fichier et les chemins des textures.';
    setStatus('Erreur de chargement : '+label);
  }
}
select.addEventListener('change',()=>{
  const option=select.selectedOptions[0];
  if(!option?.value)return;
  loadModel(option.value,option.dataset.type,option.textContent.trim());
});
document.getElementById('reloadList').addEventListener('click',()=>location.reload());

actionButtons.forEach(button=>button.addEventListener('click',()=>{
  stopRandom();
  playAnimation(button.dataset.action);
}));
randomButton.addEventListener('click',()=>{
  if(!currentModel)return;
  randomMode=!randomMode;
  randomButton.classList.toggle('active',randomMode);
  if(randomMode){isPaused=false;pauseButton.textContent='Pause';scheduleRandom()}
  else{stopRandomTimer();if(currentType==='pause'&&findClip('idle'))playAnimation('idle');setStatus('Mode Random désactivé')}
});
pauseButton.addEventListener('click',()=>{
  if(!mixer)return;
  isPaused=!isPaused;
  mixer.timeScale=isPaused?0:1;
  pauseButton.textContent=isPaused?'Lecture':'Pause';
  if(isPaused){if(randomTimer){clearTimeout(randomTimer);randomTimer=null}setStatus('Lecture en pause')}
  else if(randomMode){if(currentType==='pause')scheduleRandom();else if(currentType!=='jump')randomTimer=setTimeout(scheduleRandom,1500);setStatus('Random actif')}
  else setStatus('Animation : '+(activeAction?.getClip().name||'—'));
});
mixerFinished();
function mixerFinished(){
  // AnimationMixer dispatches "finished" once a one-shot action completes.
  // The mixer is recreated per model, so attach the listener after each load below.
}
const originalPrepareModel=prepareModel;
prepareModel=function(model,animations){
  originalPrepareModel(model,animations);
  if(mixer)mixer.addEventListener('finished',event=>{
    if(event.action!==activeAction)return;
    if(currentType==='jump'){
      if(randomMode)scheduleRandom();
      else if(findClip('idle'))playAnimation('idle');
    }
  });
};
function zoom(factor){camera.position.sub(controls.target).multiplyScalar(factor).add(controls.target);controls.update()}
document.getElementById('zoomIn').addEventListener('click',()=>zoom(0.8));
document.getElementById('zoomOut').addEventListener('click',()=>zoom(1.25));
document.getElementById('zoomReset').addEventListener('click',()=>{
  if(!initialCamera)return;
  camera.position.copy(initialCamera.position);
  controls.target.copy(initialCamera.target);
  controls.update();
});
function resize(){
  const width=canvas.clientWidth||window.innerWidth;
  const height=canvas.clientHeight||window.innerHeight;
  renderer.setSize(width,height,false);
  camera.aspect=width/height;
  camera.updateProjectionMatrix();
}
window.addEventListener('resize',resize);
const resizeObserver=new ResizeObserver(resize);
resizeObserver.observe(document.getElementById('viewer'));
resize();
const clock=new THREE.Clock();
function alignAnimatedModelToGround(){
  if(!currentModel || currentType==='jump')return;

  // Box3's precise mode evaluates skinned vertices in their current pose.
  // This compensates for armature/root animation offsets that are not present
  // in the model's bind-pose bounds used during initial framing.
  currentModel.updateMatrixWorld(true);
  const animatedBounds=new THREE.Box3().setFromObject(currentModel,true);
  if(Number.isFinite(animatedBounds.min.y)){
    currentModel.position.y-=animatedBounds.min.y;
    currentModel.updateMatrixWorld(true);
  }
}
function animate(){
  requestAnimationFrame(animate);
  const delta=Math.min(clock.getDelta(),0.05);
  if(mixer && !isPaused)mixer.update(delta);
  alignAnimatedModelToGround();
  controls.update();
  renderer.render(scene,camera);
}
animate();
setControlsEnabled(false);
if(select.options.length <= 1){
  setStatus('Aucun modèle trouvé — ajoute des fichiers dans le dossier /assets.');
  emptyState.innerHTML='<strong>Dossier assets vide ou absent</strong>Crée /assets à côté de index.php puis ajoute tes fichiers .glb, .gltf ou .fbx.';
}
