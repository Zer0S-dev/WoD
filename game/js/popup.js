//POPUP
//window.onload = function() {
   // var messageBox = document.getElementById('message-box');
   // var message = messageBox.querySelector('.message');

   // if (message) {
   //     messageBox.style.display = 'block'; // Show message box if there is a message
 //   }
//};
//ERROR BOX OPEN/CLOSE


document.getElementById('close-button').addEventListener('click', function() {
    document.getElementById('alert-box').style.display = 'none';
});

document.getElementById('close-button').addEventListener('click', function() {
    document.getElementById('notepad-window').style.display = 'none';
});


document.getElementById('ok-button').addEventListener('click', function() {
    document.getElementById('alert-box').style.display = 'none';
});

//CLOSE POPUP
function closeMessageBox() {
    var messageBox = document.getElementById('message-box');
    var message = messageBox.querySelector('.message');

    if (message) {
        // Check if the message type is success
        if (message.classList.contains('success')) {
            // Redirect to index.php if success
            window.location.href = 'index.php';
        } else {
            // Close the message box if not a success message
            messageBox.style.display = 'none';
        }
    }
}