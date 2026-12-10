(() => {
    const csrf = document.querySelector('meta[name="wod-ep05-csrf"]')?.content || '';
    const blackout = document.getElementById('blackout');
    const searchWindow = document.getElementById('search-window');
    const foundWindow = document.getElementById('found-window');
    const filename = document.getElementById('filename');
    const feedback = document.getElementById('search-feedback');
    const form = document.getElementById('find-form');
    const mainWindow = document.getElementById('main-window');
    const notepadWindow = document.getElementById('notepad-window');
    const computerView = document.getElementById('computer-view');
    const documentsView = document.getElementById('documents-view');
    const computerTitle = document.getElementById('computer-title');
    const documentsTitle = document.getElementById('documents-title');
    const viewer = document.getElementById('image-viewer');
    const viewerImage = document.getElementById('viewer-image');

    function showWindow(element) {
        if (!element) return;
        element.style.display = 'flex';
        if (element.dataset.ep05Positioned !== 'true') {
            element.style.transform = 'none';
            element.style.left = Math.max(0, (window.innerWidth - element.offsetWidth) / 2) + 'px';
            element.style.top = Math.max(0, (window.innerHeight - element.offsetHeight) / 2) + 'px';
            element.dataset.ep05Positioned = 'true';
        }
    }
    function openComputer() {
        showWindow(mainWindow);
        computerView.hidden = false;
        documentsView.hidden = true;
        computerTitle.style.display = 'block';
        documentsTitle.style.display = 'none';
    }
    function openDocuments() {
        showWindow(mainWindow);
        computerView.hidden = true;
        documentsView.hidden = false;
        computerTitle.style.display = 'none';
        documentsTitle.style.display = 'block';
    }
    document.getElementById('icon_my-computer')?.addEventListener('click', event => { event.preventDefault(); openComputer(); });
    document.getElementById('icon_notepad')?.addEventListener('click', event => { event.preventDefault(); showWindow(notepadWindow); });
    document.getElementById('open-documents')?.addEventListener('click', openDocuments);
    document.getElementById('back-to-computer')?.addEventListener('click', openComputer);

    document.querySelectorAll('.file-item').forEach(file => {
        file.addEventListener('click', () => {
            const id = file.dataset.fileId;
            viewerImage.src = '../../img/' + id + '.png';
            document.getElementById('viewer-title').textContent = file.querySelector('.file-name')?.textContent || 'Image Viewer';
            viewer.hidden = false;
            showWindow(viewer);
        });
    });
    document.addEventListener('click', event => {
        const control = event.target.closest('.control-button');
        if (!control) return;
        event.preventDefault();
        const target = document.getElementById(control.dataset.window);
        const action = control.dataset.windowAction;
        if (action === 'minimize' || action === 'close') {
            if (target) target.style.display = 'none';
        } else if (action === 'maximize') {
            target?.classList.toggle('is-maximized');
        }
    });

    function closeAllWindows() {
        [mainWindow, notepadWindow, viewer].forEach(element => {
            if (element) element.style.display = 'none';
        });
    }

    let pressCount = 0;
    let resetTimer = null;
    function resetSequence() {
        pressCount = 0;
        window.clearTimeout(resetTimer);
    }
    function startSequenceTimer() {
        window.clearTimeout(resetTimer);
        resetTimer = window.setTimeout(() => {
            pressCount = 0;
            blackout.classList.remove('active');
        }, 2500);
    }
    function openSearch() {
        window.clearTimeout(resetTimer);
        searchWindow.hidden = false;
        filename.focus();
    }
    document.addEventListener('keydown', event => {
        if (event.key.toLowerCase() !== 'f' || event.repeat || !searchWindow.hidden || !foundWindow.hidden) return;
        if (event.ctrlKey || event.altKey || event.metaKey) return;
        if (event.target && /INPUT|TEXTAREA|SELECT/.test(event.target.tagName)) return;
        event.preventDefault();
        pressCount++;
        if (pressCount === 1) {
            closeAllWindows();
            startSequenceTimer();
        } else if (pressCount === 2) {
            blackout.classList.add('active');
            startSequenceTimer();
        } else {
            openSearch();
            resetSequence();
        }
    });

    function closeSearch() {
        searchWindow.hidden = true;
        blackout.classList.remove('active');
        resetSequence();
    }
    document.getElementById('close-search')?.addEventListener('click', closeSearch);
    document.getElementById('cancel-button')?.addEventListener('click', closeSearch);

    form.addEventListener('submit', async event => {
        event.preventDefault();
        feedback.textContent = '';
        const value = filename.value.trim();
        if (!value) {
            feedback.textContent = 'Enter a filename to search.';
            filename.focus();
            return;
        }
        const button = document.getElementById('find-button');
        button.disabled = true;
        try {
            const response = await fetch('controllers/search_action.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ filename: value, csrf })
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.error || 'Search failed.');
            searchWindow.hidden = true;
            foundWindow.hidden = false;
            blackout.classList.remove('active');
        } catch (error) {
            feedback.textContent = error.message;
        } finally {
            button.disabled = false;
        }
    });
    if (!foundWindow.hidden) {
        searchWindow.hidden = true;
        blackout.classList.remove('active');
    }
})();