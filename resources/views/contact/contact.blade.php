@extends('includes.inc')
@section('content')
<!-- Hero Section -->
<section class="relative w-full h-screen flex items-center justify-center">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{asset('img/banner/02.png')}}" alt="Healthcare Services" class="w-full h-full object-cover">
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/60 via-transparent to-pink-900/60"></div>
    </div>

    <!-- Text Content -->
    <div class="relative z-10 text-center text-white px-4">
        <p class="text-lg md:text-xl mb-2 font-light">Contact Us – Promedicare</p>
        <h1 class="text-2xl md:text-4xl font-semibold italic">
            <span>We're here to care listen,</span><br>
            <span>and support</span>
        </h1>
    </div>
</section>


  <section class="max-w-6xl mx-auto py-12 px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
    
    <!-- Call Us -->
    <div class="flex items-start space-x-4 pb-6 border-b border-yellow-200 border-r">
      <i class="fas fa-phone text-3xl text-yellow-900"></i>
      <div>
        <h3 class="text-lg font-semibold text-yellow-900">Call Us Anytime</h3>
        <p class="text-yellow-800 text-sm">(+987) 654 321 228 11</p>
        <p class="text-yellow-800 text-sm">(+987) 654 321 228 14</p>
      </div>
    </div>

    <!-- Send Us Mail -->
    <div class="flex items-start space-x-4 pb-6 border-b border-yellow-200 border-r">
      <i class="fas fa-envelope text-3xl text-yellow-900"></i>
      <div>
        <h3 class="text-lg font-semibold text-yellow-900">Send Us Mail</h3>
        <p class="text-yellow-800 text-sm">promedicare@email.com</p>
        <p class="text-yellow-800 text-sm">promedicare@email.com</p>
      </div>
    </div>

    <!-- Visit Our Office -->
    <div class="flex items-start space-x-4 pb-6 border-b border-yellow-200 border-r">
      <i class="fas fa-map-marker-alt text-3xl text-yellow-900"></i>
      <div>
        <h3 class="text-lg font-semibold text-yellow-900">Visit Our Office</h3>
        <p class="text-yellow-800 text-sm">5th Avenue, 28 Street, NewYork City</p>
        <p class="text-yellow-800 text-sm">United States of America</p>
      </div>
    </div>

  </section>


<section class="relative">

    <!-- Top text section -->
    <div class="bg-yellow-50 text-center py-12 px-6">
        <h2 class="text-2xl font-semibold italic mb-4">Get in Touch</h2>
        <p class="max-w-2xl mx-auto text-gray-700">
            Whether you’re looking for compassionate home nursing services,
            want to know more about our team, or simply need guidance on the
            right care for your loved one — we’re just a call away.
        </p>
    </div>

    <!-- Split background (cream top / teal bottom) -->
    <div class="relative">
        <div class="absolute inset-0">
            <div class="h-1/2 bg-yellow-50"></div>
            <div class="h-1/2 bg-teal-600"></div>
        </div>

        <!-- Form Card (overlapping both backgrounds) -->
        <div class="bg-teal-600 px-6 py-16 lg:px-24 flex items-center justify-center">
            <div class="relative grid grid-cols-1 md:grid-cols-2 gap-0 w-full max-w-5xl shadow-lg rounded-2xl overflow-hidden">

                <!-- Left Image -->
                <div class="hidden md:block">
                    <img src="{{asset('img/carousel/c6.jpeg')}}" alt="Doctor with patient" class="w-full h-full object-cover">
                </div>

                <!-- Right Form -->
                <div class="bg-white p-8 font-helvetica">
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
                            class="w-full bg-rd hover:bg-red-600 text-white font-semibold py-2 rounded-md transition">
                            Leave a Request
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</section>

<div class="bg-white shadow-lg overflow-hidden w-full">
  <iframe
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d190300.94518898329!2d51.51199665!3d25.2840091!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e45c534ffdce87f%3A0x44d9319f78cfd4b1!2sDoha%2C%20Qatar!5e1!3m2!1sen!2sin!4v1756190470840!5m2!1sen!2sin"
    width="100%"
    height="400"
    style="border:0;"
    allowfullscreen=""
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"
    class="w-full">
  </iframe>
</div>



@endsection