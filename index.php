<?php include "components/header.php" ?>
<?php
// include "components/loader.php"
?>

<div class="cursor"></div>
<div class="cursor-ring"></div>
<main
  class="w-full min-h-screen max-h-screen flex-col bg-main-color overflow-y-auto flex flex-col justify-center items-center font-main">
  <div class="min-h-screen flex flex-col justify-center items-center" id="slide">
    <h1>Hello my name is</h1>
    <h1 class="text-4xl font-bold" style="font-family: 'Sifonn', sans-serif; font-size: 2.5rem;">ROHAN P. TAAR</h1>
    <a href="Home.php" class="mt-4">Click me :></a>
  </div>
</main>

<style>
  /* Start with content invisible and below */
  #slide {
    opacity: 0;
    transform: translateY(100px);
    transition: opacity 1.5s ease-out, transform 1.5s ease-out;
  }

  /* When slide-in class is added - content appears */
  #slide.slide-in {
    opacity: 1;
    transform: translateY(0);
  }

  /* Individual element animations */
  #slide h1,
  #slide a {
    opacity: 0;
    transform: translateY(50px);
    transition: opacity 1s ease-out, transform 1s ease-out;
  }

  #slide.slide-in h1:first-child {
    opacity: 1;
    transform: translateY(0);
    transition-delay: 0.5s;
  }

  #slide.slide-in h1:nth-child(2) {
    opacity: 1;
    transform: translateY(0);
    transition-delay: 1s;
    color: #000 !important;
    /* Force black color */
    font-weight: bold !important;
  }

  #slide.slide-in a {
    opacity: 1;
    transform: translateY(0);
    transition-delay: 1.5s;
  }

  /* Debug: Make sure the name is visible */
  #slide h1:nth-child(2) {
    color: #000 !important;
    font-size: 2.5rem !important;
    font-weight: bold !important;
    display: block !important;
  }
</style>

<script>
  window.addEventListener('load', function () {
    console.log('Page loaded, starting animation...');

    // Slide in after 500ms
    setTimeout(function () {
      console.log('Sliding in...');
      document.getElementById('slide').classList.add('slide-in');
    }, 500);
  });
</script>

<?php include "components/footer.php" ?>