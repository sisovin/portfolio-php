document.addEventListener("DOMContentLoaded", function () {
  // Mobile menu toggle
  const mobileMenuButton = document.getElementById("mobile-menu-button");
  const mobileMenu = document.getElementById("mobile-menu");

  mobileMenuButton.addEventListener("click", function () {
    mobileMenu.classList.toggle("hidden");
  });

  // Back to top button
  const backToTopButton = document.getElementById("backToTop");

  window.addEventListener("scroll", function () {
    if (window.pageYOffset > 300) {
      backToTopButton.classList.remove("opacity-0", "invisible");
      backToTopButton.classList.add("opacity-100", "visible");
    } else {
      backToTopButton.classList.remove("opacity-100", "visible");
      backToTopButton.classList.add("opacity-0", "invisible");
    }
  });

  backToTopButton.addEventListener("click", function () {
    window.scrollTo({
      top: 0,
      behavior: "smooth",
    });
  });

  // Glitch effect on hover for cyberpunk elements
  const glitchElements = document.querySelectorAll(".glitch-effect");

  glitchElements.forEach((element) => {
    element.addEventListener("mouseenter", function () {
      document.getElementById("glitch-overlay").classList.add("glitch-active");
    });

    element.addEventListener("mouseleave", function () {
      document
        .getElementById("glitch-overlay")
        .classList.remove("glitch-active");
    });
  });

  // Contact form submission
  const contactForm = document.getElementById("contactForm");

  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      e.preventDefault();

      // Form data
      const formData = new FormData(contactForm);

      // AJAX request
      fetch("send_email.php", {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            // Success message
            const successMessage = document.createElement("div");
            successMessage.className =
              "fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50";
            successMessage.textContent = "Message sent successfully!";
            document.body.appendChild(successMessage);

            // Remove message after 3 seconds
            setTimeout(() => {
              successMessage.remove();
              contactForm.reset();
            }, 3000);
          } else {
            // Error message
            const errorMessage = document.createElement("div");
            errorMessage.className =
              "fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50";
            errorMessage.textContent = "Error: " + data.message;
            document.body.appendChild(errorMessage);

            // Remove message after 5 seconds
            setTimeout(() => {
              errorMessage.remove();
            }, 5000);
          }
        })
        .catch((error) => {
          console.error("Error:", error);
        });
    });
  }

  // Project card hover effects
  const projectCards = document.querySelectorAll(".project-card");

  projectCards.forEach((card) => {
    card.addEventListener("mouseenter", function () {
      const glow = document.createElement("div");
      glow.className =
        "absolute inset-0 rounded-lg bg-cyberpunk-pink/10 blur-md opacity-0 transition-opacity duration-300";
      card.appendChild(glow);

      setTimeout(() => {
        glow.classList.add("opacity-100");
      }, 10);
    });

    card.addEventListener("mouseleave", function () {
      const glow = card.querySelector(".absolute.inset-0");
      if (glow) {
        glow.classList.remove("opacity-100");
        setTimeout(() => {
          glow.remove();
        }, 300);
      }
    });
  });

  // Binary animation for about section
  const binaryContainer = document.querySelector(".binary-animation");

  if (binaryContainer) {
    const binaryDigits = binaryContainer.querySelectorAll(".binary-digit");

    setInterval(() => {
      binaryDigits.forEach((digit) => {
        if (Math.random() > 0.9) {
          digit.textContent = digit.textContent === "0" ? "1" : "0";
          digit.style.opacity = Math.random() * 0.5 + 0.5;
        }
      });
    }, 100);
  }

  // Tape player animation
  const tapePlayButton = document.querySelector(".tape-play-button");
  const tapeReels = document.querySelectorAll(".tape-reel");

  if (tapePlayButton) {
    let isPlaying = false;

    tapePlayButton.addEventListener("click", function () {
      isPlaying = !isPlaying;

      if (isPlaying) {
        tapePlayButton.innerHTML = '<i class="fas fa-pause"></i>';
        tapeReels.forEach((reel) => {
          reel.style.animationPlayState = "running";
        });
      } else {
        tapePlayButton.innerHTML = '<i class="fas fa-play"></i>';
        tapeReels.forEach((reel) => {
          reel.style.animationPlayState = "paused";
        });
      }
    });
  }
});
