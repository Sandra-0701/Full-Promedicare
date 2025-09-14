@extends('includes.inc')
@section('content')
<!-- about -->
<style>
    .bg-purple {
        background-color: #3B82F6;
    }

    .bg-dark {
        background-color: #1F2937;
    }
</style>
<!-- Hero Section -->
<section class="relative w-full h-screen flex items-center justify-center">
    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{asset('img/banner/07.jpg')}}" alt="Healthcare" class="w-full h-full object-cover">
    </div>

    <!-- Text Content -->
    <div class="relative z-10 text-center text-white px-4">
        <p class="text-lg md:text-xl mb-2 font-light">About Us – Promedicare</p>
        <h1 class="text-2xl md:text-4xl font-semibold italic">
            <span>Caring Hands, Healing Hearts</span><br>
            <span>Promedicare Home Care Services</span>
        </h1>
    </div>
</section>

<section class="py-20 px-6 md:px-20 relative">
    <!-- Main Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

        <!-- Left Side - Image -->
        <div class="relative">
            <div class="rounded-2xl overflow-hidden shadow-xl">
                <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                    alt="Healthcare Professional with Patient"
                    class="w-full h-[500px] object-cover">
            </div>
        </div>

        <!-- Right Side - Content -->
        <div class="space-y-8">

            <!-- Top Content -->
            <div class="space-y-6">
                <div>
                    <span class="text-xs uppercase tracking-[0.2em] text-bl font-semibold">
                        WHY CHOOSE US
                    </span>
                </div>

                <div>
                    <h2 class="text-4xl lg:text-5xl font-light text-gray-900 leading-tight font-cambria">
                        Compassionate care<br>
                        is always <span class="italic font-light">our priority</span>
                    </h2>
                </div>

                <div>
                    <p class="text-gray-600 text-base leading-relaxed max-w-lg font-helvetica font-medium">
                        At Promedicare, we are committed to delivering trusted healthcare solutions with empathy and
                        excellence. From personalized home nursing to specialized medical support, our focus is on
                        improving quality of life while ensuring dignity and comfort for every patient. Together, we
                        build healthier and stronger communities.
                    </p>
                </div>

                <div>
                    <button class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        View More
                        <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Cards -->
    <div class="mt-12 lg:absolute lg:bottom-0 lg:left-[50rem] lg:transform lg:-translate-x-1/2 lg:translate-y-8 w-full max-w-4xl px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Card 1 - Compassionate Care -->
            <div class="bg-tl text-white p-6 rounded-2xl relative group hover:bg-bl transition-colors duration-300 hover:shadow-lg">
                <div class="space-y-4">
                    <div>
                        <i class="fas fa-hand-holding-medical text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-1">Compassionate Care</h3>
                        <p class="text-sm text-white/90 leading-relaxed">
                            Personalized nursing and medical support focused on patient dignity and comfort.
                        </p>
                    </div>
                </div>
                <div class="absolute bottom-5 right-5">
                    <i class="fas fa-external-link-alt text-sm opacity-80"></i>
                </div>
            </div>

            <!-- Card 2 - Skilled Professionals -->
            <div class="bg-tl text-white p-6 rounded-2xl relative group hover:bg-bl transition-colors duration-300 hover:shadow-lg">
                <div class="space-y-4">
                    <div>
                        <i class="fas fa-user-nurse text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-1">Skilled Professionals</h3>
                        <p class="text-sm text-white/90 leading-relaxed">
                            A team of trained nurses and caregivers delivering trusted healthcare services.
                        </p>
                    </div>
                </div>
                <div class="absolute bottom-5 right-5">
                    <i class="fas fa-external-link-alt text-sm opacity-80"></i>
                </div>
            </div>

            <!-- Card 3 - Reliable Support -->
            <div class="bg-tl text-white p-6 rounded-2xl relative group hover:bg-bl transition-colors duration-300 hover:shadow-lg">
                <div class="space-y-4">
                    <div>
                        <i class="fas fa-stethoscope text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-1">Reliable Support</h3>
                        <p class="text-sm text-white/90 leading-relaxed">
                            Always available to provide medical assistance and ensure continuous patient care.
                        </p>
                    </div>
                </div>
                <div class="absolute bottom-5 right-5">
                    <i class="fas fa-external-link-alt text-sm opacity-80"></i>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-20 px-6 md:px-20 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">

    <!-- Text Content -->
    <div>
        <h2 class="text-2xl md:text-3xl font-bold italic mb-4">
            Bringing Hospital-quality Care To Your Doorstep
        </h2>
        <p class="text-gray-800 leading-relaxed">
            At Promedicare, we believe healthcare is not just about treatment—it’s about
            compassion, trust, and personal care. We are a dedicated home nursing and
            healthcare service provider, committed to delivering professional, reliable,
            and affordable medical support right where you need it most—in the comfort of your home.
            Our team of qualified nurses, caregivers, and healthcare professionals ensures
            personalized attention for every patient, focusing on their physical, emotional,
            and mental well-being. Whether it’s elderly care, post-surgery recovery, chronic illness support,
            or specialized nursing, we provide solutions tailored to meet individual needs with a human touch.
        </p>
    </div>

    <!-- Image -->
    <div class="flex justify-center md:justify-end">
        <img src="{{asset('img/carousel/c4.jpeg')}}" alt="Home Nursing Care" class="rounded-lg shadow-lg w-full">
    </div>

