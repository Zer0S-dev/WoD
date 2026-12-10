<?php
// Zer0S standalone page. PHP entry point; presentation preserved from the original prototype.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZerOS is checking server installation...</title>
    <script>
        function checkPHP() {
            var xhr = new XMLHttpRequest();

            xhr.open("GET", "controllers/check_php.php", true);

            
            var timeout = setTimeout(function() {
                
                window.location.href = 'index.php';
            }, 5000);  // 5000ms = 5 seconds

            
            xhr.onload = function () {
                clearTimeout(timeout);  
                if (xhr.status === 200) {
                    window.location.href = 'index.php';
                } else {
                    document.getElementById("status").innerHTML = "Checking if PHP is running...";
                }
            };

            
            xhr.onerror = function() {
             
                window.location.href = 'controllers/bsod.php';
            };

            
            xhr.send();
        }
    </script>
</head>
<body onload="checkPHP()">
    <p id="status">ZerOS is checking server installation...</p>
</body>
</html>
