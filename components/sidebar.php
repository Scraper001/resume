<div class="fixed lg:flex hidden w-[20%] left-0 mr-1 items-center p-2 flex-col  min-h-screen border-r-2 border-orange"
    id="sidebar">
    <h1 class="font-mech md:text-2xl text-auto text-orange sideContent"> <span class="text-black -mx-2">ZERO</span> HAN
    </h1>
    <span class="text-sm font-main text-orange font-bold  -mt-2 font-sifonn">
        Web Lab
    </span>
    <div class="w-full flex-col flex items-center mt-4 sideContent font-anta">
        <a href="index.php"
            class="menu-link w-full py-2 border-orange border-2 items-center flex justify-center  text-orange hover:bg-orange hover:text-white cubic hover:-translate-y-1">Home</a>
        <a href="about_me.php"
            class="menu-link w-full py-2 border-orange border-2 items-center flex justify-center  text-orange hover:bg-orange hover:text-white cubic hover:-translate-y-1">About
            Me</a>
        <a href="skills.php"
            class="menu-link w-full py-2 border-orange border-2 items-center flex justify-center  text-orange hover:bg-orange hover:text-white cubic hover:-translate-y-1">
            Skills</a>
        <a href="contact_me.php"
            class="menu-link w-full py-2 border-orange border-2 items-center flex justify-center  text-orange hover:bg-orange hover:text-white cubic hover:-translate-y-1">
            Contact Me</a>

    </div>
</div>

<button id="toggleBtn"
    class="fixed top-4 left-4 z-[60] lg:hidden w-12 h-12 bg-orange border-2 border-white rounded-full flex items-center justify-center text-white hover:scale-110 transition-all duration-300 shadow-lg">
    <i id="toggleIcon" class="fa-solid fa-bars text-lg"></i>
</button>

<div id="sidebar2"
    class="w-20 border-2 cubic border-orange fixed z-50 left-4 top-2 flex bg-orange p-1 h-auto top-17 hidden ">
    <div class="border-2 py-4 h-full w-full px-2 border-white flex flex-col gap-3 items-center">
        <div class="w-full flex flex-col items-center gap-3">
            <a href="index.php"
                class="icon-link menu-link w-12 h-12 border-white border-2 items-center flex justify-center text-white bg-orange hover:bg-white hover:text-orange cubic hover:-translate-y-1 hover:scale-110"
                data-tooltip="Home">
                <i class="fas fa-home text-xl"></i>
            </a>

            <a href="about_me.php"
                class="icon-link menu-link w-12 h-12 border-white border-2 items-center flex justify-center text-white bg-orange hover:bg-white hover:text-orange cubic hover:-translate-y-1 hover:scale-110"
                data-tooltip="About Me">
                <i class="fas fa-user text-xl"></i>
            </a>


            <a href="skills.php"
                class="icon-link menu-link w-12 h-12 border-white border-2 items-center flex justify-center text-white bg-orange hover:bg-white hover:text-orange cubic hover:-translate-y-1 hover:scale-110"
                data-tooltip="Skills">
                <i class="fa-solid fa-fire text-xl"></i>
            </a>

            <a href="contact_me.php"
                class="icon-link menu-link w-12 h-12 border-white border-2 items-center flex justify-center text-white bg-orange hover:bg-white hover:text-orange cubic hover:-translate-y-1 hover:scale-110"
                data-tooltip="Skills">
                <i class="fa-solid fa-id-card-clip text-xl"></i>
            </a>


        </div>
    </div>
</div>


<script>
    const toggleBtn = document.getElementById('toggleBtn');
    const sidebar = document.getElementById('sidebar2');
    const toggleIcon = document.getElementById('toggleIcon');

    let isOpen = false;

    toggleBtn?.addEventListener("click", () => {
        if (!isOpen) {
            sidebar?.classList.remove("hidden");
            toggleIcon?.classList.remove("fa-bars");
            toggleIcon?.classList.add("fa-times");
            isOpen = true;
        } else {
            sidebar?.classList.add("hidden");
            toggleIcon?.classList.add("fa-bars");
            toggleIcon?.classList.remove("fa-times");
            isOpen = false;
        }
    });

    function checkScreenSize() {
        const isLargeScreen = window.matchMedia('(min-width: 1024px)').matches;

        if (isLargeScreen) {
            // Hide sidebar and toggle button
            sidebar?.classList.add("hidden");
            toggleBtn?.classList.add("hidden");
            toggleIcon?.classList.remove("fa-times");
            toggleIcon?.classList.add("fa-bars");
            isOpen = false;
        } else {
            // Show toggle button on smaller screens
            toggleBtn?.classList.remove("hidden");
        }
    }

    // Initial check
    checkScreenSize();

    // Event listeners
    window.addEventListener('resize', checkScreenSize);
    window.addEventListener('orientationchange', () => {
        setTimeout(checkScreenSize, 100);
    });
</script>