
</div>
<script>
    document.getElementById('icon_my-computer').addEventListener('click', function() {
        document.getElementById('main-window').style.display = 'block';
        document.getElementById('my-computer-title').style.display = 'block';
        document.getElementById('settings-title').style.display = 'none';
        document.getElementById('my-documents-title').style.display = 'none';

    });
    document.getElementById('icon_notepad').addEventListener('click', function() {
        document.getElementById('notepad-window').style.display = 'flex';
    });
    document.getElementById('main-close-button').addEventListener('click', function() {
        document.getElementById('main-window').style.display = 'none';
        document.querySelector('.grid').style.display = 'block';
        document.getElementById('settings').style.display = 'none';
        document.getElementById('my-documents').style.display = 'none';  
    });
    document.getElementById('close-button').addEventListener('click', function() {
        document.getElementById('notepad-window').style.display = 'none';
    });
    document.getElementById('ok-button').addEventListener('click', function() {
        document.getElementById('alert-box').style.display = 'none';
    });
    function closeMessageBox() {
        document.getElementById('alert-box').style.display = 'none';
    }
    //CHECKPOINT LIFE IF >1 HIDE COLOR RESTORE
    document.getElementById('settings_icon').addEventListener('click', function(event) {
        event.preventDefault();
        document.querySelector('.grid').style.display = 'none';  
        var userLife = <?php echo json_encode($userLife); ?>;
        if (userLife > 1) {
         document.getElementById('settings').style.display = 'none'; 
     } else {
         document.getElementById('settings').style.display = 'block'; 

     }

     document.getElementById('my-documents').style.display = 'none';  
     document.getElementById('my-computer-title').style.display = 'none';
     document.getElementById('settings-title').style.display = 'block';
     document.getElementById('my-documents-title').style.display = 'none';
 });
    document.getElementById('my-documents_icon').addEventListener('click', function(event) {
        event.preventDefault();
        document.querySelector('.grid').style.display = 'none';  
        document.getElementById('settings').style.display = 'none'; 
        document.getElementById('my-documents').style.display = 'block';  
        document.getElementById('my-computer-title').style.display = 'none';
        document.getElementById('settings-title').style.display = 'none';
        document.getElementById('my-documents-title').style.display = 'block';
    });
</script>
<script src="js/restore_colors.js"></script>
<script src="../../js/draggable.js"></script>
<script src="../../js/popup.js"></script>
</body> 
</html>
