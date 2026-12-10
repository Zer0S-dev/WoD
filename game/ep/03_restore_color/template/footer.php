 
</div>
<script>
(function () {
    function initWindowControls() {
        // Use event delegation so controls work even when their window is shown later.
        document.addEventListener('click', function (event) {
            const control = event.target.closest('.control-button');
            if (!control) return;

            const action = control.dataset.windowAction;
            const targetId = control.dataset.window || (
                control.id === 'main-close-button' ? 'main-window' :
                control.id === 'notepad-close-button' ? 'notepad-window' : null
            );

            if (!action && !targetId && control.id !== 'alert-close-button') return;

            event.preventDefault();
            event.stopPropagation();

            if (control.id === 'alert-close-button') {
                const alert = document.getElementById('alert-box');
                if (alert) alert.style.display = 'none';
                return;
            }

            const target = targetId ? document.getElementById(targetId) : null;
            if (!target) return;

            if (action === 'minimize') {
                target.style.display = 'none';
                target.classList.remove('is-maximized');
                return;
            }

            if (action === 'maximize') {
                const wasMaximized = target.classList.contains('is-maximized');
                target.classList.toggle('is-maximized', !wasMaximized);
                if (wasMaximized) {
                    target.style.position = 'absolute';
                    target.style.width = '';
                    target.style.height = '';
                }
                return;
            }

            // Close controls (×)
            if (control.id === 'main-close-button' || control.id === 'notepad-close-button') {
                target.style.display = 'none';
                target.classList.remove('is-maximized');
            }
        }, true);

        const ok = document.getElementById('ok-button');
        if (ok) {
            ok.addEventListener('click', function (event) {
                event.preventDefault();
                const alert = document.getElementById('alert-box');
                if (alert) alert.style.display = 'none';
            });
        }

        // Desktop icons and inner sections
        const mainWindow = document.getElementById('main-window');
        const notepadWindow = document.getElementById('notepad-window');
        const grid = document.querySelector('#main-window .grid');
        const settings = document.getElementById('settings');
        const docs = document.getElementById('my-documents');

        function openMain(section) {
            if (!mainWindow) return;
            mainWindow.style.display = 'flex';
            if (grid) grid.style.display = section === 'computer' ? 'grid' : 'none';
            if (settings) settings.style.display = section === 'settings' ? 'block' : 'none';
            if (docs) docs.style.display = section === 'documents' ? 'block' : 'none';
            const titleIds = {
                computer: 'my-computer-title',
                settings: 'settings-title',
                documents: 'my-documents-title'
            };
            Object.entries(titleIds).forEach(([key, id]) => {
                const el = document.getElementById(id);
                if (el) el.style.display = key === section ? 'block' : 'none';
            });
        }

        document.getElementById('icon_my-computer')?.addEventListener('click', e => {
            e.preventDefault(); openMain('computer');
        });
        document.getElementById('icon_notepad')?.addEventListener('click', e => {
            e.preventDefault();
            if (notepadWindow) notepadWindow.style.display = 'flex';
        });
        document.getElementById('settings_icon')?.addEventListener('click', e => {
            e.preventDefault(); openMain('settings');
        });
        document.getElementById('my-documents_icon')?.addEventListener('click', e => {
            e.preventDefault(); openMain('documents');
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initWindowControls, { once: true });
    } else {
        initWindowControls();
    }
})();
</script>
<script src="js/restore_colors.js"></script>
<script src="../../js/draggable.js"></script>
</body>
</html>
