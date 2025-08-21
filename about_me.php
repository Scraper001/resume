<?php include "components/header.php" ?>
<?php include "components/loader.php" ?>


<div class="cursor "></div>
<div class="cursor-ring"></div>
<main
    class="w-full min-h-screen  overflow-y-auto bg-main-color flex lg:flex-row flex-col justify-center items-center font-main ">

    <?php include "components/sidebar.php" ?>
    <div
        class=" top  border-orange lg:w-[80%] w-full min-h-screen  lg:ml-1 ml-0 flex flex-col p-5  absolute right-0 top-10">


        <div class="mt-2  px-5 py-5 flex-col flex font-anta">
            <span class="text-xl text-orange">Hello this is </span>
            <h1 class="text-5xl text-orange font-anta">About Me</h1>

        </div>


        <div class="grid-cols-1 w-full mt-4 grid gap-2">
            <div class="w-full  border-2 border-orange  px-5 py-10 font-mech flex items-center justify-center flex-col">
                <h1 class="text-3xl  text-orange font-anta">Educator and Developer with a Passion for Innovation in
                    Computer
                    Science</h1>
                <span class="font-anta text-justify">I am from the Philippines and a proud graduate of Holy Cross
                    College in Santa Rosa. During my undergraduate studies, I was honored to receive the Programmer of
                    the Year 2024 award for leading the development of our thesis project, the Smart Soil Analysis and
                    Monitoring (SSAM) System, which was developed to support the Municipal Agriculture Office of Santa
                    Rosa. The project was also recognized as the institution’s Best Thesis of the year.

                    Following graduation, I had the opportunity to serve as a Computer Science faculty member at my alma
                    mater in 2024. As a student, I was a former active member of the Coders Society, and during my time
                    as faculty, I was also appointed as the organization’s adviser.

                    My experience in both academic and development settings has shaped my passion for technology,
                    education, and continuous learning. I am now focused on applying these skills to real-world projects
                    and contributing to the growth of innovative digital solutions.</span>

            </div>
        </div>

        <div class="lg:grid-cols-2 grid-cols-1 w-full mt-4 grid gap-2">
            <div class="w-full border-2 border-orange items-center justify-center py-2 px-5">
                <h1 class="text-2xl font-anta text-orange font-semibold">Quick Facts About me</h1>
                <div class="w-full text-start text-orange space-y-1">
                    <div class="w-full"><i class="fas fa-map-marker-alt mr-4"></i>Santa Rosa, Nueva Ecija, Philippines
                    </div>
                    <div class="w-full"><i class="fas fa-user-graduate mr-4"></i>Bachelor of Science in Computer Science
                    </div>
                    <div class="w-full"><i class="fas fa-birthday-cake mr-4"></i>22 years old</div>
                    <div class="w-full"><i class="fas fa-code mr-3"></i>Web Development, Academic Instruction, System
                        Design</div>
                    <div class="w-full"><i class="fas fa-paint-brush mr-4"></i>Graphic Designer, Artist</div>
                </div>


            </div>
            <div class="w-full border-2 border-orange items-center justify-center py-2 px-5">
                <h1 class="text-2xl font-anta text-orange font-semibold">Community & Interests</h1>
                <div class="w-full text-justify text-orange">
                    I value collaboration and mentorship, and I enjoy helping others grow in their tech journey. I
                    previously served as adviser of the Coders Society and continue to support tech communities in my
                    free time.<br><br>
                    In addition to development, I enjoy reading tech blogs, exploring UI/UX trends, and mentoring
                    aspiring programmers.
                </div>

            </div>
        </div>
        <div class="mt-10">
            <h1 class="text-5xl font-anta"> Gallery</h1>
        </div>


        <div class="lg:grid-cols-2 grid-cols-1 w-full mt-4 grid gap-2">

            <div class="w-full border-2 border-orange items-center justify-center py-2 px-5 ">
                <h1 class="text-2xl font-anta text-orange font-semibold">Professor Days</h1>
                <div class="relative w-full h-80 overflow-hidden rounded-lg mb-4">
                    <!-- Images Container -->
                    <div id="imageContainer" class="flex transition-transform duration-500 ease-in-out h-full">
                        <img src="images/pic5.jpg" alt="Professor moment 1"
                            class="w-full h-full object-cover flex-shrink-0">
                        <img src="images/pic4.jpg" alt="Professor moment 2"
                            class="w-full h-full object-cover flex-shrink-0">
                        <img src="images/pic3.jpg" alt="Professor moment 3"
                            class="w-full h-full object-cover flex-shrink-0">
                        <img src="images/pic2.jpg" alt="Professor moment 4"
                            class="w-full h-full object-cover flex-shrink-0">
                        <img src="images/pic1.jpg" alt="Professor moment 5"
                            class="w-full h-full object-cover flex-shrink-0">
                    </div>

                    <!-- Navigation Arrows -->
                    <button id="prevBtn"
                        class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-70 transition-all duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </button>

                    <button id="nextBtn"
                        class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-70 transition-all duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>

                    <!-- Dots Indicator -->
                    <div id="dotsContainer"
                        class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                        <button
                            class="dot w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-80 transition-all duration-200"
                            data-slide="0"></button>
                        <button
                            class="dot w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-80 transition-all duration-200"
                            data-slide="1"></button>
                        <button
                            class="dot w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-80 transition-all duration-200"
                            data-slide="2"></button>
                        <button
                            class="dot w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-80 transition-all duration-200"
                            data-slide="3"></button>
                        <button
                            class="dot w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-80 transition-all duration-200"
                            data-slide="4"></button>
                    </div>
                </div>

                <div class="text-center space-y-2">
                    <p class="text-gray-800 text-lg font-medium leading-relaxed">
                        Every day in the classroom fills my heart with joy and wonder.
                    </p>
                    <p class="text-orange-600 italic">
                        Teaching isn't just about sharing knowledge—it's about discovering it together,
                        learning from brilliant young minds, and watching dreams take flight. <i
                            class="fa-solid fa-heart"></i>
                    </p>
                    <p class="text-gray-700">
                        These moments remind me why I chose this beautiful journey of education.
                    </p>
                </div>

            </div>
            <div class="w-full border-2 border-orange items-center justify-center py-2 px-5 h-[500px] overflow-y-auto">
                <h1 class="text-2xl font-anta text-orange font-semibold">Best Thesis</h1>
                <div class="w-full h-full flex items-center justify-center">
                    <iframe
                        src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fholycross1946%2Fposts%2Fpfbid02MZNotqwhfYLJajPSREjyqjmCJBmjvnDaRDEMougGzvBgniFz5Q8u8awcM3pVtaULl&show_text=true"
                        width="100%" height="100%" style="border:none;overflow:hidden" scrolling="yes" frameborder="0"
                        allowfullscreen="true"
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"></iframe>

                </div>
                <div class="w-full">
                    <img src="images/pic6.jpg" alt="Professor moment 5" class="w-full h-full object-cover ">
                </div>

            </div>
        </div>







    </div>

