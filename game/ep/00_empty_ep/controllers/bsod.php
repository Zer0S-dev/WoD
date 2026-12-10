<?php
// Zer0S standalone page. PHP entry point; presentation preserved from the original prototype.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oops...</title>
    <!-- OMG CSS IN HEADER 😱-->
    <style>
        body {
            background-color: #0000aa;
            color: #ffffff;
            font-family: 'Lucida Console', Monaco, monospace;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            padding: 0;
            text-align: left;
        }
        .container {
            max-width: 800px;
            padding: 20px;
        }
        .header {
            background-color: #808080;
            color: #000000;
            padding: 2px 6px;
            margin-bottom: 1rem;
            margin-right: auto;
            margin-left: auto;
            width: 50px;
        }
        a {
    color: #fff;
    text-decoration: none;
}
        p {
            font-size: 1rem;
            line-height: 1.5;
            margin: 1.5rem 0;
        }
        .blinking {
            animation: blink 1s steps(2, start) infinite;
            margin-left: auto;
            margin-right: auto;
            width: 265px;
        }
        @keyframes blink {
            50% {
                opacity: 0;
            }
        }
    </style>
    <script>
       document.addEventListener('keydown', function() {
           window.location.href = '../../01_intro/index.php'; // Redirect to index.php on key press
       });
   </script>
</head>
<body class="bod">
   <div class="container">
    <div class="header"> ZerOS </div>
    <p>An error has occurred. To proceed:</p>
    <p>Press Enter to return to ZerOS, or</p>
    <p>Press CTRL+ALT+DEL to restart your computer. Please note that doing so<br/>
    will cause you to lose any unsaved data from all open applications.</p>
    <p>Error: NO SERVER : CANNOT EXECUTE PHP : ARE U LOST?</p>
    <p class="blinking">Press any key to continue _</p>
</div>

</body>
</html>
