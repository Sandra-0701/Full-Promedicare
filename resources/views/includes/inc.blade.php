<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pro Medicare - Healthcare Services</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="{{asset('css/style.css')}}">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'tl': '#03A89C',
            'bl': '#1D3664',
            'wt': '#F4F5F5',
            'rd': '#F11611',
          }
        },
        fontFamily: {
          helvetica: ['Helvetica'],
          cambria: ['Cambria'],
        },
      }
    }
  </script>

</head>
<!-- Navbar -->
<header class="bg-white shadow-sm">
  <div class="w-full mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center h-16">

      <!-- Logo -->
      <div class="flex-shrink-0">
        <a href="{{ route('home') }}" class="flex items-center space-x-2">
          <img src="{{asset('img/logo/promedicare-02.png')}}" alt="Pro Medicare Logo" class="h-14">
        </a>
      </div>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex space-x-6 text-sm font-medium">
        <a href="{{ route('home') }}"
          class="{{ Request::routeIs('home') ? 'text-tl' : 'text-gray-800 hover:text-tl' }}">
          Home
        </a>
        <a href="{{ route('about') }}"
          class="{{ Request::routeIs('about') ? 'text-tl' : 'text-gray-800 hover:text-tl' }}">
          About Us
        </a>
        <a href="{{ route('service') }}"
          class="{{ Request::routeIs('service') ? 'text-tl' : 'text-gray-800 hover:text-tl' }}">
          Services
        </a>
        <a href="{{ route('news') }}"
          class="{{ Request::routeIs('news') ? 'text-tl' : 'text-gray-800 hover:text-tl' }}">
          News
        </a>
        <a href="{{ route('career') }}"
          class="{{ Request::routeIs('career') ? 'text-tl' : 'text-gray-800 hover:text-tl' }}">
          Careers
        </a>
        <a href="{{ route('contact') }}"
          class="{{ Request::routeIs('contact') ? 'text-tl' : 'text-gray-800 hover:text-tl' }}">
          Contact
        </a>
      </nav>


      <!-- CTA Button (Desktop only) -->
      <a id="openModalBtn" class="hidden md:inline-block bg-bl text-white text-sm font-medium px-4 py-2 rounded shadow hover:bg-[#08365c]">
        Request An Estimate
      </a>

      <!-- Mobile Hamburger -->
      <button id="menu-btn" class="md:hidden text-gray-800 focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="hidden md:hidden bg-wt shadow-md">
    <nav class="flex flex-col space-y-2 px-4 py-4 text-sm font-medium">
      <a href="{{ route('home') }}" class="text-tl">Home</a>
      <a href="{{ route('about') }}" class="text-gray-800 hover:text-tl">About Us</a>
      <a href="{{ route('service') }}" class="text-gray-800 hover:text-tl">Services</a>
      <a href="{{ route('news') }}" class="text-gray-800 hover:text-tl">News</a>
      <a href="{{ route('career') }}" class="text-gray-800 hover:text-tl">Careers</a>
      <a href="{{ route('contact') }}" class="text-gray-800 hover:text-tl">Contact</a>
      <a id="openModalBtn" class="bg-bl text-white text-sm font-medium px-4 py-2 rounded shadow hover:bg-[#08365c] text-center">
        Request An Estimate
      </a>
    </nav>
  </div>
</header>
<!-- Modal -->
<div id="estimateModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
  <div class="bg-white rounded-2xl shadow-lg w-full max-w-5xl overflow-hidden">
    <div class="grid grid-cols-1 md:grid-cols-2">

      <!-- Left Image -->
      <div class="hidden md:block">
        <img src="{{asset('img/carousel/c6.jpeg')}}"
          alt="Doctor with patient"
          class="w-full h-full object-cover">
      </div>

      <!-- Right Form -->
      <div class="bg-white p-8 font-helvetica relative">
        <!-- Close Button -->
        <button id="closeModalBtn" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl">&times;</button>

        <h3 class="text-center text-gray-800 mb-6 text-lg">
          Please fill out the form below to make an appointment
        </h3>
        <form class="space-y-4">
          <input type="text" placeholder="First Name"
            class="w-full px-4 py-2 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-400">
          <input type="text" placeholder="Last Name"
            class="w-full px-4 py-2 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-400">
          <input type="tel" placeholder="Phone Number"
            class="w-full px-4 py-2 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-400">
          <input type="email" placeholder="Email"
            class="w-full px-4 py-2 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-400">

          <select
            class="w-full px-4 py-2 border border-gray-200 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-red-400">
            <option>Preferred Time</option>
            <option>Morning</option>
            <option>Afternoon</option>
            <option>Evening</option>
          </select>

          <input type="date"
            class="w-full px-4 py-2 border border-gray-200 rounded-md focus:outline-none focus:ring-2 focus:ring-red-400">

          <p class="text-xs text-gray-500">
            By clicking Send, you agree to our updated Privacy Policy terms and conditions.
          </p>

          <button type="submit"
            class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2 rounded-md transition">
            Leave a Request
          </button>
        </form>
      </div>
    </div>
  </div>
