<section class="bg-[url('images/blog.png')] bg-cover bg-center py-12 my-10 main_width">
  <h2 class="text-center text-gray-200 mb-8 text-2xl uppercase tracking-wide">
    Enquiry Form
  </h2>

  <form id="enquiryForm" class="mx-auto space-y-6 web_width">

    <div class="grid md:grid-cols-3 gap-6">

      <div>
        <input type="text" placeholder="Your Name *"
          class="w-full p-3 rounded-md bg-[#063055] text-white border border-gray-300 focus:border-primary focus:ring-primary" />
      </div>

      <div>
        <input type="tel" maxlength="10" placeholder="Contact *"
         oninput="this.value = this.value.replace(/[^0-9]/g, '')"
          class="w-full p-3 rounded-md bg-[#063055] text-white border border-gray-300 focus:border-primary focus:ring-primary" />
      </div>

      <div>
        <input type="email" placeholder="Email Address *"
          class="w-full p-3 rounded-md bg-[#063055] text-white border border-gray-300 focus:border-primary focus:ring-primary" />
      </div>

    </div>

    <!-- Row 2 -->
    <div class="grid md:grid-cols-2 gap-6">
      <select class="w-full p-3 rounded-md bg-[#063055] text-white border border-gray-300">
        <option disabled selected>Product Name *</option>
        <option>Drills</option>
        <option>Gun Drills</option>
        <option>Taps</option>
        <option>End Mills</option>
        <option>Reamers</option>
        <option>Countersinks</option>
      </select>

      <select class="w-full p-3 rounded-md bg-[#063055] text-white border border-gray-300">
        <option disabled selected>City *</option>
        <option>Mumbai</option>
        <option>Delhi</option>
        <option>Bangalore</option>
        <option>Chennai</option>
        <option>Kolkata</option>
        <option>Other</option>
      </select>
    </div>

    <!-- Message -->
    <div>
      <textarea rows="4" placeholder="Message"
        class="w-full p-3 rounded-md bg-[#063055] text-white border border-gray-300"></textarea>
    </div>


    <div class="flex justify-start">
            <div class="transform scale-75 md:scale-100 origin-left">
              <div class="g-recaptcha" data-sitekey="6LdQYVYqAAAAAGH1erJC7aUcrCa6D7ZYWtYgacZK"></div>
            </div>
          </div>


          
    <!-- Submit -->
    <div class="text-center">
      <button type="submit"
        class="px-16 py-3 bg-primary text-white rounded-full text-lg font-semibold transition hover:bg-[#063055]">
        Submit
      </button>
    </div>

  </form>
</section>
