let scoreL = 0;
let scoreR = 0;

const slapSound = new Audio('sounds/slap.mp3'); 

const leftSide = document.getElementById('player-left');
const rightSide = document.getElementById('player-right');
const scoreDisplayL = document.getElementById('score-left');
const scoreDisplayR = document.getElementById('score-right');

function playSlap() {
    slapSound.currentTime = 0;
    slapSound.play();
}

leftSide.addEventListener('click', () => {
    scoreL++;
    scoreDisplayL.innerText = scoreL;
    playSlap();
});

rightSide.addEventListener('click', () => {
    scoreR++;
    scoreDisplayR.innerText = scoreR;
    playSlap();
});