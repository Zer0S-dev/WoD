function makeDraggable(windowId) {
  const dragElement = document.getElementById(windowId);
  const titleBar = dragElement.querySelector('.title-bar');
  let isMouseDown = false;
  let offsetX = 0, offsetY = 0;

  // Ensure the window has a starting position
  dragElement.style.position = 'absolute';

  titleBar.addEventListener('mousedown', function(e) {
    isMouseDown = true;
    offsetX = e.clientX - dragElement.offsetLeft;
    offsetY = e.clientY - dragElement.offsetTop;
    
    document.addEventListener('mousemove', drag);
    document.addEventListener('mouseup', stopDrag);
  });

  function drag(e) {
    if (isMouseDown) {
      // Ensure the window is within bounds of the viewport
      let newX = e.clientX - offsetX;
      let newY = e.clientY - offsetY;

      // Boundary checks to prevent the window from going off-screen
      const viewportWidth = window.innerWidth;
      const viewportHeight = window.innerHeight;
      const windowWidth = dragElement.offsetWidth;
      const windowHeight = dragElement.offsetHeight;

      newX = Math.min(Math.max(newX, 0), viewportWidth - windowWidth);
      newY = Math.min(Math.max(newY, 0), viewportHeight - windowHeight);

      dragElement.style.left = `${newX}px`;
      dragElement.style.top = `${newY}px`;
    }
  }

  function stopDrag() {
    isMouseDown = false;
    document.removeEventListener('mousemove', drag);
    document.removeEventListener('mouseup', stopDrag);
  }

  // Center the window on initial load
  window.onload = function() {
    const windowWidth = dragElement.offsetWidth;
    const windowHeight = dragElement.offsetHeight;

    const viewportWidth = window.innerWidth;
    const viewportHeight = window.innerHeight;

    const left = (viewportWidth - windowWidth) / 2;
    const top = (viewportHeight - windowHeight) / 2;

    dragElement.style.left = `${left}px`;
    dragElement.style.top = `${top}px`;
  };
}

// Call the makeDraggable function for your windows
makeDraggable("notepad-window");
makeDraggable("main-window");
