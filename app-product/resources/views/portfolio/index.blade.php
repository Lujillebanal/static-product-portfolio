@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - Portfolio')

@section('content')

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <section id="home">
            <img src="{{ $portfolio['profile_image'] }}" alt="{{ $portfolio['name'] }}" class="profile-img">

            <h1 class="display-4 mb-3">{{ $portfolio['name'] }}</h1>
            <h3 class="mb-4">{{ $portfolio['title'] }}</h3>
            <p class="lead mb-4">{{ $portfolio['bio'] }}</p>
        </section>
    </div>
</section>

<!-- About Section -->
<section id="about" class="section">
    <div class="container">
        <h2 class="section-title">About</h2>
        <p>The Xiaomi 15T Pro is a flagship smartphone that combines premium camera technology with a powerful processor and a large battery. It features a 6.83-inch AMOLED display with a 144Hz refresh rate, a triple rear camera setup, and a 32MP selfie camera. The device is powered by a MediaTek Dimensity 9400+ chipset, runs on Android 15 OS, and is equipped with Xiaomi HyperOS 2 software. It offers up to 512GB of storage, 12GB of RAM, and supports 90W fast charging and 50W wireless charging. The Xiaomi 15T Pro is available in multiple color options and is designed to provide a premium experience at an accessible price point.</p>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="section bg-light">
    <div class="container">
        <h2 class="section-title">Testimonials</h2>

        <div class="row">
            <div class="col-md-4">
                <div class="testimonial-card p-3 shadow rounded">
                    <p>"{{ $portfolio['name'] }} is an outstanding developer. The project exceeded our expectations in both quality and delivery time."</p>
                    <h6 class="mt-3">– James D., Client</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card p-3 shadow rounded">
                    <p>"Professional, creative, and reliable. I highly recommend working with {{ $portfolio['name'] }}."</p>
                    <h6 class="mt-3">– Maria S., Team Lead</h6>
                </div>
            </div>

            <div class="col-md-4">
                <div class="testimonial-card p-3 shadow rounded">
                    <p>"Working with {{ $portfolio['name'] }} was a pleasure. Always delivers high-quality work on time."</p>
                    <h6 class="mt-3">– Denver A., Colleague</h6>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Contact Section -->
<section id="contact" class="section">
    <div class="container">
        <h2 class="section-title">Contact</h2>

        <p>If you’d like to collaborate, feel free to reach out using the form below or through my social links.</p>

        <div class="row">
            <div class="col-md-6">
                <ul class="list-unstyled">
                    <li><strong>Email:</strong> {{ $portfolio['email'] }}</li>
                    <li><strong>Phone:</strong> {{ $portfolio['phone'] }}</li>
                    <li><strong>Location:</strong> Manila, Philippines</li>
                </ul>
            </div>

            <div class="col-md-6">
                <form action="#" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                    </div>
                    <div class="form-group mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group mb-3">
                        <textarea class="form-control" name="message" rows="4" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
