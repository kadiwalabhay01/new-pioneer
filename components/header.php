<?php include 'components/meta.php'; ?>

<section class="main_width bg-dark">
    <div class="web_width py-3">

        <div class="hidden sm:flex text-white flex justify-end items-center gap-6 font18">
            <a href="tel:+917906080831" class=" flex items-center gap-2 header-hover transition">
                <img src="images/phone.svg" alt="phone" class="w-5 h-5 invert hue-rotate-180 saturate-[644%]">
                +91 7906080831
            </a>

            <a href="mailto:newpioneerindustries@gmail.com" class=" flex items-center gap-2 header-hover transition">
                <img src="images/mail.svg" alt="Email" class="w-5 h-5 mt-1 invert hue-rotate-180 saturate-[644%]">
                newpioneerindustries@gmail.com
            </a>

            <a href="https://www.facebook.com" target="_blank"
                style="color: #236decff; text-decoration: none; transition: color 0.3s ease; margin-left: 10px; display:none;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M24 12.073c0-6.627-5.373-12-12-12S0 5.446 0 12.073c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                </svg>
            </a>
        </div>

    </div>
</section>





<section class="main_width">
    <div>

        <nav class="relative flex items-center justify-between px-6 font18 py-2 z-50">
            
                <a href="./" class="w-[130px] h-auto flex justify-center items-center">
                    <img src="images/NewPioneerLogo1.png" alt="New Pioneer Logo" class="">
                </a>


            <ul class="hidden md:flex items-center gap-8 font18 pr-16">
                <li><a href="./" class="header-hover">Home</a></li>
                <li><a href="about.php" class="header-hover">About Us</a></li>
                <li><a href="products.php" class="header-hover">Products</a></li>
                <li><a href="clients.php" class="header-hover">Clients</a></li>
                <li><a href="contact-us.php" class="header-hover">Contact Us</a></li>
            </ul>

            <button id="mobileMenuBtn" class="md:hidden flex flex-col justify-center items-center w-10 h-10 space-y-1.5 z-50">
                <span class="block w-7 h-0.5 bg-gray-800 transition-all duration-300"></span>
                <span class="block w-7 h-0.5 bg-gray-800 transition-all duration-300"></span>
                <span class="block w-7 h-0.5 bg-gray-800 transition-all duration-300"></span>
            </button>
        </nav>

        <div id="mobileMenuOverlay" class="fixed inset-0 bg-black/50 z-40 hidden"></div>

        <div id="mobileMenu" class="fixed top-0 right-0 w-80 h-full bg-white shadow-2xl z-50 transform translate-x-full transition-transform duration-300 overflow-y-auto">
            <button id="closeMenuButton" class="absolute top-5 right-5 text-4xl hover:text-secondary transition">&times;</button>
            <ul class="mt-24 font18">
                <li><a href="./" class="block px-6 py-4 hover:bg-gray-100 header-hover">Home</a></li>
                <li><a href="about.php" class="block px-6 py-4 hover:bg-gray-100 header-hover">About Us</a></li>
                <li><a href="products.php" class="block px-6 py-4 hover:bg-gray-100 header-hover">Products</a></li>
                <li><a href="clients.php" class="block px-6 py-4 hover:bg-gray-100 header-hover">Clients</a></li>
                <li><a href="contact-us.php" class="block px-6 py-4 hover:bg-gray-100 header-hover">Contact Us</a></li>
            </ul>
        </div>
    </div>
</section>

<!-- CLEAN JS → Only required functions kept -->
<script>
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
    const closeMenuButton = document.getElementById('closeMenuButton');

    let isMenuOpen = false;

    mobileMenuBtn.addEventListener('click', () => {
        isMenuOpen = !isMenuOpen;

        mobileMenu.classList.toggle('translate-x-full');
        mobileMenuOverlay.classList.toggle('hidden');

        const spans = mobileMenuBtn.querySelectorAll('span');

        if (isMenuOpen) {
            spans[0].style.transform = 'rotate(45deg) translateY(6px)';
            spans[1].style.opacity = '0';
            spans[2].style.transform = 'rotate(-45deg) translateY(-6px)';
            spans.forEach(span => span.style.backgroundColor = '#e53e3e');
        } else {
            spans[0].style.transform = 'rotate(0)';
            spans[1].style.opacity = '1';
            spans[2].style.transform = 'rotate(0)';
            spans.forEach(span => span.style.backgroundColor = '#374151');
        }
    });

    closeMenuButton.addEventListener('click', closeMobileMenu);
    mobileMenuOverlay.addEventListener('click', closeMobileMenu);

    function closeMobileMenu() {
        isMenuOpen = false;
        mobileMenu.classList.add('translate-x-full');
        mobileMenuOverlay.classList.add('hidden');

        const spans = mobileMenuBtn.querySelectorAll('span');
        spans[0].style.transform = 'rotate(0)';
        spans[1].style.opacity = '1';
        spans[2].style.transform = 'rotate(0)';
        spans.forEach(span => span.style.backgroundColor = '#374151');
    }
</script>