</main>


<?php include "components/footer.php" ?>


<script>
    class ImageSlider {
        constructor() {
            this.currentSlide = 0;
            this.totalSlides = 5;
            this.imageContainer = document.getElementById('imageContainer');
            this.prevBtn = document.getElementById('prevBtn');
            this.nextBtn = document.getElementById('nextBtn');
            this.dots = document.querySelectorAll('.dot');
            this.autoSlideInterval = null;

            this.init();
        }

        init() {
            // Add event listeners
            this.prevBtn.addEventListener('click', () => this.prevSlide());
            this.nextBtn.addEventListener('click', () => this.nextSlide());

            // Add dot navigation
            this.dots.forEach((dot, index) => {
                dot.addEventListener('click', () => this.goToSlide(index));
            });

            // Update initial state
            this.updateSlider();

            // Start auto-slide
            this.startAutoSlide();

            // Pause auto-slide on hover
            this.imageContainer.parentElement.addEventListener('mouseenter', () => this.stopAutoSlide());
            this.imageContainer.parentElement.addEventListener('mouseleave', () => this.startAutoSlide());
        }

        nextSlide() {
            this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
            this.updateSlider();
        }

        prevSlide() {
            this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
            this.updateSlider();
        }

        goToSlide(slideIndex) {
            this.currentSlide = slideIndex;
            this.updateSlider();
        }

        updateSlider() {
            // Move the image container
            const translateX = -this.currentSlide * 100;
            this.imageContainer.style.transform = `translateX(${translateX}%)`;

            // Update dots
            this.dots.forEach((dot, index) => {
                if (index === this.currentSlide) {
                    dot.classList.remove('bg-opacity-50');
                    dot.classList.add('bg-opacity-100');
                } else {
                    dot.classList.remove('bg-opacity-100');
                    dot.classList.add('bg-opacity-50');
                }
            });
        }

        startAutoSlide() {
            this.autoSlideInterval = setInterval(() => {
                this.nextSlide();
            }, 4000); // Change slide every 4 seconds
        }

        stopAutoSlide() {
            if (this.autoSlideInterval) {
                clearInterval(this.autoSlideInterval);
                this.autoSlideInterval = null;
            }
        }
    }

    // Initialize slider when DOM is loaded
    document.addEventListener('DOMContentLoaded', () => {
        new ImageSlider();
    });

    // Touch/swipe support for mobile
    let startX = 0;
    let endX = 0;

    document.getElementById('imageContainer').parentElement.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
    });

    document.getElementById('imageContainer').parentElement.addEventListener('touchend', (e) => {
        endX = e.changedTouches[0].clientX;
        handleSwipe();
    });

    function handleSwipe() {
        const swipeThreshold = 50;
        const diffX = startX - endX;

        if (Math.abs(diffX) > swipeThreshold) {
            if (diffX > 0) {
                // Swipe left - next slide
                document.querySelector('#nextBtn').click();
            } else {
                // Swipe right - previous slide
                document.querySelector('#prevBtn').click();
            }
        }
    }
</script>