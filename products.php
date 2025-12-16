<?php include 'components/header.php'; ?>
<?php include 'components/enquiry.php';?>



<header class="relative h-60 md:h-64 lg:h-72 overflow-hidden main_width">
    <div class="absolute inset-0 bg-center bg-cover" style="background-image: url('images/back.jpg');"></div>
    <div class="absolute inset-0 bg-black/30"></div>
    <div class="relative z-10 h-full flex items-center justify-center px-5">
        <h1 class="text-white text-3xl md:text-4xl lg:text-5xl font-semibold tracking-wider">PRODUCTS</h1>
    </div>
</header>

<!-- breadcrumb -->
<nav class="bg-gray-200 py-2 text-lg main_width">
    <div class="web_width mx-auto flex items-center">
        <a class="" href="index.php">Home</a>
        <span class="ml-2">»</span>
        <span class="ml-2 text-primary font18">Products</span>
    </div>
</nav>


<style>
    .vertical-rl {
        writing-mode: vertical-rl;
        text-orientation: mixed;
    }

    .read-more-btn .arrow-left,
    .read-more-btn .arrow-right {
        transition: all .35s ease;
    }
</style>

<section class="products-section py-14 bg-gray-50 main_width">
    <div class="web_width mx-auto md:px-5">

        <div class="section-title text-center mb-10">
            <h2 class="text-3xl md:text-4xl font-semibold text-slate-800 inline-block relative">
                PRODUCTS
            </h2>
            <div class="mt-6 max-w-4xl mx-auto text-lg text-slate-700 leading-7">
                <p>
                    All of our product offerings are sourced from genuine suppliers who have proved their value on a global level time and again.
                    With MK Industrial suppliers, you will find products that are highly durable, consistent and cost-effective in nature.
                </p>
            </div>
        </div>



        <div id="products-wrapper" class="space-y-8">

            <article class="product-card group flex flex-col lg:flex-row  bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a10.png" alt="GUHRING Tools" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">GUHRING TOOLS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        Guhring is a highly celebrated brand; it specializes in manufacturing rotary precision tools for metal machining. Its product list comprises of a vast range of products like drilling tools, milling cutters, reamers.
                    </p>

                    <div class="mt-2">
                        <a href="guhring.html" class="inline-block">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―></span>
                            </button>
                        </a>
                    </div>

                </div>
            </article>


            <article class="product-card group flex flex-col lg:flex-row items-stretch bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">KYOCERA CUTTING TOOLS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        Kyocera offers a comprehensive range of cutting tools known for their exceptional performance and durability. Our product line includes indexable inserts, milling cutters, and drilling tools designed for maximum efficiency in various machining applications.
                    </p>

                    <div class="mt-2">
                        <a href="Kyocera.html">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―></span>
                            </button>
                        </a>
                    </div>

                </div>
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a2.png" alt="Kyocera Cutting Tools" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
            </article>


            <article class="product-card group flex flex-col lg:flex-row bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a3.png" alt="Bilz Tool Holders" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">BILZ TOOL HOLDERS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        Bilz tool holders are engineered for maximum precision and stability in high-speed machining applications. Our range includes collet chucks, hydraulic chucks, and shrink-fit tool holders that ensure optimal performance and extended tool life.
                    </p>
                    <div class="mt-2">
                        <a href="Bilz.html" class="inline-block">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
            </article>

            <article class="product-card group flex flex-col lg:flex-row items-stretch bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">EMKAY TAPS AND CUTTING TOOLS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        Emkay offers a comprehensive range of taps and cutting tools designed for precision threading applications. Our products are known for their durability and consistent performance in various materials.
                    </p>
                    <div class="mt-2">
                        <a href="Emkay.html">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a4.png" alt="Emkay Taps and Cutting Tools" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
            </article>

            <article class="product-card group flex flex-col lg:flex-row bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a5.png" alt="CUMI Products" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">CUMI PRODUCTS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        CUMI offers a wide range of abrasives and superabrasives for various industrial applications. Our product portfolio includes grinding wheels, coated abrasives, and other precision tools for material removal and finishing.
                    </p>
                    <div class="mt-2">
                        <a href="Cumi.html" class="inline-block">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
            </article>

            <article class="product-card group flex flex-col lg:flex-row items-stretch bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">FENNER V BELT DISTRIBUTORS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        Fenner is a leading manufacturer of power transmission products including V-belts, timing belts, and conveyor belts. Our products are designed for reliability and efficiency in various industrial applications.
                    </p>
                    <div class="mt-2">
                        <a href="Fenner.html">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a6.png" alt="Fenner V Belt Distributors" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
            </article>

            <article class="product-card group flex flex-col lg:flex-row bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a7.png" alt="NCH Maintenance Product" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">NCH MAINTENANCE PRODUCT</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        NCH offers a comprehensive range of maintenance products including lubricants, cleaners, and specialty chemicals for industrial applications. Our solutions help improve efficiency and extend equipment life.
                    </p>
                    <div class="mt-2">
                        <a href="NCH.html" class="inline-block">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
            </article>

            <article class="product-card group flex flex-col lg:flex-row items-stretch bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">KYOCERA CUTTING TOOLS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        Kyocera offers a comprehensive range of cutting tools known for their exceptional performance and durability. Our product line includes indexable inserts, milling cutters, and drilling tools designed for maximum efficiency in various machining applications.
                    </p>
                    <div class="mt-2">
                        <a href="Kyocera.html">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a9.png" alt="Kyocera Cutting Tools (2)" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
            </article>

            <article class="product-card group flex flex-col lg:flex-row bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a1.png" alt="Bilz Tool Holders (2)" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">BILZ TOOL HOLDERS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        Bilz tool holders are engineered for maximum precision and stability in high-speed machining applications. Our range includes collet chucks, hydraulic chucks, and shrink-fit tool holders that ensure optimal performance and extended tool life.
                    </p>
                    <div class="mt-2">
                        <a href="Bilz.html" class="inline-block">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
            </article>

            <article class="product-card group flex flex-col lg:flex-row items-stretch bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">EMKAY TAPS AND CUTTING TOOLS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        Emkay offers a comprehensive range of taps and cutting tools designed for precision threading applications. Our products are known for their durability and consistent performance in various materials.
                    </p>
                    <div class="mt-2">
                        <a href="Emkay.html">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a11.png" alt="Emkay Taps and Cutting Tools (2)" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
            </article>

            <article class="product-card group flex flex-col lg:flex-row bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a12.png" alt="CUMI Products (2)" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">CUMI PRODUCTS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        CUMI offers a wide range of abrasives and superabrasives for various industrial applications. Our product portfolio includes grinding wheels, coated abrasives, and other precision tools for material removal and finishing.
                    </p>
                    <div class="mt-2">
                        <a href="Cumi.html" class="inline-block">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
            </article>

            <article class="product-card group flex flex-col lg:flex-row items-stretch bg-white rounded-xl shadow-xl overflow-hidden transform transition duration-500">
                <div class="product-content p-6 lg:p-10 lg:w-3/5 bg-slate-50 flex flex-col justify-center">
                    <div class="product-brand text-secondary text-xl md:text-2xl font-semibold uppercase tracking-wider mb-4">FENNER V BELT DISTRIBUTORS</div>
                    <p class="product-description text-slate-800 text-base md:text-lg leading-relaxed mb-6">
                        Fenner is a leading manufacturer of power transmission products including V-belts, timing belts, and conveyor belts. Our products are designed for reliability and efficiency in various industrial applications.
                    </p>
                    <div class="mt-2">
                        <a href="Fenner.html">
                            <button class="read-more-btn inline-flex items-center gap-2 text-[#2494df] transition hidden">
                                <span class="left-arrows" style="color: #2494df">―</span>
                                <span class="readmore-text font-semibold">Read More</span>
                                <span class="right-arrow" style="color: #2494df">―&gt;</span>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="product-image flex-shrink-0 lg:w-2/5 bg-gray-100 flex items-center justify-center p-6">
                    <img src="Newfolder/a13.png" alt="Fenner V Belt Distributors (2)" class="w-full h-[300px] object-contain transition-transform duration-700 group-hover:scale-[1.03]" />
                </div>
            </article>

        </div>
    </div>

    <button id="backToTop" class="back-to-top fixed bottom-8 right-8 w-12 h-12 rounded-full bg-sky-600 text-white flex items-center justify-center opacity-0 invisible transition-all duration-300 z-50">
        ↑
    </button>
</section>

<?php include 'components/footer.php'; ?>