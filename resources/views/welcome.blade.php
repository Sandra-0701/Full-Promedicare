@extends('includes.inc')
@section('content')
<style type="text/css">
  .carousel-container {
    position: relative;
    height: 40rem;
    overflow: hidden;
  }

  .carousel-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 1.5s ease;
  }

  .carousel-slide.active {
    opacity: 1;
  }

  .carousel-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
</style>
<style>
  .testimonial-card {
    transition: transform 0.3s ease, opacity 0.3s ease;
  }

  .testimonial-card:hover {
    transform: translateY(-5px);
  }

  .active-testimonial {
    opacity: 1;
    transform: translateX(0);
  }

  .hidden-testimonial {
    opacity: 0;
    height: 0;
    overflow: hidden;
    position: absolute;
  }

  .swiper {
    width: 100%;
    padding: 20px 0;
  }

  .swiper-slide {
    width: auto;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* Ensure equal height for all images */
  .slide-image {
    height: 280px;
    width: 100%;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  /* Custom pagination styling */
  .swiper-pagination {
    position: relative !important;
    margin-top: 20px;
  }

  .swiper-pagination-bullet {
    background: #d1d5db;
    opacity: 1;
    margin: 0 4px;
    width: 10px;
    height: 10px;
  }

  .swiper-pagination-bullet-active {
    background: #6b7280;
  }

  /* Fix for mobile view */
  @media (max-width: 640px) {


    .slide-image {
      height: 220px;
    }
  }
</style>
<section class="relative w-full">
  <!-- Carousel Container -->
  <div class="carousel-container">
    <!-- Slide 1 -->
    <div class="carousel-slide active">
      <img src="{{asset('img/banner/01.jpg')}}"
        alt="Nurse with elderly patient"
        class="carousel-image">
    </div>

    <!-- Slide 2 -->
    <div class="carousel-slide">
      <img src="{{asset('img/banner/02.jpg')}}"
        alt="Senior couple walking with nurse"
        class="carousel-image">
    </div>
  </div>

  <!-- Text Content -->
  <div class="absolute inset-0 z-10 flex items-center px-6 sm:px-12 lg:px-24">
    <div class="max-w-4xl text-white">
      <h1 class="text-5xl md:text-5xl italic font-cambria font-semibold leading-snug">
        Where Compassion Meets <br>
        <span class="font-bold">Clinical Expertise</span>
      </h1>
      <p class="mt-4 text-lg md:text-xl font-helvetica text-gray-200">
        Personalized nursing services for your loved ones.
      </p>
    </div>
  </div>
</section>

<section class="px-6 py-16 lg:px-24">
  <div class="items-center">

    <!-- Left Content -->
    <div>
      <h2 class="text-4xl font-cambria italic text-center font-semibold text-gray-900">
        Compassionate Care, Right <br> at Your Home
      </h2>
      <p class="mt-6 font-helvetica text-gray-800 text-center leading-relaxed text-lg">
        Promedicare is a trusted home care nursing company dedicated to delivering compassionate,
        professional, and personalized healthcare services in the comfort of your home. We believe
        that healing begins at home, and our mission is to support individuals and families with
        high-quality nursing care that promotes independence, dignity, and well-being.
      </p>
    </div>
  </div>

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

<section class="px-6 py-16 lg:px-24  bg-tl">
  <!-- Heading -->
  <h2 class="text-4xl font-semibold text-center font-cambria text-white italic mb-4">Core Values</h2>
  <p class="max-w-3xl mx-auto text-white text-center font-helvetica text-lg leading-relaxed mb-12">
    We care for every patient with empathy and warmth, treating them like our own family.
    We deliver top-quality nursing services with professionalism and attention to detail.
    We build trust by being honest, transparent, and ethical in all that we do.
  </p>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl px-6 mt-4 mx-auto font-helvetica">

    <!-- Card 1 -->
    <div class="bg-wt p-6 rounded-lg shadow hover:shadow-lg transition">
      <div class="text-rd text-4xl mb-4">
        <!-- Icon -->
        <i class="fas fa-user-nurse"></i>
      </div>
      <h3 class="text-lg font-semibold mb-2">Health Assistance</h3>
      <p class="text-gray-600 mb-6 text-sm">
        Stay hydrated and nutritious foods regularly and mental support
      </p>
      <button class="w-10 h-10 flex items-center justify-center border border-gray-400 rounded-full hover:bg-red-500 hover:text-white transition">
        <i class="fas fa-arrow-right"></i>
      </button>
    </div>

    <!-- Card 2 -->
    <div class="bg-wt p-6 rounded-lg shadow hover:shadow-lg transition">
      <div class="text-rd text-4xl mb-4">
        <!-- Icon -->
        <i class="fas fa-heart"></i>
      </div>
      <h3 class="text-lg font-semibold mb-2">Home Care</h3>
      <p class="text-gray-600 mb-6 text-sm">
        Stay hydrated and nutritious foods regularly and mental support
      </p>
      <button class="w-10 h-10 flex items-center justify-center border border-gray-400 rounded-full hover:bg-red-500 hover:text-white transition">
        <i class="fas fa-arrow-right"></i>
      </button>
    </div>

    <!-- Card 3 -->
    <div class="bg-wt p-6 rounded-lg shadow hover:shadow-lg transition">
      <div class="text-rd text-4xl mb-4">
        <!-- Icon -->
        <i class="fas fa-shield-alt"></i>
      </div>
      <h3 class="text-lg font-semibold mb-2">Health Guarantee</h3>
      <p class="text-gray-600 mb-6 text-sm">
        Stay hydrated and nutritious foods regularly and mental support
      </p>
      <button class="w-10 h-10 flex items-center justify-center border border-gray-400 rounded-full hover:bg-red-500 hover:text-white transition">
        <i class="fas fa-arrow-right"></i>
      </button>
    </div>

  </div>
</section>

<!-- Section -->
<section class="px-6 py-16 lg:px-24">
  <!-- Text -->
  <div class="text-center max-w-3xl mx-auto mb-12">
    <h2 class="text-3xl md:text-4xl font-cambria italic font-semibold text-gray-900">
      Moments of Care & Compassion
    </h2>
    <p class="mt-4 text-gray-800 leading-relaxed font-helvetica text-lg">
      At Promedicare, our team is the backbone of compassionate home care. <br>
      Each nurse and caregiver is trained, experienced, and truly dedicated to your well-being. <br>
      Together, we bring professional healthcare to your doorstep — with a human touch.
    </p>
  </div>

  <!-- Carousel Wrapper -->
  <div class="relative max-w-6xl mx-auto">
    <!-- Gradient Fades -->


    <!-- Swiper -->
    <div class="swiper mySwiper">
      <div class="swiper-wrapper">
        <!-- Slide 1 -->
        <div class="swiper-slide">
          <div class="w-[320px] md:w-[380px]">
            <img src="{{asset('img/carousel/c1.jpeg')}}" alt="Care moment 1" class="slide-image">
          </div>
        </div>
        <!-- Slide 2 -->
        <div class="swiper-slide">
          <div class="w-[320px] md:w-[380px]">
            <img src="{{asset('img/carousel/c1.jpeg')}}" alt="Care moment 2" class="slide-image">
          </div>
        </div>
        <!-- Slide 3 -->
        <div class="swiper-slide">
          <div class="w-[320px] md:w-[380px]">
            <img src="{{asset('img/carousel/c1.jpeg')}}" alt="Care moment 3" class="slide-image">
          </div>
        </div>
        <!-- Slide 4 -->
        <div class="swiper-slide">
          <div class="w-[320px] md:w-[380px]">
            <img src="{{asset('img/carousel/c1.jpeg')}}" alt="Care moment 4" class="slide-image">
          </div>
        </div>
        <!-- Slide 5 -->
        <div class="swiper-slide">
          <div class="w-[320px] md:w-[380px]">
            <img src="{{asset('img/carousel/c1.jpeg')}}" alt="Care moment 5" class="slide-image">
          </div>
        </div>
        <!-- Slide 6 -->
        <div class="swiper-slide">
          <div class="w-[320px] md:w-[380px]">
            <img src="{{asset('img/carousel/c1.jpeg')}}" alt="Care moment 6" class="slide-image">
          </div>
        </div>
        <!-- Slide 7 -->
        <div class="swiper-slide">
          <div class="w-[320px] md:w-[380px]">
            <img src="{{asset('img/carousel/c1.jpeg')}}" alt="Care moment 7" class="slide-image">
          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div class="swiper-pagination mt-8"></div>
    </div>
  </div>
</section>


<!-- Features Section -->
<section class="px-6 py-20 lg:px-24 bg-[#009688] font-helvetica">
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

    <!-- Card 1 -->
    <div class="bg-white rounded-lg shadow p-8 flex flex-col items-center text-center min-h-[220px]">
      <i class="fas fa-heartbeat text-bl text-4xl mb-4"></i>
      <h3 class="text-gray-800 font-semibold">Medical Advices &<br> Check Ups</h3>
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-lg shadow p-8 flex flex-col items-center text-center min-h-[220px]">
      <i class="fas fa-user-md text-bl text-4xl mb-4"></i>
      <h3 class="text-gray-800 font-semibold">Trusted Medical <br> Treatment</h3>
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-lg shadow p-8 flex flex-col items-center text-center min-h-[220px]">
      <i class="fas fa-ambulance text-bl text-4xl mb-4"></i>
      <h3 class="text-gray-800 font-semibold">Emergency Help <br> Available 24/7</h3>
    </div>

    <!-- Card 4 -->
    <div class="bg-white rounded-lg shadow p-8 flex flex-col items-center text-center min-h-[220px]">
      <i class="fas fa-microscope text-bl text-4xl mb-4"></i>
      <h3 class="text-gray-800 font-semibold">Medical Research <br> Professionals</h3>
    </div>

    <!-- Card 5 -->
    <div class="bg-white rounded-lg shadow p-8 flex flex-col items-center text-center min-h-[220px]">
      <i class="fas fa-stethoscope text-bl text-4xl mb-4"></i>
      <h3 class="text-gray-800 font-semibold">Only Qualified <br> Doctors</h3>
    </div>

    <!-- Card 6 -->
    <div class="bg-white rounded-lg shadow p-8 flex flex-col items-center text-center min-h-[220px]">
      <i class="fas fa-hospital text-bl text-4xl mb-4"></i>
      <h3 class="text-gray-800 font-semibold">Cutting Edge <br> Facility</h3>
    </div>

    <!-- Card 7 -->
    <div class="bg-white rounded-lg shadow p-8 flex flex-col items-center text-center min-h-[220px]">
      <i class="fas fa-hand-holding-usd text-bl text-4xl mb-4"></i>
      <h3 class="text-gray-800 font-semibold">Affordable Prices For <br> All Patients</h3>
    </div>

    <!-- Card 8 -->
    <div class="bg-white rounded-lg shadow p-8 flex flex-col items-center text-center min-h-[220px]">
      <i class="fas fa-user-nurse text-bl text-4xl mb-4"></i>
      <h3 class="text-gray-800 font-semibold">Quality Care For <br> Every Patient</h3>
    </div>

  </div>
</section>

<!-- Meet Our Team Section -->
<section class="px-6 py-16 lg:px-24 bg-[#08365c] text-white">
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

    <!-- Left Content -->
    <div>
      <h2 class="text-3xl md:text-4xl font-cambria italic mb-4">Meet Our Team</h2>
      <div class="h-[2px] bg-white mb-6 w-24"></div>
      <p class="leading-relaxed text-gray-200 mb-6 font-helvetica text-lg">
        At Promedicare, we believe great care starts with great people.
        Our team is made up of highly skilled nurses, caregivers, and healthcare professionals with years of experience.
        Each member is dedicated to delivering compassionate, reliable, and patient-centered care. We work together to ensure comfort, safety, and dignity for every individual we serve.
        With Promedicare, you’re not just receiving care you’re gaining a family that truly cares.
      </p>
    </div>

    <!-- Right Image -->
    <div>
      <img src="{{asset('img/team/team.jpg')}}" alt="Our Team" class="rounded-2xl shadow-lg w-full object-cover">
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

<section class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 gap-12 items-center">

  <!-- Image -->
  <div class="flex justify-center relative">
    <img src="{{asset('img/carousel/c9.jpeg')}}"
      alt="Customer"
      class="rounded-xl shadow-lg object-cover w-full h-[400px] md:h-[500px]">
  </div>

  <!-- Testimonial Content -->
  <div class="relative">
    <p class="text-sm uppercase tracking-wider text-bl font-medium mb-2">
      <i class="fas fa-quote-left text-bl mr-2"></i>Testimonials
    </p>
    <h2 class="text-3xl md:text-4xl font-cambria font-bold text-gray-800 mb-3">What Our Customers Say</h2>
    <p class="text-gray-600 font-medium mb-6 font-helvetica">
      <i class="fas fa-trophy text-bl mr-2"></i>More than 95% customer satisfaction is our success.
    </p>

    <!-- Testimonial Carousel -->
    <div class="testimonial-container relative h-64 overflow-hidden font-helvetica">
      <!-- Testimonial 1 (Active) -->
      <div class="testimonial-card active-testimonial bg-white p-6 rounded-xl shadow-md">
        <p class="text-gray-700 leading-relaxed mb-4">
          <i class="fas fa-quote-left text-bl mr-2"></i>
          Giles and his team at Herington Business Consulting have been absolutely great to work with
          and they definitely have gone above and beyond for us by streamlining all of our accounts
          so that we can focus on growing our business.
          <i class="fas fa-quote-right text-bl ml-2"></i>
        </p>
        <div class="flex items-center gap-4">
          <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Author"
            class="w-12 h-12 rounded-full object-cover shadow-md">
          <div>
            <h4 class="font-semibold text-gray-800">Heather Smith</h4>
            <p class="text-sm text-gray-500">Director, Radcarl Energy Pty Ltd.</p>
            <p class="text-bl mt-1">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </p>
          </div>
        </div>
      </div>

      <!-- Testimonial 2 -->
      <div class="testimonial-card hidden-testimonial bg-white p-6 rounded-xl shadow-md">
        <p class="text-gray-700 leading-relaxed mb-4">
          <i class="fas fa-quote-left text-bl mr-2"></i>
          The team delivered exceptional results for our company. Their attention to detail and
          professional approach helped us overcome significant financial challenges. Highly recommended!
          <i class="fas fa-quote-right text-bl ml-2"></i>
        </p>
        <div class="flex items-center gap-4">
          <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Author"
            class="w-12 h-12 rounded-full object-cover shadow-md">
          <div>
            <h4 class="font-semibold text-gray-800">Michael Johnson</h4>
            <p class="text-sm text-gray-500">CEO, TechSolutions Inc.</p>
            <p class="text-bl mt-1">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star-half-alt"></i>
            </p>
          </div>
        </div>
      </div>

      <!-- Testimonial 3 -->
      <div class="testimonial-card hidden-testimonial bg-white p-6 rounded-xl shadow-md">
        <p class="text-gray-700 leading-relaxed mb-4">
          <i class="fas fa-quote-left text-bl mr-2"></i>
          Working with this consulting firm transformed our business operations. Their innovative
          solutions and dedicated support have been invaluable to our growth and success in the market.
          <i class="fas fa-quote-right text-bl ml-2"></i>
        </p>
        <div class="flex items-center gap-4">
          <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Author"
            class="w-12 h-12 rounded-full object-cover shadow-md">
          <div>
            <h4 class="font-semibold text-gray-800">Sarah Williams</h4>
            <p class="text-sm text-gray-500">Marketing Director, Nova Enterprises</p>
            <p class="text-bl mt-1">
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
              <i class="fas fa-star"></i>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation Arrows & Indicators -->
    <div class="flex justify-between items-center mt-8">
      <div class="flex gap-2">
        <button class="w-3 h-3 rounded-full bg-bl testimonial-indicator" data-index="0"></button>
        <button class="w-3 h-3 rounded-full bg-bl testimonial-indicator" data-index="1"></button>
        <button class="w-3 h-3 rounded-full bg-bl testimonial-indicator" data-index="2"></button>
      </div>
      
    </div>
  </div>

</section>



<script>
  document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.carousel-slide');
    let currentSlide = 0;

    function nextSlide() {
      // Remove active class from current slide
      slides[currentSlide].classList.remove('active');

      // Calculate next slide index
      currentSlide = (currentSlide + 1) % slides.length;

      // Add active class to next slide
      slides[currentSlide].classList.add('active');
    }

    // Change slide every 5 seconds
    setInterval(nextSlide, 5000);
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const testimonials = document.querySelectorAll('.testimonial-card');
    const indicators = document.querySelectorAll('.testimonial-indicator');
    let currentIndex = 0;

    function showTestimonial(index) {
      // Hide all testimonials
      testimonials.forEach(testimonial => {
        testimonial.classList.remove('active-testimonial');
        testimonial.classList.add('hidden-testimonial');
      });

      // Show selected testimonial
      testimonials[index].classList.remove('hidden-testimonial');
      testimonials[index].classList.add('active-testimonial');

      // Update indicators
      indicators.forEach((indicator, i) => {
        if (i === index) {
          indicator.classList.remove('bg-blue-300');
          indicator.classList.add('bg-blue-500');
        } else {
          indicator.classList.remove('bg-blue-500');
          indicator.classList.add('bg-blue-300');
        }
      });

      currentIndex = index;
    }

    // Navigation functions
    function nextTestimonial() {
      let nextIndex = (currentIndex + 1) % testimonials.length;
      showTestimonial(nextIndex);
    }

    function prevTestimonial() {
      let prevIndex = (currentIndex - 1 + testimonials.length) % testimonials.length;
      showTestimonial(prevIndex);
    }

  
    indicators.forEach(indicator => {
      indicator.addEventListener('click', function() {
        showTestimonial(parseInt(this.getAttribute('data-index')));
      });
    });

    // Auto-rotate testimonials (optional)
    setInterval(nextTestimonial, 5000);
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const swiper = new Swiper(".mySwiper", {
      slidesPerView: 'auto',
      spaceBetween: 20,
      centeredSlides: true,
      loop: true,
      autoplay: {
        delay: 3500,
        disableOnInteraction: false,
      },
      breakpoints: {
        320: {
          spaceBetween: 15,
        },
        640: {
          spaceBetween: 16,
        },
        768: {
          spaceBetween: 18,
        },
        1024: {
          spaceBetween: 20,
        },
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });
  });
</script>
@endsection