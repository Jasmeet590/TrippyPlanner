@extends('layouts.app')
@section('title', 'Travel Journal | Trippy Planner')
@section('page', 'journal')
@section('content')
<header class="hd"><div class="w"><div class="eye">Travel journal</div><h1 style="font-size:clamp(2.4rem,7vw,5.5rem)">The Bali guide.</h1><p style="max-width:560px;opacity:.9">Tips, itineraries and hidden gems. Tap a story to read more.</p></div></header><section class="sec"><div class="w">
@php
$stories = [['Bali for first timers','Where to base yourself, how long to stay and what to skip on your first visit.'],['Best places to stay in Bali','From Ubud villas to Uluwatu cliffs: match the area to your vibe.'],['Bali nightlife guide','Canggu beach clubs, Seminyak lounges and how to get home safely.'],['Best beaches','Surf, swim or sunbathe: a beach for every mood.'],['Bali budget guide','Where costs add up and where you can save without missing out.'],['What to pack','Light layers, reef-safe sunscreen, a rain jacket and a power adapter.'],['Bali itinerary ideas','Five, seven and ten day plans you can remix.'],['Bali travel tips','Scooters, cash, temple etiquette and getting around.'],['Bali food guide','Warungs, smoothie bowls and the dishes worth queuing for.'],['Bali hidden gems','Quiet waterfalls, sunrise spots and village walks.']])
@foreach($stories as $story)<article class="ar"><h3>{{ $story[0] }}</h3><p>{{ $story[1] }}</p></article>@endforeach
</div></section>
@endsection
