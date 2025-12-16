<div class="bg-gradient-to-br from-[#f8f9fa] to-[#e9ecef] py-5 md:py-8 main_width">
    <div class="main_width">
        <div class="mx-auto max-w-[1600px] px-3 md:px-5 grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8 lg:gap-12">

        <div class="lg:col-span-2">
                <h2 class="text-primary text-2xl md:text-3xl lg:text-4xl font-semibold mb-5 md:mb-8 text-left leading-tight">
                    LEADERS<br>IN INDUSTRIAL TOOL SUPPLY
                </h2>

                <p class="font18 text-[#495057] mb-6 md:mb-8 hyphens-auto font-['Lato',sans-serif] leading-relaxed">
                    New pioneer industries laid its foundational stone back in the year 1988 and since then we have been
                    recognized as one of the premier industrial suppliers in Pune. With us, you will get access to a wide variety
                    of products like grinding wheels, abrasives, cutting tools, drills, taps, hole making tools and milling
                    cutters. All of these have been sourced from genuine manufacturers from around the world. We cater to clients
                    coming from all walks of life – small, medium & large enterprises.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div class="bg-white p-[40px_40px] text-center rounded-[10px] shadow-[0_5px_15px_rgba(0,0,0,0.08)] transition-transform duration-300 hover:-translate-y-[5px]">
                    <strong class="block text-[2.5rem] text-primary font-bold">300+</strong>
                    <span class="text-[#495057] font18">Clients</span>
                </div>

                <div class="bg-white p-[40px_40px] text-center rounded-[10px] shadow-[0_5px_15px_rgba(0,0,0,0.08)] transition-transform duration-300 hover:-translate-y-[5px]">
                    <strong class="block text-[2.5rem] text-primary font-bold">30+</strong>
                    <span class="text-[#495057] font18">Years in Business</span>
                </div>

                <div class="bg-white p-[40px_40px] text-center rounded-[10px] shadow-[0_5px_15px_rgba(0,0,0,0.08)] transition-transform duration-300 hover:-translate-y-[5px]">
                    <strong class="block text-[2.5rem] text-primary font-bold">35000+</strong>
                    <span class="text-[#495057] font18">Product Varieties</span>
                </div>

                <div class="bg-white p-[40px_40px] text-center rounded-[10px] shadow-[0_5px_15px_rgba(0,0,0,0.08)] transition-transform duration-300 hover:-translate-y-[5px]">
                    <strong class="block text-[2.5rem] text-primary font-bold">11</strong>
                    <span class="text-[#495057] font18">Team Members</span>
                </div>

            </div>
        </div>
    </div>
</div>



<script>
document.addEventListener("DOMContentLoaded", function () {
    const boxes = document.querySelectorAll(".grid .bg-white strong");

    const startCounter = (element, target) => {
        let count = 0;
        const speed = target / 100;

        const update = () => {
            count += speed;
            if (count < target) {
                element.innerText = Math.floor(count) + "+";
                requestAnimationFrame(update);
            } else {
                element.innerText = target + "+";
            }
        };

        update();
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {

                boxes.forEach(box => {
                    let value = box.innerText.replace("+", "");
                    value = parseInt(value);

                    startCounter(box, value);
                });

                observer.disconnect(); 
            }
        });
    });

    observer.observe(document.querySelector(".grid"));
});
</script>
