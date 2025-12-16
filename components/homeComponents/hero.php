<div class="main_width relative">


    <div class="relative w-full h-[50vh] sm:h-[60vh] md:h-[70vh] min-h-[400px] sm:min-h-[450px] md:min-h-[500px] flex items-center justify-center">
        <button class="carousel-btn absolute left-2 sm:left-4 md:left-[50px] top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 md:w-[60px] md:h-[60px] bg-black/50 rounded-full z-[4] cursor-pointer transition-all hover:bg-primary/80 hover:scale-110 flex items-center justify-center" onclick="prevImage()" aria-label="Previous">
            <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 fill-white" viewBox="0 0 24 24">
                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
            </svg>
        </button>

        <div class="relative w-full h-full web_width">
            <img class="carousel-image w-full h-full object-cover max-sm:object-contain max-sm:bg-black absolute top-0 left-0 opacity-0 transition-opacity duration-500" src="images/a1.jpg" alt="Slide 1">
            <img class="carousel-image w-full h-full object-cover max-sm:object-contain max-sm:bg-black absolute top-0 left-0 opacity-0 transition-opacity duration-500" src="images/a2.jpg" alt="Slide 2">
            <img class="carousel-image w-full h-full object-cover max-sm:object-contain max-sm:bg-black absolute top-0 left-0 opacity-0 transition-opacity duration-500" src="images/a3.jpg" alt="Slide 3">
            <img class="carousel-image w-full h-full object-cover max-sm:object-contain max-sm:bg-black absolute top-0 left-0 opacity-0 transition-opacity duration-500" src="images/a4.jpg" alt="Slide 4">
            <img class="carousel-image w-full h-full object-cover max-sm:object-contain max-sm:bg-black absolute top-0 left-0 opacity-0 transition-opacity duration-500" src="images/a5.jpg" alt="Slide 5">
            <img class="carousel-image w-full h-full object-cover max-sm:object-contain max-sm:bg-black absolute top-0 left-0 opacity-0 transition-opacity duration-500" src="images/a6.jpg" alt="Slide 6">
        </div>

        <button class="carousel-btn absolute right-2 sm:right-4 md:right-[50px] top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 md:w-[60px] md:h-[60px] bg-black/50 rounded-full cursor-pointer transition-all hover:bg-primary/80 hover:scale-110 flex items-center justify-center" onclick="nextImage()" aria-label="Next">
            <svg class="w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 fill-white" viewBox="0 0 24 24">
                <path d="M8.59 16.59L10 18l6-6-6-6-1.41 1.41L13.17 12z" />
            </svg>
        </button>

        <div class="absolute bottom-4 sm:bottom-6 md:bottom-[30px] left-1/2 -translate-x-1/2 flex gap-2 sm:gap-[10px] indicators-container">
            <span class="indicator w-2 h-2 sm:w-2.5 sm:h-2.5 md:w-3 md:h-3 rounded-full bg-white/50 cursor-pointer transition-colors duration-300" onclick="goToSlide(0)"></span>
            <span class="indicator w-2 h-2 sm:w-2.5 sm:h-2.5 md:w-3 md:h-3 rounded-full bg-white/50 cursor-pointer transition-colors duration-300" onclick="goToSlide(1)"></span>
            <span class="indicator w-2 h-2 sm:w-2.5 sm:h-2.5 md:w-3 md:h-3 rounded-full bg-white/50 cursor-pointer transition-colors duration-300" onclick="goToSlide(2)"></span>
            <span class="indicator w-2 h-2 sm:w-2.5 sm:h-2.5 md:w-3 md:h-3 rounded-full bg-white/50 cursor-pointer transition-colors duration-300" onclick="goToSlide(3)"></span>
            <span class="indicator w-2 h-2 sm:w-2.5 sm:h-2.5 md:w-3 md:h-3 rounded-full bg-white/50 cursor-pointer transition-colors duration-300" onclick="goToSlide(4)"></span>
            <span class="indicator w-2 h-2 sm:w-2.5 sm:h-2.5 md:w-3 md:h-3 rounded-full bg-white/50 cursor-pointer transition-colors duration-300" onclick="goToSlide(5)"></span>
        </div>
    </div>
</div>

<script>
    const heroImages = [
      "a1.jpg", "a2.jpg", "a3.jpg", "a4.jpg", "a5.jpg", "a6.jpg"
    ];

    let currentIndex = 0;
    const images = document.querySelectorAll('.carousel-image');
    const indicators = document.querySelectorAll('.indicator');

    function updateCarousel() {
      images.forEach((img, index) => {
        if(index === currentIndex) {
          img.classList.remove('opacity-0');
          img.classList.add('opacity-100');
        } else {
          img.classList.remove('opacity-100');
          img.classList.add('opacity-0');
        }
      });
      
      indicators.forEach((indicator, index) => {
        if(index === currentIndex) {
          indicator.classList.remove('bg-white/50');
          indicator.classList.add('bg-primary');
        } else {
          indicator.classList.remove('bg-primary');
          indicator.classList.add('bg-white/50');
        }
      });
    }

    function nextImage() {
      currentIndex = (currentIndex + 1) % heroImages.length;
      updateCarousel();
    }

    function prevImage() {
      currentIndex = (currentIndex - 1 + heroImages.length) % heroImages.length;
      updateCarousel();
    }

    function goToSlide(index) {
      currentIndex = index;
      updateCarousel();
    }

    let slideInterval = setInterval(nextImage, 5000);

    const carouselContainer = document.querySelector('.main_width');
    carouselContainer.addEventListener('mouseenter', () => {
      clearInterval(slideInterval);
    });
    
    carouselContainer.addEventListener('mouseleave', () => {
      slideInterval = setInterval(nextImage, 5000);
    });

    updateCarousel();
</script>