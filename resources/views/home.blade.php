<x-layout>
  <x-slot:hero>
   <h1 class="text-3xl sm:text-4xl font-bold">Find Masjids Near You</h1>
    <p class="mt-2 text-base sm:text-lg">Access prayer times, announcements, and community events all in one place</p>
    <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3 items-center">
      <input type="text" placeholder="Enter city, postal code or masjid name" 
             class="w-full sm:w-80 md:w-[490px] px-4 py-2 rounded border border-gray-300 text-gray-800 focus:outline-none focus:ring-2 focus:ring-emerald-400">
      <button class="bg-emerald-500 hover:bg-emerald-600 px-4 py-2 rounded text-white flex items-center gap-2">
        <i class="ri-search-2-line"></i> Find Masjids
      </button>
    </div>
  </x-slot:hero>

  <x-slot:hero2>
        <h2 class="text-2xl sm:text-3xl font-bold">Nearby Masjids</h2>
    <p class="mt-2 text-gray-700">Find prayer times and announcements at masjids in your community</p>
  </x-slot:hero2>  

  <x-slot:hero3>
        <!-- Card Template -->
    <div class="bg-white w-full sm:w-[300px] md:w-[380px] lg:w-[450px] h-[420px] rounded-lg shadow-md overflow-hidden flex flex-col">
      <div class="relative h-56">
        <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?auto=format&fit=crop&w=800&h=500&q=80" 
             alt="Masjid" class="w-full h-full object-cover">
        <div class="absolute bottom-3 left-4 text-white drop-shadow-lg">
          <h3 class="text-lg font-semibold">Masjid Al-Fatih</h3>
          <p class="text-sm">City A, Area A</p>
        </div>
      </div>
      <div class="p-4 flex-1">
        <p class="flex items-center text-gray-700"><i class="ri-map-pin-line mr-2"></i> 123 Street Name</p>
        <h2 class="border-t pt-3 mt-3 font-semibold text-gray-800">Today's Prayer Time</h2>
        <p class="text-sm text-gray-500 text-center">5:30 AM • 12:15 PM • 4:45 PM • 7:00 PM</p>
      </div>
      <div class="px-4 pb-4">
        <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold w-full py-2 rounded">View Details</button>
      </div>
    </div>
    <!-- Duplicate cards for demo: copy & replace names/infos -->
    <div class="bg-white w-full sm:w-[300px] md:w-[380px] lg:w-[450px] h-[420px] rounded-lg shadow-md overflow-hidden flex flex-col">
      <div class="relative h-56">
        <img src="https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?auto=format&fit=crop&w=800&h=500&q=80" 
             alt="Masjid" class="w-full h-full object-cover">
        <div class="absolute bottom-3 left-4 text-white drop-shadow-lg">
          <h3 class="text-lg font-semibold">Masjid Noor</h3>
          <p class="text-sm">City B, Area B</p>
        </div>
      </div>
      <div class="p-4 flex-1">
        <p class="flex items-center text-gray-700"><i class="ri-map-pin-line mr-2"></i> 456 Another St.</p>
        <h2 class="border-t pt-3 mt-3 font-semibold text-gray-800">Today's Prayer Time</h2>
        <p class="text-sm text-gray-500 text-center">5:45 AM • 12:30 PM • 5:00 PM • 7:15 PM</p>
      </div>
      <div class="px-4 pb-4">
        <button class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold w-full py-2 rounded">View Details</button>
      </div>
    </div>
    <!-- You can add more cards following the same pattern -->
  </x-slot:hero3>

  <x-slot:hero4>
    <h2 class="text-3xl font-bold">Why use MasjidConnect?</h2>
    <p class="mt-2 text-gray-700">Making it easier to stay connected with your local masjids</p>
  </section>

  <section class="bg-white px-4 py-10 flex flex-wrap justify-center gap-6">
    <div class="bg-white rounded-lg shadow p-6 text-center w-full sm:w-80">
      <div class="text-emerald-600 text-4xl"><i class="ri-time-fill bg-emerald-100 p-3 rounded-full"></i></div>
      <h3 class="mt-4 font-semibold">Accurate Prayer Times</h3>
      <p class="text-gray-600 mt-2">Always know when prayers are scheduled at your local masjids</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center w-full sm:w-80">
      <div class="text-emerald-600 text-4xl"><i class="ri-megaphone-fill bg-emerald-100 p-3 rounded-full"></i></div>
      <h3 class="mt-4 font-semibold">Latest Announcements</h3>
      <p class="text-gray-600 mt-2">Stay informed about important news and events from your masjid</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center w-full sm:w-80">
      <div class="text-emerald-600 text-4xl"><i class="ri-calendar-2-line bg-emerald-100 p-3 rounded-full"></i></div>
      <h3 class="mt-4 font-semibold">Event Calendar</h3>
      <p class="text-gray-600 mt-2">Find upcoming classes, lectures, and community events</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6 text-center w-full sm:w-80">
      <div class="text-emerald-600 text-4xl"><i class="ri-map-2-fill bg-emerald-100 p-3 rounded-full"></i></div>
      <h3 class="mt-4 font-semibold">Find Nearby Masjids</h3>
      <p class="text-gray-600 mt-2">Discover masjids in your area or when traveling</p>
    </div>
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