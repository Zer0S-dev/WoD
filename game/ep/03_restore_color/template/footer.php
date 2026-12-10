 
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const byId = (id) => document.getElementById(id);
    const mainWindow = byId('main-window');
    const notepadWindow = byId('notepad-window');
    const desktopGrid = document.querySelector('#main-window .grid');
    const settings = byId('settings');
    const documents = byId('my-documents');
    const settingsIcon = byId('settings_icon');
    const documentsIcon = byId('my-documents_icon');
    const userLife = <?= json_encode($userLife ?? 1) ?>;

    function showMainSection(section) {
        if (!mainWindow) return;
        mainWindow.style.display = 'flex';

        if (desktopGrid) desktopGrid.style.display = section === 'computer' ? 'grid' : 'none';
        if (settings) settings.style.display = section === 'settings' ? 'block' : 'none';
        if (documents) documents.style.display = section === 'documents' ? 'block' : 'none';

        const titles = {
            computer: 'my-computer-title',
            settings: 'settings-title',
            documents: 'my-documents-title'
        };
        Object.entries(titles).forEach(([key, id]) => {
            const title = byId(id);
            if (title) title.style.display = key === section ? 'block' : 'none';
        });

        if (section === 'settings' && Number(userLife) > 1) {
            const puzzle = settings?.querySelector('.container');
            if (puzzle) puzzle.style.display = 'none';
            const message = byId('message');
            if (message) message.textContent = 'Colors have already been restored.';
        }
    }

    document.addEventListener('click', function (event) {
        const action = event.target.closest('[data-window-action]');
        if (action) {
            event.preventDefault();
            const target = byId(action.dataset.window);
            if (!target) return;

            if (action.dataset.windowAction === 'minimize') {
                target.style.display = 'none';
                target.classList.remove('is-maximized');
            } else if (action.dataset.windowAction === 'maximize') {
                target.classList.toggle('is-maximized');
            }
            return;
        }

        if (event.target.closest('#icon_my-computer')) {
            event.preventDefault();
            showMainSection('computer');
            return;
        }

        if (event.target.closest('#icon_notepad')) {
            event.preventDefault();
            if (notepadWindow) notepadWindow.style.display = 'flex';
            return;
        }

        if (event.target.closest('#settings_icon')) {
            event.preventDefault();
            showMainSection('settings');
            return;
        }

        if (event.target.closest('#my-documents_icon')) {
            event.preventDefault();
            showMainSection('documents');
            return;
        }

        if (event.target.closest('#main-close-button')) {
            event.preventDefault();
            if (mainWindow) {
                mainWindow.style.display = 'none';
                mainWindow.classList.remove('is-maximized');
            }
            return;
        }

        if (event.target.closest('#notepad-close-button')) {
            event.preventDefault();
            if (notepadWindow) {
                notepadWindow.style.display = 'none';
                notepadWindow.classList.remove('is-maximized');
            }
            return;
        }

        if (event.target.closest('#alert-close-button, #ok-button')) {
            event.preventDefault();
            const alertBox = byId('alert-box');
            if (alertBox) alertBox.style.display = 'none';
        }
    });
});
</script>
<script src="js/restore_colors.js"></script>
<script src="../../js/draggable.js"></script>
</body>
</html>
