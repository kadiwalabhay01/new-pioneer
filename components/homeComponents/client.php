<section class="py-16">
    <div class="web_width mx-auto px-3 md:px-5">

        <h2 class="text-3xl md:text-4xl font-bold text-center text-primary mb-12">CLIENTS</h2>

        <div class="flex items-center justify-center gap-4">

            <button onclick="scrollCarousel(-1)"
                class="hidden sm:flex w-10 h-10 items-center justify-center text-3xl font-bold 
                text-blue-600 hover:text-blue-800 hover:scale-110 transition">
                <
                    </button>

                    <div id="clientsCarousel"
                        class="flex items-center overflow-x-auto scroll-smooth snap-x snap-mandatory gap-3 
                scrollbar-hide w-full"
                        onscroll="handleScroll()">
                    </div>

                    <button onclick="scrollCarousel(1)"
                        class="hidden sm:flex w-10 h-10 items-center justify-center text-3xl font-bold 
                text-blue-600 hover:text-blue-800 hover:scale-110 transition">
                        >
                    </button>
        </div>

        <div class="flex justify-center">
            <a href="clients.php"
                class="px-12 py-3 mt-10 font18 bg-primary text-white rounded-md hover:bg-[#228157] transition duration-300">
                View All
            </a>
        </div>



    </div>
</section>

<style>
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
</style>

<script>
    const carousel = document.getElementById("clientsCarousel");
    let itemStep = 250;
    let autoScrollInterval;

    const clientLogos = [
        "images/cl1.jpg",
        "images/cl2.png",
        "images/cl3.png",
        "images/cl4.jpg",
        "images/cl5.png",
        "images/cl6.png",
        "images/cl7.jpg",
        "images/cl8.png",
        "images/BPTlogo.jpeg",
        "images/Skf.jpeg",
        "images/artol.jpeg",
        "images/afra.jpeg",
        "images/PYE.jpeg",
        "images/Taparia_tool.jpeg",
        "images/extra-power.jpeg",
        "images/dormer_pramet.jpeg"
    ];

    function createClientBox(src) {
        const div = document.createElement("div");
        div.className = `
            flex-shrink-0 
            bg-white border border-gray-300 rounded-lg 
            flex items-center justify-center snap-start overflow-hidden
            h-20 
            w-[calc(50%-12px)]
            lg:w-[calc(25%-12px)]
            md:w-[calc(34%-12px)]
            xl:w-[calc(20%-12px)]
        `;

        const img = document.createElement("img");
        img.src = src;
        img.alt = "Client Logo";
        img.className = "max-w-[90%] max-h-[90%] object-contain transition hover:scale-110";

        div.appendChild(img);
        return div;
    }

    function loadInitialClients() {
        clientLogos.forEach(src => {
            carousel.appendChild(createClientBox(src));
        });

        const items = carousel.querySelectorAll("div");
        if (items.length > 1) {
            itemStep = items[0].offsetWidth + 16;
        }
    }

    function handleScroll() {
        if (carousel.scrollLeft + carousel.clientWidth >= carousel.scrollWidth - itemStep * 2) {
            clientLogos.forEach(src => carousel.appendChild(createClientBox(src)));
        }
    }

    function scrollCarousel(direction) {
        carousel.scrollBy({
            left: direction * itemStep,
            behavior: "smooth"
        });

        clearInterval(autoScrollInterval);
        autoScrollInterval = setInterval(autoScroll, 3000);
    }

    function autoScroll() {
        scrollCarousel(1);
    }

    window.addEventListener("load", () => {
        loadInitialClients();
        autoScrollInterval = setInterval(autoScroll, 3000);
    });

    carousel.addEventListener("mouseenter", () => clearInterval(autoScrollInterval));
    carousel.addEventListener("mouseleave", () => {
        autoScrollInterval = setInterval(autoScroll, 3000);
    });
</script>

</html>