<?php
declare(strict_types=1);

/*
 * World of Doudindon — 3D Asset Viewer
 * Scans ./assets recursively for .glb, .gltf and .fbx files.
 */
$assetRoot = __DIR__ . DIRECTORY_SEPARATOR . 'assets';
$models = [];

if (is_dir($assetRoot) && is_readable($assetRoot)) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($assetRoot, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if (!$file->isFile() || $file->isLink()) continue;
        $extension = strtolower($file->getExtension());
        if (!in_array($extension, ['glb', 'gltf', 'fbx'], true)) continue;

        $relative = substr($file->getPathname(), strlen($assetRoot) + 1);
        $relative = str_replace(DIRECTORY_SEPARATOR, '/', $relative);
        $url = 'assets/' . implode('/', array_map('rawurlencode', explode('/', $relative)));

        $models[] = [
            'name' => basename($relative),
            'path' => $relative,
            'url' => $url,
            'type' => $extension
        ];
    }
}

usort($models, static fn(array $a, array $b): int => strnatcasecmp($a['path'], $b['path']));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>World of Doudindon — Asset Viewer</title>
<link rel="stylesheet" href="assets-viewer.css">
<script type="importmap">
{"imports":{"three":"https://unpkg.com/three@0.160.0/build/three.module.js","three/addons/":"https://unpkg.com/three@0.160.0/examples/jsm/"}}
</script>
</head>
<body>
<header><h1>World of Doudindon — Character Viewer</h1></header>
<main>
  <section class="viewer" id="viewer">
    <canvas id="stage"></canvas>
    <div id="debugPanel" class="debug-panel" hidden></div>
    <div class="empty" id="emptyState">
      <strong>Sélectionne un modèle 3D</strong>
      Les fichiers .GLB, .GLTF et .FBX du dossier assets apparaîtront dans la liste.
    </div>
  </section>
  <section class="toolbar">
    <div class="selector">
      <label for="modelSelect">Asset</label>
      <select id="modelSelect">
        <option value="">— Choisir un modèle —</option>
        <?php foreach ($models as $model): ?>
          <option value="<?= htmlspecialchars($model['url'], ENT_QUOTES, 'UTF-8') ?>" data-type="<?= htmlspecialchars($model['type'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($model['path'], ENT_QUOTES, 'UTF-8') ?> (<?= strtoupper($model['type']) ?>)</option>
        <?php endforeach; ?>
      </select>
      <button id="reloadList" type="button" title="Recharger la page et rescanner assets">↻ Scanner</button>
    </div>
    <span class="separator"></span>
    <button data-action="idle" disabled>Idle</button>
    <button data-action="walk" disabled>Walk</button>
    <button data-action="run" disabled>Run</button>
    <button data-action="jump" disabled>Jump</button>
    <button id="randomButton" class="random" disabled>Random</button>
    <button id="pauseButton" disabled>Pause</button>
    <button id="debugButton" type="button">Debug : OFF</button>
    <span class="separator"></span>
    <button class="zoom" id="zoomOut" disabled>Zoom −</button>
    <button class="zoom" id="zoomIn" disabled>Zoom +</button>
    <button class="reset" id="zoomReset" disabled>Zoom initial</button>
    <div class="status" id="status"><?= count($models) ?> modèle(s) trouvé(s) dans /assets</div>
  </section>
</main>
<script type="module" src="assets-viewer.js"></script>
</body>
</html>
