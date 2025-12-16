<?php include 'components/header.php'; ?>
<?php include 'components/enquiry.php';?>


<header class="relative h-60 md:h-64 lg:h-72 overflow-hidden main_width">
  <div class="absolute inset-0 bg-center bg-cover" style="background-image: url('images/back.jpg');"></div>
  <div class="absolute inset-0 bg-black/30"></div>
  <div class="relative z-10 h-full flex items-center justify-center px-5">
    <h1 class="text-white text-3xl md:text-4xl lg:text-5xl font-semibold tracking-wider">CONTACT US </h1>
  </div>
</header>

<nav class="bg-gray-200 py-2 text-lg main_width">
  <div class="web_width mx-auto flex items-center">
    <a class="" href="index.php">Home</a>
    <span class="ml-2">»</span>
    <span class="ml-2 text-primary font18">Contact Us</span>
  </div>
</nav>



<section class="bg-slate-50 py-10 main_width">
  <div class="max-w-6xl mx-auto px-4 sm:px-8">
    <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">
      <div class="flex-1 bg-white rounded-lg shadow-md p-3 sm:p-8 min-h-[420px] flex flex-col justify-start">
        <h2 class="text-2xl md:text-3xl text-[#0f5eba] font-semibold text-center mb-16 mt-16">NEW PIONEER INDUSTRIES</h2>

        <div class="space-y-5 text-slate-700 md:text-lg">
          <div class="flex items-start gap-3">
            <a href="https://maps.app.goo.gl/QtD9aXGHvXnyKayGA" target="_blank" class="flex items-start gap-3 no-underline header-hover">
              <img src="images/location.svg" alt="" class="w-5 h-5 mt-1 invert hue-rotate-180 saturate-200">
              <div>
                96/16, F-Block,<br>
                New Shivalik Nagar,<br>
                Haridwar-249403
              </div>
            </a>
          </div>

          <div class="flex items-center gap-3">
            <a href="tel:+917906080831" class="flex items-center gap-3 no-underline header-hover">
              <img src="images/phone.svg" alt="" class="w-5 h-5 invert hue-rotate-180 saturate-200">
              <span class="font18">+91 7906080831</span>
            </a>
          </div>

          <div class="flex flex-col gap-3">
            <a href="mailto:newpioneerindustries@gmail.com" class="flex items-center gap-3 no-underline  header-hover">
              <img src="images/mail.svg" alt="" class="w-5 h-5 invert hue-rotate-180 saturate-200">
              <span>newpioneerindustries@gmail.com</span>
            </a>
            <a href="mailto:npi@newpioneerindustries.com" class="flex items-center gap-3 no-underline header-hover">
              <img src="images/mail.svg" alt="" class="w-5 h-5 invert hue-rotate-180 saturate-200">
              <span>npi@newpioneerindustries.com</span>
            </a>
          </div>
        </div>
      </div>

      <div class="flex-1 bg-[#0a2946] text-white rounded-lg shadow-md p-3 sm:p-8">
        <h2 class="text-2xl md:text-3xl font-semibold mb-6 flex items-center gap-3">
          <span class="text-xl">📎</span>
          ENQUIRY FORM
        </h2>

        <form id="contactForm" class="space-y-4">
          <input type="text" id="name" name="name" placeholder="Name *" required class="w-full px-4 py-3 rounded-md text-slate-900 text-base outline-none" />
          <input type="email" id="email" name="email" placeholder="Email *" required class="w-full px-4 py-3 rounded-md text-slate-900 text-base outline-none" />
          <input type="text" id="phone" name="phone" placeholder="Phone No. *" required class="w-full px-4 py-3 rounded-md text-slate-900 text-base outline-none" />
          <input type="text" id="company" name="company" placeholder="Company Name *" required class="w-full px-4 py-3 rounded-md text-slate-900 text-base outline-none" />
          <textarea id="message" name="message" placeholder="Message" class="w-full px-4 py-3 rounded-md text-slate-900 text-base outline-none min-h-[120px]"></textarea>

          <!-- <div class="flex">
            <div class="g-recaptcha" data-sitekey="6LdQYVYqAAAAAGH1erJC7aUcrCa6D7ZYWtYgacZK"></div>
          </div> -->

          <div class="flex justify-start">
            <div class="transform scale-75 md:scale-100 origin-left">
              <div class="g-recaptcha" data-sitekey="6LdQYVYqAAAAAGH1erJC7aUcrCa6D7ZYWtYgacZK"></div>
            </div>
          </div>



          <div class="pt-2">
            <button type="submit" class="w-full bg-[#0f5eba] hover:bg-sky-700 text-white font-bold py-3 rounded-md uppercase tracking-wide">Submit</button>
          </div>
        </form>
      </div>
    </div>


  </div>


</section>

<div class="overflow-hidden shadow-lg main_width">
  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d55340.60205793197!2d77.77918096580505!3d29.899219351811777!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390eb7dad8975369%3A0x227ac43d83cad805!2sShivalik%20Remedies%20Pvt%20Ltd!5e0!3m2!1sen!2sin!4v1764658754207!5m2!1sen!2sin"
    class="w-full h-80 border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');

    form.addEventListener('submit', function(e) {
      const captcha = (typeof grecaptcha !== 'undefined') ? grecaptcha.getResponse() : '';
      if (!captcha || captcha.length === 0) {
        e.preventDefault();
        alert('Please verify you are not a robot.');
        return false;
      }

      e.preventDefault();
      alert('Form has been submitted');
      form.reset();
      if (typeof grecaptcha !== 'undefined') grecaptcha.reset();
      return true;
    });
  });
</script>



<?php include 'components/footer.php'; ?>