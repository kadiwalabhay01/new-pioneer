<?php include 'components/header.php';?>
<?php include 'components/enquiry.php';?>


<header class="relative h-60 md:h-64 lg:h-72 overflow-hidden main_width">
    <div class="absolute inset-0 bg-center bg-cover" style="background-image: url('images/back.jpg');"></div>
    <div class="absolute inset-0 bg-black/30"></div>
    <div class="relative z-10 h-full flex items-center justify-center px-5">
        <h1 class="text-white text-3xl md:text-4xl lg:text-5xl font-semibold tracking-wider">CLIENTS</h1>
    </div>
</header>

<nav class="bg-gray-200 py-2 text-lg main_width">
    <div class="web_width mx-auto flex items-center">
        <a class="" href="index.php">Home</a>
        <span class="ml-2">»</span>
        <span class="ml-2 text-primary font18">Clients</span>
    </div>
</nav>



<section id="clientsSection" class="main_width mx-auto sm:px-5 md:px-12 lg:px-20 py-14 bg-gray-100 text-center">
  <div class="clients-quote mx-auto max-w-4xl px-4">
    <h2 class="text-2xl md:text-3xl lg:text-4xl font-semibold text-slate-900 leading-tight mb-4">
      "Our loyal clientele is what motivates us to keep providing the best of services"
    </h2>
    <p class="font18 md:text-base text-slate-600 text-justify">
      Over the years NEW PIONEER INDUSTRIES have served a host of clients from various industries. The client's
      requirements were accurately met in every single service that we offered. Over the years we have had an
      opportunity to work with the best brands in the industry.
    </p>
  </div>

  <div id="clientsGrid" class="mt-10 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-20 gap-y-8 place-items-center web_width"></div>

</section>

<script>
  function renderClients(clients, containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    container.innerHTML = '';
    clients.forEach(client => {
      const card = document.createElement('div');
      card.className = 'w-full bg-white border border-gray-200 p-3 flex items-center justify-center shadow-sm rounded transition-transform transform hover:-translate-y-1';
      const img = document.createElement('img');
      img.src = client.src;
      img.alt = client.alt || 'Client logo';
      img.className = 'max-w-full max-h-16 md:max-h-18 object-contain';
      img.loading = 'lazy';
      card.appendChild(img);
      container.appendChild(card);
    });
  }

  const clientsData = [
    { src: 'images/cl1.jpg', alt: 'Serum Institute of India' },
    { src: 'images/cl2.png', alt: 'Baker' },
    { src: 'images/cl3.png', alt: 'Savitribai Phule University' },
    { src: 'images/cl4.jpg', alt: 'Westin Hotels' },
    { src: 'images/cl5.png', alt: 'Taj Hotels' },
    { src: 'images/cl6.png', alt: 'Lokesh Machines' },
    { src: 'images/cl7.jpg', alt: 'FinOlex Industries' },
    { src: 'images/cl8.png', alt: 'Hyatt Hotels' },
    { src: 'images/BPTlogo.jpeg', alt: '' },
    { src: 'images/Skf.jpeg', alt: '' },
    { src: 'images/artol.jpeg', alt: '' },
    { src: 'images/afra.jpeg', alt: '' },
    { src: 'images/PYE.jpeg', alt: '' },
    { src: 'images/Taparia_tool.jpeg', alt: '' },
    { src: 'images/extra-power.jpeg', alt: '' },
    { src: 'images/dormer_pramet.jpeg', alt: '' }
  ];

  document.addEventListener('DOMContentLoaded', function () {
    renderClients(clientsData, 'clientsGrid');
  });
</script>

<style>
  .writing-mode-vertical {
    writing-mode: vertical-rl;
    text-orientation: mixed;
    transform: rotate(180deg);
  }
</style>

<?php include 'components/footer.php';?>