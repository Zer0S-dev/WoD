<?php
declare(strict_types=1);

session_start();

// A failed filename resets only the current EP04 recovery attempt.
$_SESSION['wod_ep04_files'] = [
    'image_01' => ['renamed' => false, 'opened' => false],
    'image_02' => ['renamed' => false, 'opened' => false],
];
$_SESSION['wod_ep04_files']['image_03'] = ['renamed' => false, 'opened' => false];
$_SESSION['wod_ep04_complete'] = false;
$_SESSION['wod_auto_reconnect'] = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Error — ZerOS</title>
    <style>
        * { box-sizing: border-box; }
        body {
            background: #0000aa;
            color: #fff;
            font-family: 'Lucida Console', Monaco, monospace;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
        }
        .container { max-width: 800px; line-height: 1.6; }
        .header {
            display: table;
            margin: 0 auto 28px;
            padding: 2px 8px;
            background: #aaa;
            color: #000;
        }
        p { margin: 22px 0; }
        .blinking {
            text-align: center;
            animation: blink 1s steps(2, start) infinite;
        }
        @keyframes blink { 50% { opacity: 0; } }
    </style>
    <script>
        document.addEventListener('keydown', function () {
            window.location.href = '../../01_intro/index.php';
        });
        document.addEventListener('click', function () {
            window.location.href = '../../01_intro/index.php';
        });
    </script>
</head>
<body>
    <main class="container">
        <div class="header">ZerOS</div>
        <p>A fatal system error has occurred.</p>
        <p>The filename entered is invalid. The recovery process has been interrupted.</p>
        <p>All unsaved recovery data for this session has been lost.</p>
        <p>Restart the computer to continue.</p>
        <p class="blinking">Press any key to reboot _</p>
    </main>
</body>
</html>
