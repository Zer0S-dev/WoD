
</div>
<script>
    document.getElementById('icon_my-computer').addEventListener('click', function() {
        document.getElementById('main-window').style.display = 'block';
    });

    document.getElementById('icon_notepad').addEventListener('click', function() {
        document.getElementById('notepad-window').style.display = 'flex';
    });

    document.getElementById('main-close-button').addEventListener('click', function() {
        document.getElementById('main-window').style.display = 'none';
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

</script>
<script src="../../js/draggable.js"></script>
<script src="../../js/popup.js"></script>
</body> 
</html>
