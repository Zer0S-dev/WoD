// FOG GLITCH
const gifs = [
    "../../img/fog.gif"
];
const sounds = [
    "../../audio/fog.mp3"
];

function showRandomGif() {
    const gifContainer = document.getElementById('gif-container');
    const randomGif = document.getElementById('random-gif');
    const randomIndex = Math.floor(Math.random() * gifs.length);
    randomGif.src = gifs[randomIndex];
    const randomSoundIndex = Math.floor(Math.random() * sounds.length);
    const audio = new Audio(sounds[randomSoundIndex]);
    audio.play();
    gifContainer.style.display = 'flex';
    setTimeout(() => {
        gifContainer.style.display = 'none';
        audio.pause(); 
    }, 150); 
}
//RANDOM HELLO FROM THE OTHER SIDE
function startRandomInterval() {
    function setNextInterval() {
        // Generate a random interval between 60,000ms (1 minute) and 120,000ms (2 minutes)
        const randomInterval = Math.floor(Math.random() * (120000 - 60000 + 1)) + 60000;
        setTimeout(() => {
            showRandomGif();
            setNextInterval(); 
        }, randomInterval);
    }
    setNextInterval(); 
}

startRandomInterval();




