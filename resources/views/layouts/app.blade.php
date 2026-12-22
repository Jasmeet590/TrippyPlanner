<!doctype html>
<html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'Trippy Planner — Custom Bali Trips')</title>
<meta name="description" content="Trippy Planner plans your Bali trip your way: custom itineraries, transparent pricing and real support on the ground.">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;800&family=Inter:wght@400;600&display=swap" rel="stylesheet">
<script type="application/ld+json">{"@context":"https://schema.org","@type":"TravelAgency","name":"Trippy Planner","description":"Customized Bali trips"}</script>
<link rel="stylesheet" href="{{ asset('css/app.css') }}"></head><body>
<div id="bar"></div><div id="stamp"><span></span></div><div id="cur"></div>
<nav aria-label="Main"><a href="{{ route('home') }}" style="text-decoration:none;color:#fff"><b>✈ Trippy Planner</b></a><button id="mb" aria-label="Menu">☰</button>
<div class="l" id="nl"><a href="{{ route('home') }}" data-page="home">Home</a><a href="{{ route('explore') }}" data-page="explore">Explore Bali</a><a href="{{ route('packages') }}" data-page="packages">Packages</a><a href="{{ route('experiences') }}" data-page="experiences">Experiences</a><a href="{{ route('about') }}" data-page="about">About Us</a><a class="btn" href="{{ route('plan') }}" data-page="build">Plan My Trip</a></div></nav>
<main id="app" data-page="@yield('page', 'home')">@yield('content')</main>
@include('partials.footer')
<a id="wa" href="#" aria-label="Chat on WhatsApp" target="_blank" rel="noopener">💬</a>
<script src="{{ asset('js/app.js') }}"></script></body></html>
