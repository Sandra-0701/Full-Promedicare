@extends('admin.layouts.app')
@section('content')

</head>
<div class="bg-gray-100 font-sans">
    <div class="container mx-auto ">
        <h1 class="text-3xl font-bold text-bl mb-8 text-center">Home Page Sections Management</h1>

        <!-- Section Navigation -->
        <div class="flex flex-wrap justify-center mb-8 gap-2">
            <button class="section-btn active px-4 py-2 bg-tl text-white rounded-lg" data-section="banner">Banner</button>
            <button class="section-btn px-4 py-2 bg-gray-300 rounded-lg" data-section="core-values">Core Values</button>
            <button class="section-btn px-4 py-2 bg-gray-300 rounded-lg" data-section="moment-care">Moment of Care</button>
            <button class="section-btn px-4 py-2 bg-gray-300 rounded-lg" data-section="features">Features</button>
            <button class="section-btn px-4 py-2 bg-gray-300 rounded-lg" data-section="team">Our Team</button>
            <button class="section-btn px-4 py-2 bg-gray-300 rounded-lg" data-section="map">Map</button>
            <button class="section-btn px-4 py-2 bg-gray-300 rounded-lg" data-section="testimonials">Testimonials</button>
        </div>

        <!-- Include Section Contents -->
        @include('admin.home.banner')
        @include('admin.home.core-values')
    </div>
</div>

@endsection