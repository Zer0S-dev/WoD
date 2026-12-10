document.getElementById('done-button').addEventListener('click', function() {
    var redInput = document.getElementById('red-input').value;
    var greenInput = document.getElementById('green-input').value;
    var blueInput = document.getElementById('blue-input').value;

    // Fetch the RGB values from the database via AJAX
    fetch('controllers/validate_colors.php')
        .then(response => response.json())
        .then(data => {
            var correctRed = data.red;
            var correctGreen = data.green;
            var correctBlue = data.blue;

            // Validate the inputs
            if (redInput == correctRed && greenInput == correctGreen && blueInput == correctBlue) {
                // Correct values, remove opacity
                document.body.style.opacity = '1';
                document.body.style.filter = 'grayscale(0)';
                document.getElementById('message').innerText = 'Colors calibrated successfully!';

                // Trigger the update of life value for all users
                fetch('controllers/validate_colors.php?update=true')
                    .then(response => response.json())
                    .then(updateData => {
                        if (updateData.success) {
                            console.log(updateData.success);
                        } else {
                            console.log(updateData.error);
                        }
                    });

            } else {
                // Incorrect values, start countdown
                document.getElementById('message').innerText = 'Incorrect values, redirecting in:';
                var countdown = 5;
                document.getElementById('countdown').innerText = countdown + ' seconds';

                var interval = setInterval(function() {
                    countdown--;
                    document.getElementById('countdown').innerText = countdown + ' seconds';
                    if (countdown <= 0) {
                        clearInterval(interval);
                        window.location.href = 'controllers/bsod.html'; // Redirect to bsod.php
                    }
                }, 1000);
            }
        });
});
