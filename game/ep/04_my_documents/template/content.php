<div id="desktop">
    <div class="my-computer" id="icon_my-computer">
        <a class="my-computer_icon" href="#" title="Open My Computer">
            <img src="../../img/my-computer.png" alt="My Computer" style="width:64px;height:64px;">
            <p class="my-computer_icon">My Computer</p>
        </a>
    </div>

    <div class="notepad" id="icon_notepad">
        <a class="notepad_icon" href="#" title="Open note.txt">
            <img src="../../img/notepad.png" alt="Notepad" style="width:64px;height:64px;">
            <p class="notepad_icon">note.txt</p>
        </a>
    </div>

    <div class="window" id="notepad-window">
        <div class="title-bar">
            <span class="title">note.txt</span>
            <div class="title-bar-controls">
                <a href="#" class="control-button" data-window-action="minimize" data-window="notepad-window" aria-label="Minimize">_</a>
                <a href="#" class="control-button" data-window-action="maximize" data-window="notepad-window" aria-label="Maximize">□</a>
                <a href="#" class="control-button" data-window-action="close" data-window="notepad-window" aria-label="Close">×</a>
            </div>
        </div>
        <div class="window-body notepad-body">
            <h2>Recovered notes</h2>
            <p><strong>J.W. — October 1996</strong></p>
            <p>The documents are still here. The system changed their names, but it did not erase everything.</p>
            <p>If an image refuses to open, check its extension. Do not trust what the system says is damaged.</p>
            <p class="note-signature">- J.W.</p>
        </div>
    </div>
</div>

<div class="system-dialog" id="rename-dialog" role="dialog" aria-modal="true" aria-labelledby="rename-title" hidden>
    <div class="title-bar">
        <span class="title" id="rename-title">File Error</span>
        <div class="title-bar-controls">
            <a href="#" class="control-button" id="rename-close" aria-label="Close">×</a>
        </div>
    </div>
    <div class="dialog-body">
        <div class="dialog-message">
            <span class="dialog-error-icon" aria-hidden="true">!</span>
            <p id="rename-message">The selected file cannot be opened. The file extension may be corrupted.<br><br>Would you like to rename this file?</p>
        </div>
        <label for="new-filename">Enter the correct filename:</label>
        <input type="text" id="new-filename" autocomplete="off" spellcheck="false">
        <p class="dialog-hint" id="rename-hint">Replace the incorrect extension with .JPG.</p>
        <p class="dialog-feedback" id="rename-feedback" aria-live="polite"></p>
        <div class="dialog-actions">
            <button type="button" id="rename-cancel">Cancel</button>
            <button type="button" id="rename-confirm">OK</button>
        </div>
    </div>
</div>

<div class="system-dialog image-viewer" id="image-viewer" role="dialog" aria-modal="true" aria-labelledby="viewer-title" hidden>
    <div class="title-bar">
        <span class="title" id="viewer-title">Image Viewer</span>
        <div class="title-bar-controls">
            <a href="#" class="control-button" id="viewer-close" aria-label="Close">×</a>
        </div>
    </div>
    <div class="viewer-body">
        <div class="recovered-image-placeholder">
            <div class="placeholder-picture" aria-hidden="true">▧</div>
            <strong id="viewer-filename">image_01.JPG</strong>
            <p>Image data successfully decoded.</p>
            <p class="asset-note">The final image artwork can be added here without changing the recovery mechanic.</p>
        </div>
    </div>
</div>
