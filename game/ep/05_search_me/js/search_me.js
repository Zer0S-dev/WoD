(() => {
    const csrf = document.querySelector('meta[name="wod-ep05-csrf"]')?.content || '';
    const blackout = document.getElementById('blackout');
    const searchWindow = document.getElementById('search-window');
    const foundWindow = document.getElementById('found-window');
    const filename = document.getElementById('filename');
    const feedback = document.getElementById('search-feedback');
    const form = document.getElementById('find-form');
    const closeButton = document.getElementById('close-search');
    const cancelButton = document.getElementById('cancel-button');

    let pressCount = 0;
    let resetTimer = null;
    let opening = false;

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
        opening = true;
        window.clearTimeout(resetTimer);
        searchWindow.hidden = false;
        filename.focus();
    }

    document.addEventListener('keydown', event => {
        if (event.key.toLowerCase() !== 'f' || event.repeat || searchWindow.hidden === false || !foundWindow.hidden) return;
        if (event.ctrlKey || event.altKey || event.metaKey) return;

        event.preventDefault();
        pressCount += 1;

        if (pressCount === 1) {
            startSequenceTimer();
            return;
        }
        if (pressCount === 2) {
            blackout.classList.add('active');
            startSequenceTimer();
            return;
        }
        if (pressCount >= 3) {
            openSearch();
            resetSequence();
        }
    });

    function closeSearch() {
        searchWindow.hidden = true;
        blackout.classList.remove('active');
        opening = false;
        resetSequence();
    }
    closeButton.addEventListener('click', closeSearch);
    cancelButton.addEventListener('click', closeSearch);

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
