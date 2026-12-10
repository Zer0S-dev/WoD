<?php
$files = [
    'image_01' => 'image_01',
    'image_02' => 'image_02',
    'image_03' => 'image_03',
];
?>
<div class="window" id="main-window">
    <div class="title-bar">
        <span class="title" id="computer-title">My Computer</span>
        <span class="title" id="documents-title" style="display:none;">My Documents</span>
        <div class="title-bar-controls">
            <a href="#" class="control-button" data-window-action="minimize" data-window="main-window" aria-label="Minimize">_</a>
            <a href="#" class="control-button" data-window-action="maximize" data-window="main-window" aria-label="Maximize">□</a>
            <a href="#" class="control-button" data-window-action="close" data-window="main-window" aria-label="Close">×</a>
        </div>
    </div>

    <div class="window-body" id="computer-body">
        <div id="computer-view">
            <div class="grid ep04-computer-grid">
                <button type="button" class="desktop-folder" id="open-documents">
                    <img src="../../img/directory_filled.png" alt="">
                    <span>My Documents</span>
                </button>
            </div>
        </div>

        <div id="documents-view" hidden>
            <div class="documents-toolbar">
                <button type="button" id="back-to-computer">← Back</button>
                <span> C:\\My Documents</span>
            </div>

            <p class="documents-instruction">
                Some files appear to be damaged. Double-click a file to try to open it.
            </p>

            <div class="file-grid">
                <?php foreach ($files as $id => $baseName):
                    $state = $ep04Files[$id] ?? ['renamed' => false, 'opened' => false];
                    $filename = $baseName . ($state['renamed'] ? '.JPG' : '.slr');
                ?>
                    <button
                        type="button"
                        class="file-item"
                        data-file-id="<?= htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ?>"
                        data-renamed="<?= $state['renamed'] ? 'true' : 'false' ?>"
                        data-opened="<?= $state['opened'] ? 'true' : 'false' ?>"
                        aria-label="Open <?= htmlspecialchars($filename, ENT_QUOTES, 'UTF-8') ?>"
                    >
                        <span class="image-file-icon" aria-hidden="true"><span>JPG</span></span>
                        <span class="file-name"><?= htmlspecialchars($filename, ENT_QUOTES, 'UTF-8') ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="documents-status" id="documents-status">
                <span id="opened-count"><?= count(array_filter($ep04Files, static fn($f) => !empty($f['opened']))) ?></span> / 3 images recovered
            </div>

            <div class="ep04-complete" id="ep04-complete" <?= !array_reduce($ep04Files, static fn($ok, $f) => $ok && !empty($f['opened']), true) ? 'hidden' : '' ?>>
                <strong>File recovery complete.</strong>
                <p>All three images have been recovered and opened. New system data has been indexed.</p>
            </div>
        </div>
    </div>
</div>
