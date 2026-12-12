
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>World of Doudindon - Character Viewer</title>

  <script type="module"
    src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js">
  </script>

  <style>
    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      background: #17191f;
      color: #fff;
      font-family: Arial, sans-serif;
      display: flex;
      flex-direction: column;
    }

    header {
      padding: 18px 24px;
      background: #222630;
      border-bottom: 1px solid #383d49;
    }

    h1 { margin: 0; font-size: 20px; }

    main {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 0;
    }

    .viewer-container {
      flex: 1;
      min-height: 400px;
      position: relative;
      background: radial-gradient(
        ellipse at center, #343b49 0%, #17191f 75%
      );
    }

    model-viewer {
      width: 45%;
  height: 100%;
  min-height: 800px;
  background: transparent;
  --poster-color: transparent;
  margin-right: auto;
  margin-left: auto;
    }

    .controls {
      padding: 20px;
      background: #222630;
      border-top: 1px solid #383d49;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
      gap: 12px;
    }

    button {
      padding: 12px 24px;
      border: 1px solid #50596a;
      border-radius: 8px;
      background: #303746;
      color: #fff;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
      transition: .2s;
    }

    button:hover { background: #414d61; }

    button.active {
      background: #a87535;
      border-color: #e5b46d;
      color: white;
    }

    button:disabled {
      cursor: not-allowed;
    }

    .status {
      width: 100%;
      text-align: center;
      color: #aeb8c9;
      font-size: 12px;
    }

    .file-input { display: none; }

    .load-button { background: #414b5d; }

    .zoom-button {
      background: #38475c;
      border-color: #61728c;
    }

    .zoom-button:hover { background: #4b5e78; }

    .zoom-reset {
      background: #5a4530;
      border-color: #a87535;
    }

    .zoom-reset:hover { background: #795b3b; }

    .random-button {
      background: #394b42;
      border-color: #648d73;
    }

    .random-button:hover { background: #476b54; }

    .random-button.active {
      background: #26734a;
      border-color: #62d895;
      box-shadow: 0 0 12px #26734a66;
    }
  </style>
</head>

<body>



<main>

  <div class="viewer-container">

    <model-viewer
      id="character"
      src="doudindon-T-animated.glb"
      alt="Personnage animé de World of Doudindon"
      camera-controls
      touch-action="pan-y"
      autoplay
      ar
      ar-modes="webxr scene-viewer"
      scale="0.2 0.2 0.2"
      shadow-intensity="1"
      environment-image="neutral"
      animation-crossfade-duration="300"
      interaction-prompt="none"
      loading="eager">
    </model-viewer>

  </div>

  <div class="controls">

    <!-- Animations -->
    <button data-animation="idle">Idle</button>
    <button data-animation="walk">Walk</button>
    <button data-animation="run">Run</button>
    <button data-animation="jump">Jump</button>

    <!-- Random -->
    <button id="randomButton" class="random-button">
      Random
    </button>

    <!-- Lecture -->
    <button id="pause">Pause</button>

    <!-- Zoom -->
    <button class="zoom-button" id="zoomOut">Zoom −</button>
    <button class="zoom-button" id="zoomIn">Zoom +</button>
    <button class="zoom-reset" id="zoomReset">Zoom initial</button>

    <!-- Chargement GLB -->
    <button class="load-button" id="loadModel">
      Charger un GLB
    </button>

    <input
      type="file"
      id="fileInput"
      class="file-input"
      accept=".glb,.gltf">

    <div class="status" id="status">
      Chargement du personnage...
    </div>

  </div>

</main>

<script>

// ==================================================
// VARIABLES
// ==================================================

const viewer = document.querySelector("#character");
const status = document.querySelector("#status");
const pauseButton = document.querySelector("#pause");
const randomButton = document.querySelector("#randomButton");
const fileInput = document.querySelector("#fileInput");

const zoomOutButton = document.querySelector("#zoomOut");
const zoomInButton = document.querySelector("#zoomIn");
const zoomResetButton = document.querySelector("#zoomReset");

let animations = [];
let currentAnimation = "";
let currentType = "";

let isPaused = false;
let randomMode = false;

let objectUrl = null;
let initialRadius = null;

// Gestion du timer Random
let randomTimer = null;
let randomDeadline = 0;
let randomRemaining = 0;
let randomTimerCallback = null;

// Zoom
const MIN_ZOOM = 0.5;
const MAX_ZOOM = 30;


// ==================================================
// CONFIGURATION RANDOM
// ==================================================

const randomActions = [
  { type: "walk", weight: 45 },
  { type: "idle", weight: 20 },
  { type: "jump", weight: 1 },
  { type: "run", weight: 25 },
  { type: "pause", weight: 5 }
];

const randomDurations = {
  walk: [3000, 8000],
  idle: [2000, 5000],
  run: [3000, 8000],
  pause: [1000, 3000]
};

function getRandomAction() {

  const total = randomActions.reduce(
    (sum, action) => sum + action.weight,
    0
  );

  let value = Math.random() * total;

  for (const action of randomActions) {

    value -= action.weight;

    if (value < 0) {
      return action.type;
    }

  }

  return "walk";
}

function getRandomDuration(type) {

  const range = randomDurations[type];

  return range[0] +
    Math.random() * (range[1] - range[0]);

}


// ==================================================
// GESTION DU TIMER
// ==================================================

function stopRandomTimer() {

  if (randomTimer !== null) {
    clearTimeout(randomTimer);
  }

  randomTimer = null;
  randomDeadline = 0;
  randomRemaining = 0;
  randomTimerCallback = null;

}

function startRandomTimer(duration, callback) {

  stopRandomTimer();

  randomRemaining = duration;
  randomDeadline = Date.now() + duration;
  randomTimerCallback = callback;

  randomTimer = setTimeout(() => {

    randomTimer = null;
    randomDeadline = 0;
    randomRemaining = 0;
    randomTimerCallback = null;

    if (!randomMode || isPaused) return;

    callback();

  }, duration);

}

function pauseRandomTimer() {

  if (randomTimer === null) return;

  randomRemaining = Math.max(
    0,
    randomDeadline - Date.now()
  );

  clearTimeout(randomTimer);

  randomTimer = null;
  randomDeadline = 0;

}

function resumeRandomTimer() {

  if (!randomTimerCallback) return;

  const callback = randomTimerCallback;
  const remaining = randomRemaining;

  startRandomTimer(remaining, callback);

}


// ==================================================
// RECHERCHE DES ANIMATIONS
// ==================================================

const animationAliases = {
  idle: ["idle", "standing", "stand"],
  walk: ["walk", "walking"],
  run: ["run", "running"],
  jump: ["jump", "jumping"]
};

function findAnimation(type) {

  const aliases = animationAliases[type];

  return animations.find(name =>
    aliases.some(alias =>
      name.toLowerCase().includes(alias)
    )
  );

}


// ==================================================
// INTERFACE
// ==================================================

function updateButtons() {

  document.querySelectorAll("[data-animation]").forEach(button => {

    const name = findAnimation(button.dataset.animation);

    button.classList.toggle(
      "active",
      name === currentAnimation
    );

    button.disabled = !name;
    button.style.opacity = name ? "1" : ".35";

  });

}


// ==================================================
// LECTURE D'UNE ANIMATION
// ==================================================

function playAnimation(type) {

  const name = findAnimation(type);

  if (!name) {

    status.textContent =
      `Animation ${type} introuvable dans le GLB.`;

    return false;

  }

  currentAnimation = name;
  currentType = type;
  isPaused = false;

  viewer.pause();

  viewer.animationName = name;
  viewer.currentTime = 0;

  updateButtons();

  viewer.play({
    repetitions: type === "jump" ? 1 : Infinity
  });

  pauseButton.textContent = "Pause";

  status.textContent = randomMode
    ? `Random actif — ${name}`
    : `Animation : ${name}`;

  return true;

}


// ==================================================
// RANDOM : ENCHAINEMENT AUTOMATIQUE
// ==================================================

function scheduleRandomAction() {

  stopRandomTimer();

  if (!randomMode || isPaused) return;

  const action = getRandomAction();

  // ----------------------------------------------
  // PAUSE ALEATOIRE
  // ----------------------------------------------

  if (action === "pause") {

    viewer.pause();

    currentType = "pause";

    status.textContent = "Random — Pause aléatoire";

    startRandomTimer(
      getRandomDuration("pause"),
      scheduleRandomAction
    );

    return;

  }

  // ----------------------------------------------
  // NOUVELLE ANIMATION
  // ----------------------------------------------

  if (!playAnimation(action)) {

    // Animation absente : nouveau tirage
    startRandomTimer(300, scheduleRandomAction);

    return;

  }

  // ----------------------------------------------
  // JUMP
  // ----------------------------------------------

  if (action === "jump") {

    // Jump est joué une seule fois.
    // L'événement finished déclenchera la suite.
    return;

  }

  // ----------------------------------------------
  // WALK / IDLE / RUN
  // ----------------------------------------------

  const duration = getRandomDuration(action);

  startRandomTimer(duration, scheduleRandomAction);

}


// ==================================================
// ACTIVATION / DESACTIVATION RANDOM
// ==================================================

function toggleRandom() {

  randomMode = !randomMode;

  randomButton.classList.toggle(
    "active",
    randomMode
  );

  if (randomMode) {

    isPaused = false;

    pauseButton.textContent = "Pause";

    scheduleRandomAction();

  } else {

    stopRandomTimer();

    randomButton.classList.remove("active");

    // Si le personnage était dans une pause aléatoire,
    // on revient à Idle.
    if (currentType === "pause") {

      if (findAnimation("idle")) {
        playAnimation("idle");
      }

    }

    status.textContent = "Mode Random désactivé";

  }

}


// ==================================================
// CHARGEMENT DU PERSONNAGE
// ==================================================

viewer.addEventListener("load", () => {

  stopRandomTimer();

  randomMode = false;
  isPaused = false;

  randomButton.classList.remove("active");

  animations = viewer.availableAnimations || [];

  initialRadius = viewer.getCameraOrbit().radius;

  status.textContent = animations.length
    ? "Animations disponibles : " + animations.join(", ")
    : "Aucune animation détectée.";

  updateButtons();

  if (findAnimation("idle")) {

    playAnimation("idle");

  } else if (animations.length) {

    currentAnimation = animations[0];
    currentType = "";

    viewer.animationName = currentAnimation;

    viewer.play({
      repetitions: Infinity
    });

    updateButtons();

  }

});

viewer.addEventListener("error", () => {

  status.textContent =
    "Erreur de chargement du modèle GLB.";

});


// ==================================================
// FIN D'ANIMATION
// ==================================================

viewer.addEventListener("finished", () => {

  if (isPaused) return;

  // En mode Random, Jump déclenche l'action suivante
  if (randomMode) {

    if (currentType === "jump") {
      scheduleRandomAction();
    }

    return;

  }

  // En mode manuel, Jump retourne à Idle
  if (currentType === "jump") {

    if (findAnimation("idle")) {
      playAnimation("idle");
    }

  }

});


// ==================================================
// BOUTONS ANIMATIONS MANUELLES
// ==================================================

document.querySelectorAll("[data-animation]").forEach(button => {

  button.addEventListener("click", () => {

    // Une sélection manuelle désactive Random
    if (randomMode) {

      randomMode = false;

      stopRandomTimer();

      randomButton.classList.remove("active");

    }

    playAnimation(button.dataset.animation);

  });

});


// ==================================================
// BOUTON RANDOM
// ==================================================

randomButton.addEventListener("click", toggleRandom);


// ==================================================
// PAUSE / REPRISE
// ==================================================

pauseButton.addEventListener("click", () => {

  if (!isPaused) {

    viewer.pause();

    pauseRandomTimer();

    isPaused = true;

    pauseButton.textContent = "Lecture";

    status.textContent = "Lecture en pause";

  } else {

    isPaused = false;

    pauseButton.textContent = "Pause";

    if (randomMode) {

      // Si on était dans une pause aléatoire,
      // le personnage reste immobile.
      if (currentType !== "pause" &&
          currentType !== "jump") {

        viewer.play({
          repetitions: Infinity
        });

      }

      if (randomTimerCallback) {

        resumeRandomTimer();

      } else if (currentType === "jump") {

        viewer.play({
          repetitions: 1
        });

      } else {

        scheduleRandomAction();

      }

    } else {

      viewer.play({
        repetitions:
          currentType === "jump" ? 1 : Infinity
      });

    }

    status.textContent = randomMode
      ? "Random actif"
      : `Animation : ${currentAnimation}`;

  }

});


// ==================================================
// ZOOM
// ==================================================

function changeZoom(factor) {

  const orbit = viewer.getCameraOrbit();

  const newRadius = Math.max(
    MIN_ZOOM,
    Math.min(
      orbit.radius * factor,
      MAX_ZOOM
    )
  );

  viewer.cameraOrbit =
    `${orbit.theta}rad ${orbit.phi}rad ${newRadius}m`;

}

zoomOutButton.addEventListener("click", () => {
  changeZoom(1.3);
});

zoomInButton.addEventListener("click", () => {
  changeZoom(0.77);
});

zoomResetButton.addEventListener("click", () => {

  if (initialRadius === null) return;

  const orbit = viewer.getCameraOrbit();

  viewer.cameraOrbit =
    `${orbit.theta}rad ${orbit.phi}rad ${initialRadius}m`;

});


// ==================================================
// CHARGEMENT D'UN AUTRE MODELE GLB
// ==================================================

document.querySelector("#loadModel").addEventListener("click", () => {

  fileInput.click();

});

function loadNewModel(file) {

  if (objectUrl) {
    URL.revokeObjectURL(objectUrl);
  }

  stopRandomTimer();

  randomMode = false;
  isPaused = false;

  randomButton.classList.remove("active");

  animations = [];
  currentAnimation = "";
  currentType = "";
  initialRadius = null;

  objectUrl = URL.createObjectURL(file);

  viewer.src = objectUrl;

  pauseButton.textContent = "Pause";

  status.textContent = "Chargement de " + file.name;

}

fileInput.addEventListener("change", event => {

  const file = event.target.files[0];

  if (!file) return;

  if (!/\.(glb|gltf)$/i.test(file.name)) {

    status.textContent =
      "Format de fichier non supporté.";

    return;

  }

  loadNewModel(file);

  fileInput.value = "";

});


// ==================================================
// DRAG & DROP
// ==================================================

const container = document.querySelector(".viewer-container");

container.addEventListener("dragover", event => {

  event.preventDefault();

});

container.addEventListener("drop", event => {

  event.preventDefault();

  const file = event.dataTransfer.files[0];

  if (!file || !/\.(glb|gltf)$/i.test(file.name)) return;

  loadNewModel(file);

});


// ==================================================
// NETTOYAGE
// ==================================================

window.addEventListener("beforeunload", () => {

  stopRandomTimer();

  if (objectUrl) {
    URL.revokeObjectURL(objectUrl);
  }

});

</script>

</body>
</html>