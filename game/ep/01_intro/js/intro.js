document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('playButton').addEventListener('click', function() {
        var playButton = document.getElementById('playButton');
        playButton.style.display = 'none'; 

        var startingText = document.getElementById('startingText');
        startingText.style.display = 'block';
        var audio = document.getElementById('audio');
        audio.play().catch(function(error) {
            console.error('Error playing audio:', error);
            if (playButton.dataset.autoReconnect === 'true') finishBootSequence();
        });
    });

    var audio = document.getElementById('audio');
    var desktop = document.getElementById('desktop');
    var startingText = document.getElementById('startingText');
    var zerologo = document.getElementById('zerologo');
    var reconnectButton = document.getElementById('playButton');
    var isAutoReconnect = reconnectButton && reconnectButton.dataset.autoReconnect === 'true';

    function finishBootSequence() {
        var introAudio = new Audio('audio/intro.mp3');
        introAudio.play().catch(function(error) {
            console.error('Error playing intro audio:', error);
        });
        
        startingText.style.display = 'none';
        zerologo.style.display = 'block';
        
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
                    if (!isAutoReconnect) {
                        setTimeout(function() {
                            messageBox.style.display = 'block';
                            var popupSound = new Audio('../../audio/popup.mp3');
                            popupSound.play().catch(function(error) {
                                console.error('Error playing popup sound:', error);
                            });
                        }, 10000);
                    }

                    // Show the desktop and apply fade-in effect
                    desktop.style.display = 'block';
                    desktop.style.opacity = 0;
                    var fadeInEffect = setInterval(function() {
                        if (desktop.style.opacity < 1) {
                            desktop.style.opacity = parseFloat(desktop.style.opacity) + 0.1;
                        } else {
                            clearInterval(fadeInEffect);
                            if (isAutoReconnect) {
                                window.location.href = '../04_my_documents/index.php';
                            }
                        }
                    }, 500);
                }
            }, 100);
        }, 3000);
    }

    audio.addEventListener('ended', finishBootSequence);

    var playButton = reconnectButton;
    if (isAutoReconnect) {
        window.setTimeout(function() { playButton.click(); }, 500);
    }
});
