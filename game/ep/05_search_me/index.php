<?php
declare(strict_types=1);
session_start();

if (empty($_SESSION['wod_ep04_complete'])) {
    header('Location: ../04_my_documents/index.php');
    exit;
}
if (empty($_SESSION['wod_ep05_csrf'])) {
    $_SESSION['wod_ep05_csrf'] = bin2hex(random_bytes(32));
}
$found = !empty($_SESSION['wod_ep05_found']);
$images = [
    'image_01' => 'image_01.JPG',
    'image_02' => 'image_02.JPG',
    'image_03' => 'image_03.JPG',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="wod-ep05-csrf" content="<?= htmlspecialchars($_SESSION['wod_ep05_csrf'], ENT_QUOTES, 'UTF-8') ?>">
    <title>Zer0S — My Computer</title>
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="css/search_me.css">
    <script src="../../js/scripts.js" defer></script>
    <script src="js/search_me.js" defer></script>
    <script src="../../js/draggable.js" defer></script>
</head>
<body class="ep05-body">
<div id="desktop" class="ep05-desktop">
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

    <div class="window ep05-main-window" id="main-window">
        <div class="title-bar">
            <span class="title" id="computer-title">My Computer</span>
            <span class="title" id="documents-title" style="display:none;">My Documents</span>
            <div class="title-bar-controls">
                <a href="#" class="control-button" data-window-action="minimize" data-window="main-window" aria-label="Minimize">_</a>
                <a href="#" class="control-button" data-window-action="maximize" data-window="main-window" aria-label="Maximize">□</a>
                <a href="#" class="control-button" data-window-action="close" data-window="main-window" aria-label="Close">×</a>
            </div>
        </div>
        <div class="window-body">
            <div id="computer-view">
                <div class="grid ep05-computer-grid">
                    <button type="button" class="desktop-folder" id="open-documents">
                        <img src="../../img/directory_filled.png" alt="">
                        <span>My Documents</span>
                    </button>
                </div>
            </div>
            <div id="documents-view" hidden>
                <div class="documents-toolbar">
                    <button type="button" id="back-to-computer">← Back</button>
                    <span>C:\\My Documents</span>
                </div>
                <div class="file-grid">
                    <?php foreach ($images as $id => $filename): ?>
                    <button type="button" class="file-item ep05-image-file" data-file-id="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>" aria-label="Open <?= htmlspecialchars($filename, ENT_QUOTES, 'UTF-8') ?>">
                        <img class="file-icon-image" src="../../img/<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>.png" alt="">
                        <span class="file-name"><?= htmlspecialchars($filename, ENT_QUOTES, 'UTF-8') ?></span>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="window ep05-notepad-window" id="notepad-window">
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
            <p>Some functions only respond when the keyboard is used. Keep trying.</p>
            <p class="note-signature">- J.W.</p>
        </div>
    </div>

    <div class="system-dialog image-viewer" id="image-viewer" role="dialog" aria-modal="true" aria-labelledby="viewer-title" hidden>
        <div class="title-bar">
            <span class="title" id="viewer-title">Image Viewer</span>
            <div class="title-bar-controls">
                <a href="#" class="control-button" data-window-action="minimize" data-window="image-viewer" aria-label="Minimize">_</a>
                <a href="#" class="control-button" data-window-action="maximize" data-window="image-viewer" aria-label="Maximize">□</a>
                <a href="#" class="control-button" data-window-action="close" data-window="image-viewer" aria-label="Close">×</a>
            </div>
        </div>
        <div class="viewer-body">
            <img id="viewer-image" src="" alt="Recovered image">
        </div>
    </div>

    <div id="blackout" class="blackout" aria-hidden="true"></div>

    <section id="search-window" class="search-window" role="dialog" aria-modal="true" aria-labelledby="search-title" hidden>
        <header class="title-bar">
            <span class="title" id="search-title">Find: All Files</span>
            <span class="title-bar-controls"><button type="button" class="control-button" id="close-search" aria-label="Close">×</button></span>
        </header>
        <div class="search-content">
            <div class="search-heading">
                <div class="search-icon" aria-hidden="true">⌕</div>
                <div><strong>Find: All Files</strong><p>Type the name of the file you want to find.</p></div>
            </div>
            <form id="find-form" autocomplete="off">
                <label for="filename">Named:</label>
                <input id="filename" name="filename" type="text" spellcheck="false" autocomplete="off" placeholder="Enter a filename">
                <div class="search-options"><span>Look in:</span><select aria-label="Look in"><option>My Computer</option></select></div>
                <p id="search-feedback" class="search-feedback" aria-live="polite"></p>
                <div class="search-actions">
                    <button type="submit" id="find-button">Find Now</button>
                    <button type="button" id="cancel-button">Cancel</button>
                </div>
            </form>
        </div>
    </section>

    <section id="found-window" class="found-window" role="status" <?= $found ? '' : 'hidden' ?>>
        <header class="title-bar"><span class="title">Search Results</span></header>
        <div class="found-content">
            <div class="found-icon" aria-hidden="true">▣</div>
            <h1>WoD.exe</h1>
            <p>One matching file was found.</p>
            <p class="found-path">C:\\WINDOWS\\SYSTEM\\WoD.exe</p>
            <p class="found-message">Executable located. Awaiting launch command...</p>
        </div>
    </section>

    <a class="documents-shortcut" href="../04_my_documents/index.php">Back to EP04</a>
</div>
</body>
</html>