</section>
<!-- Leadership Section -->
<section class="py-12 px-6 md:px-20">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-bold italic mb-3">Leadership Team</h2>
        <p class="max-w-2xl mx-auto text-gray-700">
            Our leadership team brings together expertise, compassion, and vision to shape quality healthcare at home.
            They are committed to building trust, ensuring safety, and delivering personalized care to every family we serve.
        </p>
    </div>

    <!-- Team Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">

        <!-- Card 1 -->
        <div class="relative">
            <img src="{{asset('img/medical/med1.jpg')}}" alt="Jason Armstrong" class="w-full h-96 object-cover rounded-md">
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-white px-4 py-2 rounded-md shadow-md text-center">
                <h3 class="font-semibold">Jason Armstrong</h3>
                <p class="text-sm text-gray-600">Head Of Operation</p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="relative">
            <img src="{{asset('img/medical/med2.jpg')}}" alt="Arnold Maxwell" class="w-full h-96 object-cover rounded-md">
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-white px-4 py-2 rounded-md shadow-md text-center">
                <h3 class="font-semibold">Arnold Maxwell</h3>
                <p class="text-sm text-gray-600">Chief Financial Officer</p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="relative">
            <img src="{{asset('img/medical/med3.jpg')}}" alt="Ashley Graham" class="w-full h-96 object-cover rounded-md">
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-white px-4 py-2 rounded-md shadow-md text-center">
                <h3 class="font-semibold">Ashley Graham</h3>
                <p class="text-sm text-gray-600">Chief Business Analyst</p>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="relative">
            <img src="{{asset('img/medical/med4.jpg')}}" alt="Jason Armstrong" class="w-full h-96 object-cover rounded-md">
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-white px-4 py-2 rounded-md shadow-md text-center">
                <h3 class="font-semibold">Jason Armstrong</h3>
                <p class="text-sm text-gray-600">Head Of Operation</p>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="relative">
            <img src="{{asset('img/medical/med5.jpg')}}" alt="Arnold Maxwell" class="w-full h-96 object-cover rounded-md">
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-white px-4 py-2 rounded-md shadow-md text-center">
                <h3 class="font-semibold">Arnold Maxwell</h3>
                <p class="text-sm text-gray-600">Chief Financial Officer</p>
            </div>
        </div>

        <!-- Card 6 -->
        <div class="relative">
            <img src="{{asset('img/medical/med6.jpg')}}" alt="Ashley Graham" class="w-full h-96 object-cover rounded-md">
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 bg-white px-4 py-2 rounded-md shadow-md text-center">
                <h3 class="font-semibold">Ashley Graham</h3>
                <p class="text-sm text-gray-600">Chief Business Analyst</p>
            </div>
        </div>

    </div>
</section>

<section class="px-6 py-12 lg:px-24">
    <div class="items-center">
        <div class="min-h-screen flex items-center justify-center bg-[#fff9e6]">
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
        </div>


</section>

@endsection