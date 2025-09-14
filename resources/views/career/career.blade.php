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
        <p class="text-lg md:text-xl mb-2 font-light">Careers – Promedicare</p>
        <h1 class="text-2xl md:text-4xl font-semibold italic">
            <span>Join Our Team of Healthcare</span><br>
            <span>Professionals at Promedicare</span>
        </h1>
    </div>
</section>

<section class="bg-white px-6 py-16 lg:px-24 font-sans">
    <div class="container mx-auto py-12 px-6">
        <!-- Heading -->
        <h1 class="text-3xl font-serif font-bold text-center mb-12 text-black">Current Openings - Promedicare</h1>

        <!-- Grid Section -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            <!-- Job Card -->
            <div class="p-6 border border-gray-200 rounded-lg shadow hover:shadow-lg transition">
                <h2 class="font-semibold text-lg mb-2 text-black">Registered Nurse</h2>
                <p class="text-sm text-gray-700">Provide patient care and support in hospital/clinic settings.</p>
                <p class="text-sm text-gray-700">Contract</p>
                <p class="text-sm text-gray-700">Doha</p>
                <p class="text-sm text-gray-700">2 Years</p>
                <a href="#" class="text-red-600 text-sm font-medium mt-3 inline-block">More Details →</a>
            </div>

            <!-- Job Card -->
            <div class="p-6 border border-gray-200 rounded-lg shadow hover:shadow-lg transition">
                <h2 class="font-semibold text-lg mb-2 text-black">General Practitioner (Doctor)</h2>
                <p class="text-sm text-gray-700">Examine, diagnose and treat patients at Promedicare clinics.</p>
                <p class="text-sm text-gray-700">Full Time</p>
                <p class="text-sm text-gray-700">Qatar</p>
                <p class="text-sm text-gray-700">Permanent</p>
                <a href="#" class="text-red-600 text-sm font-medium mt-3 inline-block">More Details →</a>
            </div>

            <!-- Job Card -->
            <div class="p-6 border border-gray-200 rounded-lg shadow hover:shadow-lg transition">
                <h2 class="font-semibold text-lg mb-2 text-black">Pharmacist</h2>
                <p class="text-sm text-gray-700">Dispense medications and advise patients on prescriptions.</p>
                <p class="text-sm text-gray-700">Contract</p>
                <p class="text-sm text-gray-700">Doha</p>
                <p class="text-sm text-gray-700">3 Years</p>
                <a href="#" class="text-red-600 text-sm font-medium mt-3 inline-block">More Details →</a>
            </div>

            <!-- Job Card -->
            <div class="p-6 border border-gray-200 rounded-lg shadow hover:shadow-lg transition">
                <h2 class="font-semibold text-lg mb-2 text-black">Medical Laboratory Technician</h2>
                <p class="text-sm text-gray-700">Perform diagnostic tests and support doctors in patient analysis.</p>
                <p class="text-sm text-gray-700">Contract</p>
                <p class="text-sm text-gray-700">Doha</p>
                <p class="text-sm text-gray-700">2 Years</p>
                <a href="#" class="text-red-600 text-sm font-medium mt-3 inline-block">More Details →</a>
            </div>

            <!-- Job Card -->
            <div class="p-6 border border-gray-200 rounded-lg shadow hover:shadow-lg transition">
                <h2 class="font-semibold text-lg mb-2 text-black">Radiologist</h2>
                <p class="text-sm text-gray-700">Interpret medical imaging and support patient treatment plans.</p>
                <p class="text-sm text-gray-700">Full Time</p>
                <p class="text-sm text-gray-700">Qatar</p>
                <p class="text-sm text-gray-700">Permanent</p>
                <a href="#" class="text-red-600 text-sm font-medium mt-3 inline-block">More Details →</a>
            </div>

            <!-- Job Card -->
            <div class="p-6 border border-gray-200 rounded-lg shadow hover:shadow-lg transition">
                <h2 class="font-semibold text-lg mb-2 text-black">Paramedic</h2>
                <p class="text-sm text-gray-700">Provide emergency care and first aid in ambulance services.</p>
                <p class="text-sm text-gray-700">Contract</p>
                <p class="text-sm text-gray-700">Qatar</p>
                <p class="text-sm text-gray-700">3 Years</p>
                <a href="#" class="text-red-600 text-sm font-medium mt-3 inline-block">More Details →</a>
            </div>

        </div>
    </div>
</section>


<section class="bg-white px-6 py-16 lg:px-24 flex items-center justify-center">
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