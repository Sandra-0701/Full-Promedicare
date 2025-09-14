@extends('includes.inc')
@section('content')
  <style>
    .bg-cream { background-color: #FDF6E3; }
    .text-purple { color: #8B5CF6; }
    .bg-purple { background-color: #3B82F6; }
    .bg-dark { background-color: #1F2937; }
  </style>
  
  <!-- Hero Section -->
  <section class="relative w-full h-screen flex items-center justify-center">
    <!-- Background Image -->
    <div class="absolute inset-0">
      <img src="{{asset('img/banner/07.jpg')}}" alt="Healthcare Services" class="w-full h-full object-cover">
      <!-- Gradient Overlay -->
      <div class="absolute inset-0 bg-gradient-to-r from-blue-900/60 via-transparent to-pink-900/60"></div>
    </div>

    <!-- Text Content -->
    <div class="relative z-10 text-center text-white px-4">
      <p class="text-lg md:text-xl mb-2 font-light">Our Services – Promedicare</p>
      <h1 class="text-2xl md:text-4xl font-semibold italic">Comprehensive Healthcare Solutions</h1>
    </div>
  </section>


    <!-- About Section -->
  <section class="py-20 px-6 md:px-20">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center md:items-start gap-12">
      
      <!-- Left Images -->
      <div class="relative flex-1 flex justify-center md:justify-start">
        <div class="w-64 h-80 rounded-lg overflow-hidden shadow-lg">
          <img src="{{asset('img/carousel/c3.jpeg')}}" alt="Team Member" class="w-full h-full object-cover">
        </div>
        <div class="absolute left-28 top-40 w-64 h-80 rounded-lg overflow-hidden shadow-lg border-4 border-white">
          <img src="{{asset('img/carousel/c3.jpeg')}}" alt="Team Group" class="w-full h-full object-cover">
        </div>
      </div>

      <!-- Right Content -->
      <div class="flex-1 text-center md:text-left">
        <span class="px-3 py-1 text-sm rounded-full bg-[#F6EFE3] text-gray-700 font-medium">
        + About Company
      </span>

        <h2 class="mt-6 text-3xl md:text-4xl font-semibold text-gray-900 leading-snug">
        We are building future <br>
        Together, <span class="italic font-normal">Be with us</span>
      </h2>

         <!-- Description -->
      <p class="mt-4 text-gray-600 leading-relaxed">
        Gurus offers full range of consultancy and training for data consultation 
        from a strategic ways for business management. We help in business intelligence. 
        To compete with the competitors, you need them. We help a business to generate 
        product ideas.
      </p>

        <!-- Button -->
        <button class="mt-6 inline-flex items-center px-6 py-3 bg-[#123C32] text-white rounded-md hover:bg-[#0f2d24] transition">
          Get in Touch <span class="ml-2">↗</span>
        </button>
      </div>

      <!-- Right List -->
      <div class="flex-1 mt-8">
        <h3 class="text-gray-800 font-medium mb-3">Company Specialty —</h3>
        <ul class="space-y-2 text-gray-700">
          <li>✦ Growth Method Analysis</li>
          <li>✦ Business Management consultation</li>
          <li>✦ Team Building Leadership</li>
          <li>✦ Assessment Report Analysis</li>
          <li>✦ Growth Method Analysis</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="bg-[#123C32] flex flex-col md:flex-row px-6 py-20 md:px-20">
    <!-- Left Content -->
    <div class="text-white flex-1 flex items-center justify-center p-10">
      <div class="max-w-md relative">
        <span class="text-sm uppercase tracking-wider bg-[#1F4E43] px-3 py-1 rounded-full">Work Process</span>
        
        <h1 class="text-3xl md:text-4xl font-bold mt-6 leading-snug">
          We are building great future <br>

          Together, <em class="italic font-normal">Be with us</em>
        </h1>

        <!-- Steps -->
        <div class="mt-10 space-y-10 relative">
          <!-- Vertical Line -->
          <div class="absolute left-5 top-0 bottom-0 w-0.5 bg-gray-500"></div>

          <!-- Step 1 -->
          <div class="flex items-start space-x-4 relative">
            <div class="flex-shrink-0 relative z-10 w-10 h-10 rounded-full bg-white text-[#123C32] flex items-center justify-center font-bold">1</div>
            <div>
              <h3 class="text-lg font-semibold">Information Collection</h3>
              <p class="text-sm text-gray-300">
                Giving consultancy for every financial projection report and analysis for existing project.
              </p>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="flex items-start space-x-4 relative">
            <div class="flex-shrink-0 relative z-10 w-10 h-10 rounded-full bg-white text-[#123C32] flex items-center justify-center font-bold">2</div>
            <div>
              <h3 class="text-lg font-semibold">Projection Report Analysis</h3>
              <p class="text-sm text-gray-300">
                Giving consultancy for every financial projection report and analysis for existing project.
              </p>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="flex items-start space-x-4 relative">
            <div class="flex-shrink-0 relative z-10 w-10 h-10 rounded-full bg-white text-[#123C32] flex items-center justify-center font-bold">3</div>
            <div>
              <h3 class="text-lg font-semibold">Consultation Solution</h3>
              <p class="text-sm text-gray-300">
                Giving consultancy for every financial projection report and analysis for existing project.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Image -->
    <div class="flex-1">
      <img src="{{asset('img/carousel/c3.jpeg')}}" alt="Doctor helping patient" class="w-full h-full object-cover">
    </div>
  </section>

     <!-- Specialized Services Cards -->
  <section class="py-16 px-6 md:px-16">
    <div class="max-w-6xl mx-auto">
      <h2 class="text-3xl md:text-4xl font-bold italic text-center mb-12">Specialized Care Services</h2>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Card 1 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
          <div class="h-48 overflow-hidden">
            <img src="{{asset('img/carousel/c1.jpeg')}}" alt="Palliative Care" class="w-full h-full object-cover">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold mb-3">Palliative Care</h3>
            <p class="text-gray-700 mb-4">
              Compassionate support for patients with serious illnesses, focusing on pain management and quality of life.
            </p>
            <a href="#" class="text-purple font-semibold hover:underline">Learn More →</a>
          </div>
        </div>
        
        <!-- Card 2 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
          <div class="h-48 overflow-hidden">
            <img src="{{asset('img/carousel/c2.jpeg')}}" alt="Physiotherapy" class="w-full h-full object-cover">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold mb-3">Physiotherapy</h3>
            <p class="text-gray-700 mb-4">
              Professional mobility and rehabilitation services to help restore movement and function.
            </p>
            <a href="#" class="text-purple font-semibold hover:underline">Learn More →</a>
          </div>
        </div>
        
        <!-- Card 3 -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
          <div class="h-48 overflow-hidden">
            <img src="{{asset('img/carousel/c3.jpeg')}}" alt="Medical Equipment" class="w-full h-full object-cover">
          </div>
          <div class="p-6">
            <h3 class="text-xl font-bold mb-3">Medical Equipment</h3>
            <p class="text-gray-700 mb-4">
              Rental and support for medical equipment needed for home-based care and recovery.
            </p>
            <a href="#" class="text-purple font-semibold hover:underline">Learn More →</a>
          </div>
        </div>
      </div>
    </div>
  </section>

    <!-- Hero Section -->
  <section
  class="relative py-20 px-6 md:px-20 bg-cover bg-center flex items-center justify-center [background-image:url('/img/carousel/c3.jpeg')]">


    <!-- Overlay -->
    <div class="absolute inset-0 bg-black bg-opacity-30"></div>

    <!-- Content Wrapper -->
    <div class="relative z-10 max-w-5xl mx-auto px-6 w-full">
      <!-- Heading -->
      <h2 class="text-3xl md:text-4xl font-semibold italic text-white text-center mb-8">
        Compassionate Care for Patients, <br> Elderly & Families
      </h2>

      <!-- Form Box -->
      <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col md:flex-row">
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
  </section>




  <!-- Section -->
  <section class="py-16 px-6 md:px-20 text-center">
    <!-- Heading -->
    <h2 class="text-3xl md:text-4xl font-medium italic text-gray-800 mb-12">
      Read & gather knowledge from <br> our latest News
    </h2>

    <!-- Cards Container -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-7xl mx-auto">
      
      <!-- Card 1 -->
      <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
        <img src="{{asset('img/carousel/c3.jpeg')}}" alt="News Image" class="w-full h-56 object-cover">
        <div class="p-6 text-left">
          <div class="flex items-center justify-between text-sm text-gray-500 mb-2">
            <span>March 22, 2024</span>
          </div>
          <h3 class="font-semibold text-lg text-gray-900 mb-2">
            Advantages of Cloud Computing for Small Businesses
          </h3>
          <p class="text-sm text-gray-600 mb-4">
            As business expert I have discovered the need of cloud computing in every step.
          </p>
          <button class="w-8 h-8 flex items-center justify-center border border-gray-400 rounded-full text-gray-700 hover:bg-gray-100">+</button>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
        <img src="{{asset('img/carousel/c3.jpeg')}}" alt="News Image" class="w-full h-56 object-cover">
        <div class="p-6 text-left">
          <div class="flex items-center justify-between text-sm text-gray-500 mb-2">
            <span>March 23, 2024</span>
          </div>
          <h3 class="font-semibold text-lg text-gray-900 mb-2">
            How consultation in investment is affecting new ventures
          </h3>
          <p class="text-sm text-gray-600 mb-4">
            As business expert I have discovered the need of cloud computing in every step.
          </p>
          <button class="w-8 h-8 flex items-center justify-center border border-gray-400 rounded-full text-gray-700 hover:bg-gray-100">+</button>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
        <img src="{{asset('img/carousel/c3.jpeg')}}" alt="News Image" class="w-full h-56 object-cover">
        <div class="p-6 text-left">
          <div class="flex items-center justify-between text-sm text-gray-500 mb-2">
            <span>March 22, 2024</span>
          </div>
          <h3 class="font-semibold text-lg text-gray-900 mb-2">
            Advantages of Cloud Computing for Small Businesses
          </h3>
          <p class="text-sm text-gray-600 mb-4">
            As business expert I have discovered the need of cloud computing in every step.
          </p>
          <button class="w-8 h-8 flex items-center justify-center border border-gray-400 rounded-full text-gray-700 hover:bg-gray-100">+</button>
        </div>
      </div>

    </div>
  </section>

@endsection