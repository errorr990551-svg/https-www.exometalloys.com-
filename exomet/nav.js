let html = document.querySelector("html");
let vw = document.body.clientWidth/100;
let vh = document.body.clientHeight/100;

(function(doc, win) {
  let screenWidth = 0, size = 'M', root = doc.documentElement;
  if (window.screen && screen.width) {
      screenWidth = screen.width;
      if (screenWidth > 1920) {
          size = 'L';
      } else if (screenWidth <= 1024) {
          size = 'Sm';
      }
  }
  root.className = size;
  win.SIZE = size;
})(document, window);

// Hide the "Send Inquiry" hint once the visitor points at a contact button
let sendData = document.querySelector("#send-data");
if (sendData) {
  document.querySelectorAll(".click-event").forEach((button) => {
    button.addEventListener("mouseenter", () => {
      sendData.style.opacity = 0;
      sendData.style.pointerEvents = "none";
    });
  });
}
