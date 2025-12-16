<?php include 'components/header.php'; ?>
<?php include 'components/enquiry.php';?>


<header class="relative h-60 md:h-64 lg:h-72 overflow-hidden main_width">
    <div class="absolute inset-0 bg-center bg-cover" style="background-image: url('images/back.jpg');"></div>
    <div class="absolute inset-0 bg-black/30"></div>
    <div class="relative z-10 h-full flex items-center justify-center px-5">
        <h1 class="text-white text-3xl md:text-4xl lg:text-5xl font-semibold tracking-wider">ABOUT</h1>
    </div>
</header>

<nav class="bg-gray-200 py-2 text-lg main_width">
    <div class="web_width mx-auto flex items-center">
        <a class="" href="index.php">Home</a>
        <span class="ml-2">»</span>
        <span class="ml-2 text-primary font18">About</span>
    </div>
</nav>


<main class="main_width mx-auto pt-10">
    <section class="mb-12 web_width">
        <h2 class="text-3xl md:text-4xl font-semibold text-primary mb-10">Your Trusted Partner in Industrial Supplies</h2>
        <div class="space-y-6 font18 leading-relaxed text-black">
            <p>New Pioneer Industries, established in 2018, has grown to become one of the leading industrial suppliers in Uttarakhand. We offer an extensive range of industrial products and cutting tools, sourced exclusively from reputable manufacturers across the globe. Our clientele spans small, medium, and large enterprises from various sectors.</p>

            <p>From the very beginning, our mission has been to transform the industrial supplies market in Uttarakhand by introducing technologically advanced and innovative solutions to Indian customers. With over three decades of commitment and expertise, we are proud to have successfully fulfilled this vision.</p>

            <p>Our team works closely with each client to understand their specific requirements, ensuring that our solutions are tailored to meet their needs. We are dedicated to delivering high-quality, value-driven products backed by exceptional service—because customer satisfaction remains our highest priority.</p>

            <p>All imported products from trusted manufacturers are securely stored in our warehouse. Our efficient delivery team ensures that every order is dispatched promptly and reaches your doorstep on time.</p>
        </div>
    </section>


    <section class="mb-16 web_width">
        <div id="vm-wrapper" class="grid grid-cols-1 md:grid-cols-3 gap-8"></div>
    </section>

    <?php include 'components/homeComponents/founder.php'; ?>

</main>


<script>
    function createVMCard(title, icon, content) {
        return `
      <article class="bg-gray-50 rounded-xl shadow-md p-8 hover:-translate-y-2 transition-transform duration-500 web_width">
        <div class="w-20 h-20 mx-auto mb-4 flex items-center justify-center">
          ${icon}
        </div>

        <h3 class="text-2xl text-primary  font-semibold mb-3 text-center">${title}</h3>

        <div class="font18 space-y-3 text-[#495057] pt-10">
          ${content}
        </div>
      </article>
    `;
    }

    document.addEventListener("DOMContentLoaded", function() {
        const visionIcon = `
      <svg viewBox="0 0 100 100" class="w-20 h-20">
        <circle cx="50" cy="50" r="40" stroke="#0078d4" stroke-width="3" fill="none" />
        <circle cx="50" cy="50" r="25" fill="#0078d4" />
      </svg>
    `;

        const missionIcon = `
      <svg viewBox="0 0 100 100" class="w-20 h-20">
        <polygon points="50,10 90,90 10,90" fill="#0078d4" />
      </svg>
    `;

        const valuesIcon = `
      <svg viewBox="0 0 100 100" class="w-20 h-20">
        <rect x="20" y="20" width="60" height="60" fill="#0078d4" />
      </svg>
    `;


        const visionText = `
      <p>To be the most trusted and innovative industrial supplies partner in India, delivering world-class products, unmatched service excellence, and empowering industries to achieve greater productivity and growth.</p>
    `;

        const missionText = `
      <p>To provide high-quality industrial products and cutting tools sourced from globally recognized manufacturers.</p>
      <p>To deliver customized solutions that meet the unique needs of every client—small, medium, or large.</p>
      <p>To continuously adopt advanced technologies and global best practices to strengthen India’s industrial ecosystem.</p>
      <p>To ensure timely, reliable delivery backed by professional support and customer-first service standards.</p>
    `;

        const valuesText = `
      <p> We uphold honesty and transparency in every interaction, ensuring long-term trust with clients and partners.</p>
            <p>We deliver only the best—products that meet global standards and services that exceed customer expectations.</p>
            <p>Our customers are at the heart of everything we do. We listen, understand, and tailor solutions to their specific needs.</p>
            <p>We continuously explore new technologies and advanced products to keep our clients ahead in a competitive market.</p>
            <p>From product sourcing to delivery, consistency and dependability define our operations.</p>
            <p>We work closely with our clients, manufacturers, and team members to create value-driven, long-lasting partnerships.</p>
            <p>We strive for operational excellence, ensuring timely deliveries, professional support, and seamless service experiences.</p>
    `;


        document.getElementById("vm-wrapper").innerHTML = `
      ${createVMCard("Vision", visionIcon, visionText)}
      ${createVMCard("Mission", missionIcon, missionText)}
      ${createVMCard("Values", valuesIcon, valuesText)}
    `;
    });
</script>

</html>
<?php include 'components/footer.php'; ?>