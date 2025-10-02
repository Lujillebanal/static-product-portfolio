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

    </div>

</section>

<!-- About Section -->

<section id="about" class="section">

    <div class="container">
        <section id="about">
        <h2 class="section-title">About</h2>

        <p>The Xiaomi 15T Pro is a flagship smartphone that combines premium camera technology with a powerful processor and a large battery. It features a 6.83-inch AMOLED display with a 144Hz refresh rate, a triple rear camera setup, and a 32MP selfie camera. The device is powered by a MediaTek Dimensity 9400+ chipset, runs on Android 15 OS, and is equipped with Xiaomi HyperOS 2 software. It offers up to 512GB of storage, 12GB of RAM, and supports 90W fast charging and 50W wireless charging. The Xiaomi 15T Pro is available in multiple color options and is designed to provide a premium experience at an accessible price point</p>

    </div>

</section>

<!-- Projects Section -->

<section id="projects" class="section bg-light">

    <div class="container">
        <section id="testimonials">
        <h2 class="section-title">Testimonials</h2>

        <!-- Projects content -->

    </div>

</section>

<!-- Contact Section -->

<section id="contact" class="section">

    <div class="container">
        <section id="contact">
        <h2 class="section-title">Contact</h2>

        <!-- Contact content -->

    </div>

</section>

@endsection