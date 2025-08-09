// GSAP CDN import for use in your project
// Add this script tag to your HTML before your main.js
// <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

// Sample GSAP animation: fade in and slide up elements with class 'animate-me'
document.addEventListener("DOMContentLoaded", function () {
  gsap.from(".animate-me", {
    duration: 1,
    opacity: 0,
    y: 50,
    stagger: 0.2,
  });
});