</div>




@yield('content')

<!-- Footer -->

<footer class="relative overflow-hidden bg-gray-900 text-gray-300 hex-bg">
  <div class="relative max-w-7xl mx-auto px-6 lg:px-10 pt-12 pb-16">

    <!-- Top grid -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-10">

      <!-- Brand / address -->
      <div class="md:col-span-4">
        <div class="flex items-center gap-3 mb-5">
          <img src="{{asset('img/logo/promedicare-03.png')}}" alt="Pro Medicare" class="h-11 w-auto">

        </div>

        <p class="text-white font-semibold">Pro Medicare</p>
        <address class="not-italic text-sm leading-relaxed">
          Al Manaseer-55, Al shakar-129<br>
          Doha – QATAR.
        </address>

        <!-- policies -->
        <ul class="mt-5 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
          <li><a class="hover:text-white" href="#">Terms &amp; Conditions</a></li>
          <li><a class="hover:text-white" href="#">Privacy Policy</a></li>
          <li><a class="hover:text-white" href="#">Cookies Policy</a></li>
        </ul>
      </div>

      <!-- Link columns -->
      <div class="md:col-span-8 grid grid-cols-2 sm:grid-cols-4 gap-8">
        <div>
          <h4 class="text-white font-semibold mb-3">About Us</h4>
          <ul class="space-y-2 text-sm">
            <li><a class="hover:text-white" href="#">Our Profile</a></li>
            <li><a class="hover:text-white" href="#">What Drives Us</a></li>
            <li><a class="hover:text-white" href="#">Leadership Team</a></li>
          </ul>
        </div>
        <div>
          <h4 class="text-white font-semibold mb-3">How We Can Help</h4>
          <ul class="space-y-2 text-sm">
            <li><a class="hover:text-white" href="#">Value Propositions</a></li>
          </ul>
        </div>
        <div>
          <h4 class="text-white font-semibold mb-3">Our News</h4>
          <ul class="space-y-2 text-sm">
            <li><a class="hover:text-white" href="#">News</a></li>
          </ul>
        </div>
        <div>
          <h4 class="text-white font-semibold mb-3">Let’s Connect</h4>
          <ul class="space-y-2 text-sm">
            <li><a class="hover:text-white" href="#">Careers</a></li>
            <li><a class="hover:text-white" href="#">Contact Us</a></li>
            <li><a class="hover:text-white" href="#">FAQs</a></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- socials + copyright -->
    <div class="mt-10 flex flex-col-reverse md:flex-row md:items-center md:justify-between gap-6">
      <p class="text-sm opacity-90">© 2025 Media City Qatar</p>

      <!-- centered socials -->
      <div class="w-full md:w-auto">
        <ul class="mx-auto md:mx-0 flex justify-center gap-4">
          <!-- each icon: round, thin border -->
          <li>
            <a href="#" aria-label="LinkedIn"
              class="w-10 h-10 rounded-full border border-gray-400/70 text-white/90 hover:text-white hover:border-white flex items-center justify-center">
              <i class="fab fa-linkedin-in text-sm"></i>
            </a>
          </li>
          <li>
            <a href="#" aria-label="Facebook"
              class="w-10 h-10 rounded-full border border-gray-400/70 text-white/90 hover:text-white hover:border-white flex items-center justify-center">
              <i class="fab fa-facebook-f text-sm"></i>
            </a>
          </li>
          <li>
            <a href="#" aria-label="X"
              class="w-10 h-10 rounded-full border border-gray-400/70 text-white/90 hover:text-white hover:border-white flex items-center justify-center">
              <i class="fab fa-x-twitter text-sm"></i>
            </a>
          </li>
          <li>
            <a href="#" aria-label="Instagram"
              class="w-10 h-10 rounded-full border border-gray-400/70 text-white/90 hover:text-white hover:border-white flex items-center justify-center">
              <i class="fab fa-instagram text-sm"></i>
            </a>
          </li>
          <li>
            <a href="#" aria-label="YouTube"
              class="w-10 h-10 rounded-full border border-gray-400/70 text-white/90 hover:text-white hover:border-white flex items-center justify-center">
              <i class="fab fa-youtube text-sm"></i>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- teal scroll bubble (right side) -->
    <button
      aria-label="Scroll to top"
      class="scroll-bubble"
      onclick="window.scrollTo({top:0, behavior:'smooth'})">
      <i class="fa-solid fa-arrow-up"></i>
    </button>
  </div>
</footer>

<script>
  const menuBtn = document.getElementById('menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');

  menuBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });
</script>

<!-- JS -->
<script>
  const modal = document.getElementById('estimateModal');
  const openBtn = document.getElementById('openModalBtn');
  const closeBtn = document.getElementById('closeModalBtn');

  openBtn.addEventListener('click', () => {
    modal.classList.remove('hidden');
    modal.classList.add('flex'); // show modal with flex centering
  });

  closeBtn.addEventListener('click', () => {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  });

  // Close modal when clicking outside content
  modal.addEventListener('click', (e) => {
    if (e.target === modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  });
</script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

</html>