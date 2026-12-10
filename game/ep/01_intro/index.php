<?php
// Zer0S standalone page. PHP entry point; presentation preserved from the original prototype.
session_start();
$autoReconnect = !empty($_SESSION['wod_auto_reconnect']);
unset($_SESSION['wod_auto_reconnect']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZerOS 1.0</title>

    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="css/intro.css">
    <script src="../../js/scripts.js"></script>
 
</head>
<body>
  <button id="playButton" data-auto-reconnect="<?php echo $autoReconnect ? 'true' : 'false'; ?>">RECONNECT</button>
  <audio id="audio" src="audio/56k.mp3" preload="auto"></audio>
  <div id="startingText" style="display:none;">
    Connecting<span id="dots"></span>
</div>

    <pre id="zerologo">
<span class="zero">
                                                                                                                 
   **********************                                              **###**            ****##****   *  
   ##%%           #***#%                                            **#%     %**        **#%       %##*#  
   #             ***##                                             **#%       ##*      **#           %##  
   #            ***#%                                             **##         #**    #**#            %#  
              ****#%                                             ***##         #***   ##***            #  
             ***##               **###****        ***#  *****    ***#          ##**#   ##****             
            ***#%              *#      %#***   %%%#**# #%%####   #**#   ****   ##**#    %##******         
          ***##%             **#        ##***     #**#%          #**#  ******* ##**#      %%#*******      
         ***#%               ***************#     #*##           #**#  ##***#% #**##         %%##******   
        ***#%               #*##                  #**#           #**#   %%%%   #**##            @%##***** 
      ***##%                #**#                  #**#           #**#          #**#                 %#****
     ***#%                  ##**                  #**#           %#**#         #*##    *             %#**#
   ****#%               *    #***           #     #**#            %#**        **##     *              #*##
  ***##%               *#    %#****       *#      #**#             %#**       *##      #**            *## 
 ***##              ***##      %#********#%       ****              %#**     *#%       ##***        **#%  
%%%%%%%%%%%%%%%%%%%%%%%%         %%####%%      #%%%%%%%%#              %#**#%          %   %%%#***#%%%    
                                                                                                                 
</span>
    </pre>

<div id="desktop">

    <div class="my-computer" id="icon_my-computer">
        <a class="my-computer_icon" href="#" alt="" title="Demarrer l'aventure !">
            <img src="../../img/my-computer.png" alt="my-computer_icon.png" style="width: 64px; height: 64px; vertical-align: middle; margin-right: 5px;">
            <p class="my-computer_icon">My Computer</p>
        </a>
    </div>

    <div class="notepad" id="icon_notepad">
        <a class="notepad_icon" href="#" alt="" title="Demarrer l'aventure !">
            <img src="../../img/notepad.png" alt="notepad_icon.png" style="width: 64px; height: 64px; vertical-align: middle; margin-right: 5px;">
            <p class="notepad_icon">note.txt</p>
        </a>
    </div>
    <input type="checkbox" id="minimize" class="toggle-input">
    <input type="checkbox" id="maximize" class="toggle-input">
    <div class="window" id="notepad-window">
        <div class="title-bar">
            <span class="title">note.txt</span>
            <div class="title-bar-controls">
                <label for="minimize" class="control-button">_</label>
                <label for="maximize" class="control-button">□</label>
                <a href="#" id="close-button" class="control-button">×</a>
            </div>
        </div>
        <div class="window-body">
            <h1>Important: Read Immediately</h1>
            <p><strong>March 7, 1995</strong></p>
            <p>I don’t know who you are, or why you’re here, but if you’ve found this note, then it’s already too late. The computer—it’s <em>alive</em> now. I swear it wasn’t like this when I first started. At first, it was just a few strange glitches. Random icons disappearing, text files corrupting without reason. I thought it was just the system, a bug that could be patched.</p>

            <p>But now? Now, it’s different. It’s <em>hunting</em>.</p>

            <p>The programs don’t open the same way anymore. They freeze, flicker, and twist into shapes they were never meant to take. The errors… they don’t even make sense. "Function unavailable" — that’s the least of it. I’ve seen messages that shouldn’t exist in this operating system. Files that come from nowhere. Folders that I didn’t create, but they’re there. And the voices… oh god, the voices.</p>

            <p>I tried to restore the database, but it’s no use. I can hear the system—feel it—pushing back. It’s pulling at me, trying to drag me deeper. Maybe that’s what happened to the last one. The one who vanished before me. Maybe they got too close.</p>

            <p>You’re not safe here, but you <strong>can</strong> fix it. If you have the right tools, that is. The system’s corrupted, but it can still be restored. You need to <strong>restore the DB</strong>—it’s the only way. You’ll need <a href="https://www.mamp.info" tagret="_blank"><span class="warning">MAMP</span></a> or <a href="https://www.wampserver.com/" tagret="_blank"><span class="warning">WAMP</span></a>. Don’t ask me why, I don’t know anymore. Maybe it’s the only way to patch the <em>hole</em> that’s grown too large. But it won’t be easy. The system knows you’re coming. It <em>watches</em> you now.</p>

            <p class="instruction">Once you have the tools, you must reboot the computer by moving the root directory on the server. Do it carefully, or everything will be lost. The system will try to fight back—don’t let it stop you.</p>

            <p>You have one chance to fix it. If you’re still reading this, it’s already too late for me. Don’t stay too long. You won’t be able to escape once you’ve seen everything.</p>

            <p class="note-footer">Good luck... you’ll need it.</p>
            <p class="note-footer"><strong>"J.W."</strong></p>
        </div>
    </div>

    <div id="alert-box">
        <div class="title-bar">
            <span class="title">CORRUPTED</span>
            <div class="title-bar-controls">
             <a href="#" id="close-button" class="control-button">X</a>
         </div>
     </div>
     <p class="message error">ERROR: My Computer is corrupted. Please reinstall database.</P>
        <form method="POST">
            <a href="#" id="ok-button" class="button">OK</a>
        </form>
    </div>
</div>

<div id="message-box">
    <div class="title-bar">
        <span class="title">SYSTEM ERROR</span>
        <div class="title-bar-controls">
            <a href="../02_restore_db/check.php" class="control-button">×</a>
        </div>
    </div>
    <p class="message error">ERROR: Zer0S Corrupted. Click OK to continue.</P>
        <form method="POST">
            <a href="../02_restore_db/check.php" class="button">OK</a>
        </form>
    </div>
</div>
<script>

document.getElementById('icon_my-computer').addEventListener('click', function() {
    document.getElementById('alert-box').style.display = 'block';
    var popupSound = new Audio('../../audio/popup.mp3');
    popupSound.play().catch(function(error) {
        console.error('Error playing popup sound:', error);
    });
});

document.getElementById('icon_notepad').addEventListener('click', function() {
    document.getElementById('notepad-window').style.display = 'flex';
});

</script>
<script src="js/intro.js"></script>
<script src="../../js/draggable.js"></script>
<script src="../../js/popup.js"></script>
</body> 
</html>
