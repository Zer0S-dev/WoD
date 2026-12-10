(() => {
    const csrf = document.querySelector('meta[name="wod-ep04-csrf"]')?.content || '';
    const mainWindow = document.getElementById('main-window');
    const notepadWindow = document.getElementById('notepad-window');
    const computerView = document.getElementById('computer-view');
    const documentsView = document.getElementById('documents-view');
    const computerTitle = document.getElementById('computer-title');
    const documentsTitle = document.getElementById('documents-title');
    const renameDialog = document.getElementById('rename-dialog');
    const renameInput = document.getElementById('new-filename');
    const renameFeedback = document.getElementById('rename-feedback');
    const viewer = document.getElementById('image-viewer');
    const viewerFilename = document.getElementById('viewer-filename');
    const renameTargets = {
        image_01: 'image_01.JPG',
        image_02: 'image_02.JPG',
        image_03: 'image_03.JPG'
    };

    let selectedFileId = null;

    function showWindow(element) {
        if (!element) return;
        element.style.display = 'flex';
        // Windows start centered; after that the shared draggable script can move them.
        if (element.dataset.ep04Positioned !== 'true') {
            element.style.transform = 'none';
            element.style.left = Math.max(0, (window.innerWidth - element.offsetWidth) / 2) + 'px';
            element.style.top = Math.max(0, (window.innerHeight - element.offsetHeight) / 2) + 'px';
            element.dataset.ep04Positioned = 'true';
        }
    }

    function closeDialog(element) {
        if (element) element.hidden = true;
    }

    function openDocuments() {
        if (!mainWindow) return;
        showWindow(mainWindow);
        computerView.hidden = true;
        documentsView.hidden = false;
        computerTitle.style.display = 'none';
        documentsTitle.style.display = 'block';
    }

    function openComputer() {
        if (!mainWindow) return;
        showWindow(mainWindow);
        documentsView.hidden = true;
        computerView.hidden = false;
        documentsTitle.style.display = 'none';
        computerTitle.style.display = 'block';
    }

    document.getElementById('icon_my-computer')?.addEventListener('click', event => {
        event.preventDefault();
        openComputer();
    });

    document.getElementById('icon_notepad')?.addEventListener('click', event => {
        event.preventDefault();
        showWindow(notepadWindow);
    });

    document.getElementById('open-documents')?.addEventListener('click', openDocuments);
    document.getElementById('back-to-computer')?.addEventListener('click', openComputer);

    document.addEventListener('click', event => {
        const control = event.target.closest('.control-button');
        if (!control) return;

        event.preventDefault();
        const action = control.dataset.windowAction;
        const targetId = control.dataset.window;

        if (action === 'minimize' || action === 'close') {
            const target = document.getElementById(targetId);
            if (target) target.style.display = 'none';
            return;
        }

        if (action === 'maximize') {
            const target = document.getElementById(targetId);
            target?.classList.toggle('is-maximized');
        }
    });

    async function sendAction(action, fileId, filename = '') {
        const response = await fetch('controllers/file_action.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action, file_id: fileId, filename, csrf })
        });
        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.error || 'The operation failed.');
        }
        return data;
    }

    function showRenameDialog(fileId) {
        selectedFileId = fileId;
        renameInput.value = fileId + '.slr';
        renameInput.placeholder = '';
        renameFeedback.textContent = '';
        renameDialog.hidden = false;
        window.setTimeout(() => renameInput.focus(), 0);
    }

    document.querySelectorAll('.file-item').forEach(file => {
        file.addEventListener('click', async () => {
            const fileId = file.dataset.fileId;
            if (file.dataset.renamed !== 'true') {
                showRenameDialog(fileId);
                return;
            }

            try {
                const data = await sendAction('open', fileId);
                viewerFilename.textContent = data.filename;
                viewer.dataset.fileId = fileId;
                viewer.hidden = false;
                updateProgress(data.opened_count, data.complete);
            } catch (error) {
                window.alert(error.message);
            }
        });
    });

    document.getElementById('rename-confirm')?.addEventListener('click', async () => {
        if (!selectedFileId) return;

        try {
            const data = await sendAction('rename', selectedFileId, renameInput.value.trim());
            const file = document.querySelector('.file-item[data-file-id="' + selectedFileId + '"]');
            if (file) {
                file.dataset.renamed = 'true';
                const icon = file.querySelector('.file-icon-image');
                if (icon) icon.src = '../../img/' + selectedFileId + '.png';
                const name = file.querySelector('.file-name');
                if (name) name.textContent = data.filename;
                file.setAttribute('aria-label', 'Open ' + data.filename);
            }
            closeDialog(renameDialog);
            selectedFileId = null;
            if (data.complete) {
                window.setTimeout(() => {
                    window.location.href = '../05_search_me/index.php';
                }, 900);
            }
        } catch (error) {
            if (error.message.startsWith('Incorrect filename.')) {
                window.location.href = 'controllers/bsod.php';
                return;
            }
            renameFeedback.textContent = error.message;
            renameInput.focus();
            renameInput.select();
        }
    });

    function cancelRename(event) {
        event?.preventDefault();
        closeDialog(renameDialog);
        selectedFileId = null;
    }

    document.getElementById('rename-cancel')?.addEventListener('click', cancelRename);
    document.getElementById('rename-close')?.addEventListener('click', cancelRename);
    document.getElementById('viewer-close')?.addEventListener('click', event => {
        event.preventDefault();
        closeDialog(viewer);
    });

    renameInput?.addEventListener('keydown', event => {
        if (event.key === 'Enter') document.getElementById('rename-confirm')?.click();
        if (event.key === 'Escape') cancelRename(event);
    });

    function updateProgress(openedCount, complete) {
        const completion = document.getElementById('ep04-complete');
        if (completion) completion.hidden = !complete;
    }

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeDialog(renameDialog);
            closeDialog(viewer);
        }
    });
})();
