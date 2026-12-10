
</div>
<script>
document.addEventListener('click', function (event) {
    const control = event.target.closest('[data-window-action]');
    if (!control) return;

    event.preventDefault();

    const windowId = control.dataset.window;
    const gameWindow = document.getElementById(windowId);
    if (!gameWindow) return;

    if (control.dataset.windowAction === 'minimize') {
        gameWindow.style.display = 'none';
        gameWindow.classList.remove('is-maximized');
    }

    if (control.dataset.windowAction === 'maximize') {
        gameWindow.classList.toggle('is-maximized');
    }
});

document.getElementById('icon_my-computer')?.addEventListener('click', function (event) {
    event.preventDefault();
    document.getElementById('main-window').style.display = 'flex';
    document.getElementById('my-computer-title').style.display = 'block';
    document.getElementById('settings-title').style.display = 'none';
    document.getElementById('my-documents-title').style.display = 'none';
});

document.getElementById('icon_notepad')?.addEventListener('click', function (event) {
    event.preventDefault();
    document.getElementById('notepad-window').style.display = 'flex';
});

document.getElementById('main-close-button')?.addEventListener('click', function (event) {
    event.preventDefault();
    const mainWindow = document.getElementById('main-window');
    mainWindow.style.display = 'none';
    mainWindow.classList.remove('is-maximized');
    document.querySelector('.grid').style.display = 'grid';
    document.getElementById('settings').style.display = 'none';
    document.getElementById('my-documents').style.display = 'none';
});

document.getElementById('notepad-close-button')?.addEventListener('click', function (event) {
    event.preventDefault();
    const notepadWindow = document.getElementById('notepad-window');
    notepadWindow.style.display = 'none';
    notepadWindow.classList.remove('is-maximized');
});

document.getElementById('alert-close-button')?.addEventListener('click', function (event) {
    event.preventDefault();
    document.getElementById('alert-box').style.display = 'none';
});

document.getElementById('ok-button')?.addEventListener('click', function (event) {
    event.preventDefault();
    document.getElementById('alert-box').style.display = 'none';
});

function closeMessageBox() {
    const alertBox = document.getElementById('alert-box');
    if (alertBox) alertBox.style.display = 'none';
}

// CHECKPOINT LIFE IF >1 HIDE COLOR RESTORE
document.getElementById('settings_icon')?.addEventListener('click', function (event) {
    event.preventDefault();
    document.querySelector('.grid').style.display = 'none';

    const userLife = <?= json_encode($userLife ?? 1) ?>;
    document.getElementById('settings').style.display = userLife > 1 ? 'none' : 'block';
    document.getElementById('my-documents').style.display = 'none';
    document.getElementById('my-computer-title').style.display = 'none';
    document.getElementById('settings-title').style.display = 'block';
    document.getElementById('my-documents-title').style.display = 'none';
});

document.getElementById('my-documents_icon')?.addEventListener('click', function (event) {
    event.preventDefault();
    document.querySelector('.grid').style.display = 'none';
    document.getElementById('settings').style.display = 'none';
    document.getElementById('my-documents').style.display = 'block';
    document.getElementById('my-computer-title').style.display = 'none';
    document.getElementById('settings-title').style.display = 'none';
    document.getElementById('my-documents-title').style.display = 'block';
});
</script>
<script src="js/restore_colors.js"></script>
<script src="../../js/draggable.js"></script>
</body>
</html>
