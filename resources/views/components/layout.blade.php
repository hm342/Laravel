<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MasjidConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
</head>

<body class="font-sans bg-gray-50">

    <!-- Navbar -->
    .
    <header class="bg-emerald-500">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center gap-3">
                <img src="https://cdn2.iconfinder.com/data/icons/muslim-part-1-basic/32/06_-_muslim_masjid_pray_1-512.png"
                    alt="Logo" class="w-9">
                <div class="flex flex-col text-white font-medium">
                    <span class="text-2xl font-bold">MasjidConnect</span>
                    <span class="text-sm">Connecting Communities Through Faith</span>
                </div>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-4">
                <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                <x-nav-link href="/about" :active="request()->is('about')">about</x-nav-link>
                <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
                <div>
                    @guest
                        <x-nav-link href="/login" :active="request()->is('login')">Login</x-nav-link>
                        <x-nav-link href="/register" :active="request()->is('register')">Register</x-nav-link>
                    @endguest
                    @auth
                        <form method= "POST" action="/logout">
                            @csrf
                            <x-form-button>Log Out</x-form-button>
                        </form>
                    @endauth
                </div>
            </div>
            <!-- Mobile Hamburger -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-white text-3xl focus:outline-none">
                    <i class="ri-menu-line"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dialog -->
        <div id="mobile-menu" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
            <div class="bg-emerald-500 w-64 h-full p-6 flex flex-col gap-6">
                <button id="close-menu" class="self-end text-white text-3xl"><i class="ri-close-line"></i></button>
                <a href="/" class="text-white font-semibold text-lg hover:text-gray-200">Home</a>
                <a href="/about" class="text-white font-semibold text-lg hover:text-gray-200">About</a>
                <a href="/contact" class="text-white font-semibold text-lg hover:text-gray-200">Contact</a>
                <a href="/login"
                    class="bg-white text-emerald-600 px-4 py-2 rounded-lg font-medium hover:bg-gray-100 transition text-center">Login</a>
                <a href="/signup"
                    class="bg-white text-emerald-600 px-4 py-2 rounded-lg font-medium hover:bg-gray-100 transition text-center">Sign
                    Up</a>
            </div>
        </div>

        <script>
            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const closeMenu = document.getElementById('close-menu');

            menuButton.addEventListener('click', () => {
                mobileMenu.classList.remove('hidden');
            });

            closeMenu.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });

            // Close menu when clicking outside the dialog
            mobileMenu.addEventListener('click', (e) => {
                if (e.target === mobileMenu) {
                    mobileMenu.classList.add('hidden');
                }
            });
        </script>
    </header>


    <!-- Hero Section -->
    <section class="bg-emerald-900 text-white text-center py-12 px-4">
        {{ $hero }}
    </section>

    <!-- Nearby Section -->
    <section class="bg-emerald-100 py-8 text-center px-4">
        {{ $hero2 }}
    </section>

    <!-- Cards Section -->
    <section class="py-8 px-4 flex flex-wrap justify-center gap-6">
        {{ $hero3 }}
    </section>

    <!-- About / Features -->
    <section class="bg-white text-center py-10 px-4">
        {{ $hero4 }}
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 mt-10">
        {{ $hero5 }}
    </footer>

</body>

</html>
