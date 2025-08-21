document.querySelectorAll(".animation-fill-out").forEach((el, i) => {
  el.style.setProperty("--delay", `${i * 0.3}s`);
  el.style.animationDelay = "0s"; // no animation on container itself
  el.style.setProperty("--before-animation-delay", `${i * 0.3}s`);
  // target ::before animation delay with inline style
  // but inline styles can't affect ::before so:
  // We use CSS variable trick below
});

window.addEventListener("load", function () {
  console.log("Page loaded, starting animation...");

  // Wait a bit then start animation
  setTimeout(function () {
    const slideElement = document.getElementById("slide");
    console.log("Adding slide-in class...");
    slideElement.classList.add("slide-in");
  }, 500);
});
