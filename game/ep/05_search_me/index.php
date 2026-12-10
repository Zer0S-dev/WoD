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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="wod-ep05-csrf" content="<?= htmlspecialchars($_SESSION['wod_ep05_csrf'], ENT_QUOTES, 'UTF-8') ?>">
    <title>Zer0S — Find</title>
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="css/search_me.css">
    <script src="js/search_me.js" defer></script>
</head>
<body class="ep05-body">
    <main id="desktop" class="ep05-desktop">
        <div class="desktop-icon">
            <img src="../../img/my-computer.png" alt="">
            <span>My Computer</span>
        </div>
        <div class="desktop-icon">
            <img src="../../img/notepad.png" alt="">
            <span>note.txt</span>
        </div>
        <div class="desktop-status">Zer0S — System ready</div>
        <a class="documents-shortcut" href="../04_my_documents/index.php">My Documents</a>

        <div id="blackout" class="blackout" aria-hidden="true"></div>

        <section id="search-window" class="search-window" role="dialog" aria-modal="true" aria-labelledby="search-title" hidden>
            <header class="title-bar">
                <span class="title" id="search-title">Find: All Files</span>
                <span class="title-bar-controls"><button type="button" class="control-button" id="close-search" aria-label="Close">×</button></span>
            </header>
            <div class="search-content">
                <div class="search-heading">
                    <div class="search-icon" aria-hidden="true">⌕</div>
                    <div>
                        <strong>Find: All Files</strong>
                        <p>Type the name of the file you want to find.</p>
                    </div>
                </div>
                <form id="find-form" autocomplete="off">
                    <label for="filename">Named:</label>
                    <input id="filename" name="filename" type="text" spellcheck="false" autocomplete="off" placeholder="Enter a filename">
                    <div class="search-options">
                        <span>Look in:</span>
                        <select aria-label="Look in"><option>My Computer</option></select>
                    </div>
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
    </main>
</body>
</html>
