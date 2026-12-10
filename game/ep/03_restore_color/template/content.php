<!--MAIN CONTENT-->
<!--MY COMPUTER THE ONLY WAY TO INTERACT WITH COMPUTER-->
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
<!--NOTE.TXT GOOD HELP-->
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
    <h1>It's Not What I Think</h1>
    <p><strong>Oct 15, 1996</strong></p>
    <p>I don’t know how much longer I can stay connected to this thing. It feels like the machine is aware of my every move. It’s watching me. Waiting. The whispers... I hear them, even when I’m not near the computer.</p>

    <p>There’s something wrong with the color. This isn’t just a glitch. I can feel it—like the system is pulling on me, draining me. When the screen turns grey, it’s as if I’m slipping away. I’ve seen things—pieces of people, fragments of them trapped inside. The system absorbs them. Their souls... fading into the code.</p>

    <p>I’m telling you this because you need to hurry. Don’t let it catch you. The system—it feeds on fear, on doubt. I tried to break free, but there’s no escape once you’ve seen too much. I found **windows**, doors hidden deep in the code, but they only open if you can unlock the color.</p>

    <p class="instruction">If you see something **moving in the corners of the screen**, don’t stare at it. Don’t even look. Just keep moving forward.</p>

    <p class="note-footer">You still have a chance to fix this. Don’t look back. Trust no one, especially the system.</p>
    <p class="note-footer"><strong>- J.W</strong></p>
</div>

</div>
<!--ALERT BOX FOR GAME POPUP AFTER ACTION-->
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
<!--MESSAGE BOX TO DISPLAY ADDITIONAL INFO-->
<div id="message-box">
    <div class="title-bar">
        <span class="title">DB NOT FOUND</span>
        <div class="title-bar-controls">
            <a href="../02_restore_db/check.html" class="control-button">×</a>
        </div>
    </div>
    <p class="message error">ERROR: Database Corruption Detected. Please reinstall the database to restore functionality.</P>
        <form method="POST">
            <a href="../02_restore_db/check.html" class="button">OK</a>
        </form>
    </div>
</div>