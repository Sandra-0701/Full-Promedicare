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
        <p class="text-lg md:text-xl mb-2 font-light">Our News – Promedicare</p>
        <h1 class="text-2xl md:text-4xl font-semibold italic">
            <span>The Rising Importance of Home Care</span><br>
            <span>Nursing in Modern Healthcare</span>
        </h1>
    </div>
</section>

<!-- Section Header -->
<section class="max-w-6xl mx-auto py-16 px-6">
    <div class="text-center mb-12">
        <span class="uppercase tracking-wide text-sm text-gray-500">Latest News</span>
        <h2 class="text-2xl md:text-3xl font-semibold text-gray-900 mt-2">
            Read & gather knowledge <br>
            from our <span class="italic font-medium">latest News</span>
        </h2>
    </div>

    <!-- News Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- Card 1 -->
        <div class="bg-white shadow-sm rounded-md overflow-hidden flex flex-col md:flex-row">
            <img src="{{asset('img/carousel/c3.jpeg')}}" alt="News" class="w-full md:w-1/2 h-48 md:h-auto object-cover">
            <div class="p-6 flex flex-col justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-2">— March 27, 2024</p>
                    <h3 class="text-lg font-semibold text-gray-900">The Benefits of Cloud Computing for Businesses</h3>
                    <p class="text-gray-600 text-sm mt-2">
                        As business expert I have discovered the need of cloud computing in every step.
                    </p>
                </div>
                <button class="mt-4 w-8 h-8 flex items-center justify-center border border-gray-400 rounded-full hover:bg-gray-100">
                    +
                </button>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white shadow-sm rounded-md overflow-hidden flex flex-col md:flex-row">
            <img src="{{asset('img/carousel/c3.jpeg')}}" alt="News" class="w-full md:w-1/2 h-48 md:h-auto object-cover">
            <div class="p-6 flex flex-col justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-2">— March 22, 2024</p>
                    <h3 class="text-lg font-semibold text-gray-900">Comprehensive Training Guide for New Employees</h3>
                    <p class="text-gray-600 text-sm mt-2">
                        As business expert I have discovered the need of cloud computing in every step.
                    </p>
                </div>
                <button class="mt-4 w-8 h-8 flex items-center justify-center border border-gray-400 rounded-full hover:bg-gray-100">
                    +
                </button>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white shadow-sm rounded-md overflow-hidden flex flex-col md:flex-row">
            <img src="{{asset('img/carousel/c3.jpeg')}}" alt="News" class="w-full md:w-1/2 h-48 md:h-auto object-cover">
            <div class="p-6 flex flex-col justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-2">— March 22, 2024</p>
                    <h3 class="text-lg font-semibold text-gray-900">Financial Advisory Services’ Benefits for Startups</h3>
                    <p class="text-gray-600 text-sm mt-2">
                        As business expert I have discovered the need of cloud computing in every step.
                    </p>
                </div>
                <button class="mt-4 w-8 h-8 flex items-center justify-center border border-gray-400 rounded-full hover:bg-gray-100">
                    +
                </button>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white shadow-sm rounded-md overflow-hidden flex flex-col md:flex-row">
            <img src="{{asset('img/carousel/c3.jpeg')}}" alt="News" class="w-full md:w-1/2 h-48 md:h-auto object-cover">
            <div class="p-6 flex flex-col justify-between">
                <div>
                    <p class="text-sm text-gray-500 mb-2">— March 22, 2024</p>
                    <h3 class="text-lg font-semibold text-gray-900">The style of management by Gen Z CEO in year 2024</h3>
                    <p class="text-gray-600 text-sm mt-2">
                        As business expert I have discovered the need of cloud computing in every step.
                    </p>
                </div>
                <button class="mt-4 w-8 h-8 flex items-center justify-center border border-gray-400 rounded-full hover:bg-gray-100">
                    +
                </button>
            </div>
        </div>

    </div>
</section>


<section class="bg-teal-600 px-6 py-16 lg:px-24 flex items-center justify-center">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-0 w-full max-w-5xl shadow-lg rounded-2xl overflow-hidden">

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
</section>

@endsection