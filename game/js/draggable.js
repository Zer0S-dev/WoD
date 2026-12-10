function makeDraggable(windowId) {
  const dragElement = document.getElementById(windowId);

  if (!dragElement) return;

  const titleBar = dragElement.querySelector('.title-bar');
  if (!titleBar) return;

  let isPointerDown = false;
  let offsetX = 0;
  let offsetY = 0;

  dragElement.style.position = 'absolute';

  titleBar.addEventListener('pointerdown', function (event) {
    // Window controls must receive their own click; never start dragging from them.
    if (event.target.closest('.title-bar-controls, .control-button, button, a, input, select, textarea')) {
      return;
    }

    if (event.pointerType === 'mouse' && event.button !== 0) return;

    isPointerDown = true;
    offsetX = event.clientX - dragElement.offsetLeft;
    offsetY = event.clientY - dragElement.offsetTop;

    if (titleBar.setPointerCapture) {
      titleBar.setPointerCapture(event.pointerId);
    }
    event.preventDefault();
  });

  titleBar.addEventListener('pointermove', function (event) {
    if (!isPointerDown) return;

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

  function centerWindow() {
    const windowWidth = dragElement.offsetWidth;
    const windowHeight = dragElement.offsetHeight;

    if (windowWidth === 0 || windowHeight === 0) return;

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

function initializeDraggableWindows() {
  makeDraggable('notepad-window');
  makeDraggable('main-window');
  makeDraggable('image-viewer');
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initializeDraggableWindows, { once: true });
} else {
  initializeDraggableWindows();
}
