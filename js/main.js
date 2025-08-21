document.addEventListener("DOMContentLoaded", function () {
  const loader = document.getElementById("loader");

  setTimeout(function () {
    if (loader) {
      loader.style.display = "none";
    }
  }, 500);
});

window.onload = function () {
  const hoverSound = document.getElementById("hoverSound");
  const pickSound = document.getElementById("clickSound");
  const interactiveElements = document.querySelectorAll(
    ".menu-link, button, a"
  );
  
  // Set lower volume for sounds (0.3 = 30% volume)
  if (hoverSound) hoverSound.volume = 0.2;
  if (pickSound) pickSound.volume = 0.2;

  interactiveElements.forEach((element) => {
    element.addEventListener("click", (event) => {
      if (pickSound) {
        pickSound.currentTime = 0;
        pickSound
          .play()
          .catch((err) => console.log("Autoplay prevented:", err));
      }
    });
  });

  if (!hoverSound) {
    console.error("Audio element not found!");
    return;
  }

  hoverSound.load();

  hoverSound.addEventListener("canplaythrough", function () {
    console.log("Sound is loaded!");
  });

  hoverSound.addEventListener("error", function () {
    console.error("Error loading audio file. Check the file path.");
  });

  function enableSound() {
    hoverSound.play().catch((err) => console.log("Autoplay prevented:", err));
    document.removeEventListener("click", enableSound);
  }
  document.addEventListener("click", enableSound);

  function playSound() {
    hoverSound.currentTime = 0;
    hoverSound.play().catch((err) => console.log("Play error:", err));
  }

  interactiveElements.forEach((element) => {
    element.addEventListener("mouseenter", playSound);
  });
  
  // Add volume control function
  window.adjustSoundVolume = function(volumeLevel) {
    if (hoverSound) hoverSound.volume = volumeLevel;
    if (pickSound) pickSound.volume = volumeLevel;
    console.log(`Sound volume set to: ${volumeLevel * 100}%`);
  };
};





// Basic Hide/Show with proper hover events
 $(document).ready(function () {
    // Show hidden text on hover
    $(".button-a").hover(
      function () {
        $(this).find(".hidden-text").removeClass("hidden");
      },
      function () {
        $(this).find(".hidden-text").addClass("hidden");
      }
    );

    // Optional: Toggle on click
    $(".button-a").on("click", function (e) {
      e.preventDefault(); // Prevent default anchor behavior
      $(this).find(".hidden-text").toggleClass("hidden");
    });
  });





   // Optional: Add intersection observer for elements that come into view
  document.addEventListener('DOMContentLoaded', function () {
    // Add a subtle entrance animation to the whole page
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.5s ease-in';

    setTimeout(() => {
      document.body.style.opacity = '1';
    }, 100);

    // Optional: Reset typewriter animation if needed
    const typewriterElements = document.querySelectorAll('.typewriter');
    typewriterElements.forEach(element => {
      element.addEventListener('animationend', function (e) {
        if (e.animationName === 'typewriter') {
          // Keep the cursor blinking
          element.style.borderRight = '2px solid #ff6b35';
        }
      });
    });
  });



  // Get cursor elements
const cursor = document.querySelector('.cursor');
const cursorRing = document.querySelector('.cursor-ring');

// Track mouse movement
document.addEventListener('mousemove', (e) => {
    const x = e.clientX;
    const y = e.clientY;
    
    // Update cursor position
    cursor.style.left = x + 'px';
    cursor.style.top = y + 'px';
    
    // Update ring position with slight delay for smooth effect
    setTimeout(() => {
        cursorRing.style.left = x + 'px';
        cursorRing.style.top = y + 'px';
    }, 10);
});

// Add hover effects for interactive elements
const interactiveElements = document.querySelectorAll('a, button, [onclick], input, textarea, select');

interactiveElements.forEach(element => {
    element.addEventListener('mouseenter', () => {
        cursor.classList.add('hover');
        cursorRing.classList.add('hover');
    });
    
    element.addEventListener('mouseleave', () => {
        cursor.classList.remove('hover');
        cursorRing.classList.remove('hover');
    });
});

// Hide cursor when leaving the window
document.addEventListener('mouseleave', () => {
    cursor.style.opacity = '0';
    cursorRing.style.opacity = '0';
});

// Show cursor when entering the window
document.addEventListener('mouseenter', () => {
    cursor.style.opacity = '1';
    cursorRing.style.opacity = '1';
});

