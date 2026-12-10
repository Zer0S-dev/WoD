  <!-- ICONS GRID -->
  <div class="grid">
   <a href="#" class="my-computer_icon" id="settings_icon">
    <div class="icon">
        <img src="../../img/settings.png" alt="icon_settings">
        <span class="my-computer_icon">Settings</span>
    </div>
</a>

<a href="#" class="my-computer_icon" id="my-documents_icon">
    <div class="icon">
        <img src="../../img/directory_empty.png" alt="icon_directory_empty">
            <!--IF FILLED
             <img src="../../img/directory_filled.png" alt="icon_directory_filled">
         -->
         <span class="my-computer_icon">My Documents</span>
     </div>
 </a>
 <!--SEE YOU LATER
         <a href="#" class="my-computer_icon">
        <div class="icon">
            <img src="../../img/my-computer.png" alt="Icon 3">
            <span class="my-computer_icon">Icon 3</span>
        </div>
        </a>
         <a href="#" class="my-computer_icon">
        <div class="icon">
            <img src="../../img/my-computer.png" alt="Icon 4">
            <span class="my-computer_icon">Icon 4</span>
        </div>
        </a>
         <a href="#" class="my-computer_icon">
        <div class="icon">
            <img src="../../img/my-computer.png" alt="Icon 5">
            <span class="my-computer_icon">Icon 5</span>
        </div>
        </a>
         <a href="#" class="my-computer_icon">
        <div class="icon">
            <img src="../../img/my-computer.png" alt="Icon 6">
            <span class="my-computer_icon">Icon 6</span>
        </div>
        </a>
         <a href="#" class="my-computer_icon">
        <div class="icon">
            <img src="../../img/my-computer.png" alt="Icon 7">
            <span class="my-computer_icon">Icon 7</span>
        </div>
        </a>
         <a href="#" class="my-computer_icon">
        <div class="icon">
            <img src="../../img/my-computer.png" alt="Icon 8">
            <span class="my-computer_icon">Icon 8</span>
        </div>
        </a>
         <a href="#" class="my-computer_icon">
        <div class="icon">
            <img src="../../img/my-computer.png" alt="Icon 9">
            <span class="my-computer_icon">Icon 9</span>
        </div>
        </a>
    -->
</div>
<!-- Settings content here -->
<div id="settings" style="display: none;">
    <h1>Recalibrate Colors</h1>
    <p>Enter the correct values.</p>
    <div class="container">
        <div class="circle-container">
            <div class="color-circle" id="red-circle"></div><p>Red</p>
            <input type="text" id="red-input">
        </div>
        <div class="circle-container">
            <div class="color-circle" id="green-circle"></div><p>Green</p>
            <input type="text" id="green-input">
        </div>
        <div class="circle-container">
            <div class="color-circle" id="blue-circle"></div><p>Blue</p>
            <input type="text" id="blue-input">
        </div>
        <button id="done-button">Click Only If Done</button>
    </div>
    <div id="message"></div>
    <div id="countdown"></div>
</div>

<!-- My documents content here -->
<div id="my-documents" style="display: none;">
    <h2>My Documents</h2>
    <p>Empty.</p>
</div>

