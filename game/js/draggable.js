function makeDraggable(windowId) {
  const dragElement = document.getElementById(windowId);

  // Some pages do not contain every game window.
  if (!dragElement) {
    return;
  }

  const titleBar = dragElement.querySelector('.title-bar');

  // A window without a title bar cannot be dragged.
  if (!titleBar) {
    return;
  }

  let isPointerDown = false;
  let offsetX = 0;
  let offsetY = 0;

  dragElement.style.position = 'absolute';

  titleBar.addEventListener('pointerdown', function (event) {
    // Only respond to the primary mouse button; touch and pen are supported.
    if (event.pointerType === 'mouse' && event.button !== 0) {
      return;
    }

    isPointerDown = true;
    offsetX = event.clientX - dragElement.offsetLeft;
    offsetY = event.clientY - dragElement.offsetTop;

    titleBar.setPointerCapture?.(event.pointerId);
    event.preventDefault();
  });

  titleBar.addEventListener('pointermove', function (event) {
    if (!isPointerDown) {
      return;
    }

    let newX = event.clientX - offsetX;
    let newY = event.clientY - offsetY;

    const maxX = Math.max(0, window.innerWidth - dragElement.offsetWidth);
    const maxY = Math.max(0, window.innerHeight - dragElement.offsetHeight);

    newX = Math.min(Math.max(newX, 0), maxX);
    newY = Math.min(Math.max(newY, 0), maxY);

    dragElement.style.left = `${newX}px`;
    dragElement.style.top = `${newY}px`;
  });

  function stopDrag() {
    isPointerDown = false;
  }

  titleBar.addEventListener('pointerup', stopDrag);
  titleBar.addEventListener('pointercancel', stopDrag);
  titleBar.addEventListener('lostpointercapture', stopDrag);

  // Center the window once the page has loaded, without replacing window.onload.
  function centerWindow() {
    const windowWidth = dragElement.offsetWidth;
    const windowHeight = dragElement.offsetHeight;

    // Hidden windows have no measurable dimensions; leave their position alone.
    if (windowWidth === 0 || windowHeight === 0) {
      return;
    }

    const left = Math.max(0, (window.innerWidth - windowWidth) / 2);
    const top = Math.max(0, (window.innerHeight - windowHeight) / 2);

    dragElement.style.left = `${left}px`;
    dragElement.style.top = `${top}px`;
  }

  if (document.readyState === 'complete') {
    centerWindow();
  } else {
    window.addEventListener('load', centerWindow, { once: true });
  }
}

// Initialize only the windows present on the current page.
function initializeDraggableWindows() {
  makeDraggable('notepad-window');
  makeDraggable('main-window');
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initializeDraggableWindows, { once: true });
} else {
  initializeDraggableWindows();
}
