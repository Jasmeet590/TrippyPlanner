@extends('layouts.app')
@section('title', 'About Us | Trippy Planner')
@section('page', 'about')
@section('content')
<header class="hd">
    <div class="w">
        <div class="eye">About Trippy Planner</div>
        <h1 style="font-size:clamp(2.4rem,7vw,5.5rem)">We’re not here to sell you a trip. We’re here to help you have one.</h1>
        <p style="max-width:560px;opacity:.9">Trippy Planner is for travelers who want to explore Bali without the stress of planning everything themselves.</p>
    </div>
</header>

<section class="sec">
    <div class="w g4">
        <div class="cd rv">
            <h3>Your trip, your rules</h3>
            <p>Every trip is customized around your interests.</p>
        </div><div class="cd rv">
            <h3>No hidden surprises</h3>
            <p>Transparent pricing and clear inclusions.</p>
        </div><div class="cd rv">
            <h3>Real support in Bali</h3>
            <p>We help you even after you land.</p>
        </div><div class="cd rv">
            <h3>Only what you want</h3>
            <p>You pay for the experiences you choose.</p>
        </div>
    </div>
</section>
@endsection
