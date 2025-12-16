<div class="w-full relative">
    <button onclick="openEnquiry()"
        class="hidden md:flex fixed top-1/2 -right-8 rotate-90
           bg-[#2964A6] text-white 
            text-base font-semibold 
           shadow-lg rounded-md py-2 px-6
           hover:bg-[#228157] transition z-[999] font18">
        Enquiry
    </button>

  </div>


    <div id="enquiryModal"
        class="hidden fixed inset-0 bg-black/50 flex justify-center items-center z-[1000]">

        <div class="bg-white w-11/12 max-w-md p-6 rounded-lg shadow-lg relative">

            <button onclick="closeEnquiry()"
                class="absolute top-2 right-3 text-gray-400 text-3xl leading-none hover:text-red-500">
                &times;
            </button>

            <h2 class="text-2xl font-semibold text-slate-700 mb-4 text-center">Enquiry Form</h2>

            <form id="enquiryForm" class="space-y-4">

                <input type="text" placeholder="Name *" required
                    class="w-full border border-gray-300 px-3 py-2 rounded-md text-slate-700">

                <input type="email" placeholder="Email *" required
                    class="w-full border border-gray-300 px-3 py-2 rounded-md text-slate-700">

                <input type="tel" placeholder="Phone No. *" required
                    class="w-full border border-gray-300 px-3 py-2 rounded-md text-slate-700">

                <input type="text" placeholder="Company Name *" required
                    class="w-full border border-gray-300 px-3 py-2 rounded-md text-slate-700">

                <textarea placeholder="Message" required
                    class="w-full border border-gray-300 px-3 py-2 rounded-md text-slate-700 min-h-[70px]"></textarea>

                <div class="transform scale-75 md:scale-100 origin-left">
                    <div class="g-recaptcha" data-sitekey="6LdQYVYqAAAAAGH1erJC7aUcrCa6D7ZYWtYgacZK"></div>
                </div>

                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-md text-lg font-semibold">
                    Submit
                </button>
            </form>
        </div>
    </div>


    <div id="popupMessage"
        class="hidden fixed inset-0 bg-black/50 flex justify-center items-center z-[1001]">

        <div class="bg-white w-10/12 max-w-xs p-6 rounded-lg text-center shadow-lg">
            <h3 class="text-green-600 text-xl font-bold mb-2">Success!</h3>
            <p class="text-gray-700 mb-4">Your enquiry has been submitted successfully.</p>
            <button onclick="closePopup()"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md cursor-pointer">
                Close
            </button>
        </div>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <script>
        function openEnquiry() {
            document.getElementById("enquiryModal").classList.remove("hidden");
        }

        function closeEnquiry() {
            document.getElementById("enquiryModal").classList.add("hidden");
        }

        function closePopup() {
            document.getElementById("popupMessage").classList.add("hidden");
        }

        document.getElementById("enquiryForm").addEventListener("submit", function(e) {
            e.preventDefault();

            const captcha = grecaptcha.getResponse();
            if (!captcha) {
                alert("Please verify you are not a robot.");
                return;
            }

            closeEnquiry();
            document.getElementById("popupMessage").classList.remove("hidden");

            this.reset();
            grecaptcha.reset();
        });
    </script>