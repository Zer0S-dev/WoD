document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('playButton').addEventListener('click', function() {
        var playButton = document.getElementById('playButton');
        playButton.style.display = 'none'; 

        var startingText = document.getElementById('startingText');
        startingText.style.display = 'block';
        var audio = document.getElementById('audio');
        audio.play().catch(function(error) {
            console.error('Error playing audio:', error);
        });
    });

    var audio = document.getElementById('audio');
    var desktop = document.getElementById('desktop');
    var startingText = document.getElementById('startingText');
    var zerologo = document.getElementById('zerologo');

    audio.addEventListener('ended', function() {
        var introAudio = new Audio('audio/intro.mp3');
        introAudio.play().catch(function(error) {
            console.error('Error playing intro audio:', error);
        });
        
        startingText.style.display = 'none';
        zerologo.style.display = 'block';
        
//CALL PHIL.JS, YES=REDIRECT INDEX.PHP, ERROR=CONTINUE THE CUREENTSCRIPIT


        setTimeout(function() {
            var fadeOutEffect = setInterval(function() {
                if (!zerologo.style.opacity) {
                    zerologo.style.opacity = 1;
                }
                if (zerologo.style.opacity > 0) {
                    zerologo.style.opacity -= 0.1;
                } else {
                    clearInterval(fadeOutEffect);
                    zerologo.style.display = 'none';
                    var messageBox = document.getElementById("message-box");
                    setTimeout(function() {

            messageBox.style.display = 'block'; 

             
            var popupSound = new Audio('../../audio/popup.mp3');
            popupSound.play().catch(function(error) {
                console.error('Error playing popup sound:', error);
            });
        }, 10000);

                    // Show the desktop and apply fade-in effect
                    desktop.style.display = 'block';
                    desktop.style.opacity = 0;
                    var fadeInEffect = setInterval(function() {
                        if (desktop.style.opacity < 1) {
                            desktop.style.opacity = parseFloat(desktop.style.opacity) + 0.1;
                        } else {
                            clearInterval(fadeInEffect);
                        }
                    }, 500);
                }
            }, 100);
        }, 3000);


    });
});
