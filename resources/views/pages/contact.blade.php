@extends('layouts.app')
@section('title', 'Contact | Trippy Planner')
@section('page', 'contact')
@section('content')
<header class="hd"><div class="w"><div class="eye">Plan my trip</div><h1 style="font-size:clamp(2.4rem,7vw,5.5rem)">Let’s plan something you’ll talk about for years.</h1><p style="max-width:560px;opacity:.9">WhatsApp is the fastest way to reach us.</p></div></header><section class="sec"><div class="w g4"><div class="cd"><h3>WhatsApp</h3><a class="btn g" target="_blank" rel="noopener" href="https://wa.me/?text=Hi%20Trippy%20Planner!%20I%E2%80%99d%20like%20to%20plan%20a%20Bali%20trip.">Chat now</a></div><div class="cd"><h3>Instagram</h3><a class="btn g" target="_blank" rel="noopener" href="https://www.instagram.com/">Follow us</a></div><div class="cd"><h3>Quick enquiry</h3><input id="cn" placeholder="Your name"><textarea id="cm" rows="3" placeholder="Tell us about your trip"></textarea><button class="btn" id="cs">Send via WhatsApp</button><p id="ce" style="color:var(--sun)"></p></div></div></section>
@endsection
