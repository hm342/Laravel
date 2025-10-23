  <!-- Hero Banner -->
  <x-layout>
    <x-slot:hero>
        <h1 class="text-5xl font-bold">Contact Us</h1>
    <p class="mt-3 text-lg">We’d love to hear from you! Fill the form or reach out directly.</p>
    </x-slot:hero>
     <x-slot:hero2>
     </x-slot:hero2>
  <x-slot:hero3>
     <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-10">
      
      <!-- Contact Form -->
      <div class="bg-white shadow-lg rounded-xl p-8">
        <h2 class="text-2xl font-semibold mb-6">Send a Message</h2>
        <form action="#" method="POST" class="space-y-5">
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
            <input type="text" id="name" name="name" required
                   class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 p-2"/>
          </div>
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
            <input type="email" id="email" name="email" required
                   class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 p-2"/>
          </div>
          <div>
            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
            <textarea id="message" name="message" rows="5" required
                      class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 p-2"></textarea>
          </div>
          <button type="submit" 
                  class="w-full bg-emerald-500 text-white py-2 rounded-md font-semibold hover:bg-emerald-600 transition">
            Send Message
          </button>
        </form>
      </div>

      <!-- Contact Info -->
      <div class="space-y-6">
        <div class="bg-white p-6 rounded-lg shadow flex items-start space-x-4">
          <i class="ri-map-pin-line text-2xl text-emerald-600"></i>
          <div>
            <h3 class="font-semibold text-lg">Address</h3>
            <p class="text-gray-600">MasjidConnect Office<br>123 Main Street<br>Your City, India</p>
          </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow flex items-start space-x-4">
          <i class="ri-phone-line text-2xl text-emerald-600"></i>
          <div>
            <h3 class="font-semibold text-lg">Phone</h3>
            <p class="text-gray-600">+91 98765 43210</p>
          </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow flex items-start space-x-4">
          <i class="ri-mail-line text-2xl text-emerald-600"></i>
          <div>
            <h3 class="font-semibold text-lg">Email</h3>
            <p class="text-gray-600">support@masjidconnect.com</p>
          </div>
        </div>
      </div>
    </div>
  </x-slot:hero3>
  <x-slot:hero4 class="w-full h-[400px]">
        <iframe 
      class="w-full h-full border-0 rounded-none shadow-lg"
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14663.249620496295!2d72.5713626!3d23.0225054!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e84f5f2a1f3e5%3A0xa14bb0a9e0e6c8c6!2sAhmedabad%2C%20Gujarat!5e0!3m2!1sen!2sin!4v1709375987192!5m2!1sen!2sin"
      allowfullscreen=""
      loading="lazy">
    </iframe>
  </x-slot:hero4>
  <x-slot:hero5>
     <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <div>
        <div class="flex items-center gap-3 mb-4">
          <img src="https://cdn2.iconfinder.com/data/icons/muslim-part-1-basic/32/06_-_muslim_masjid_pray_1-512.png" alt="MasjidConnect Logo" class="w-10">
          <h2 class="text-xl font-bold text-white">MasjidConnect</h2>
        </div>
        <p class="text-gray-400 text-sm">Connecting communities through faith. Stay updated with prayer times, announcements, and events from your local masjids.</p>
      </div>

      <div>
        <h3 class="text-lg font-semibold text-white mb-4">Quick Links</h3>
        <ul class="space-y-2 text-gray-400">
          <li><a href="/" class="hover:text-white">Home</a></li>
          <li><a href="/about" class="hover:text-white">About</a></li>
          <li><a href="/contact" class="hover:text-white">Contact</a></li>
          <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
        </ul>
      </div>

      <div>
        <h3 class="text-lg font-semibold text-white mb-4">Get in Touch</h3>
        <p class="text-gray-400 text-sm mb-3"><i class="ri-map-pin-line mr-2"></i> 123 Main Street, Your City</p>
        <p class="text-gray-400 text-sm mb-3"><i class="ri-phone-line mr-2"></i> +91 98765 43210</p>
        <p class="text-gray-400 text-sm mb-5"><i class="ri-mail-line mr-2"></i> support@masjidconnect.com</p>
        <div class="flex space-x-4 text-2xl">
          <a href="#" class="hover:text-white"><i class="ri-facebook-circle-fill"></i></a>
          <a href="#" class="hover:text-white"><i class="ri-twitter-x-fill"></i></a>
          <a href="#" class="hover:text-white"><i class="ri-instagram-fill"></i></a>
          <a href="#" class="hover:text-white"><i class="ri-youtube-fill"></i></a>
        </div>
      </div>
    </div>

    <div class="border-t border-gray-700 py-4 text-center text-sm text-gray-400">&copy; 2025 MasjidConnect. All rights reserved.</div>
  </x-slot:hero5>
  </x-layout>


  