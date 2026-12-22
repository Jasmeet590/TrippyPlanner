@extends('layouts.app')
@section('title', 'Explore Bali | Trippy Planner')
@section('page', 'explore')
@section('content')
<header class="hd">
    <div class="w">
        <div class="eye">Explore Bali</div>
        <h1 style="font-size:clamp(2.4rem,7vw,5.5rem)">Eight places. One island.</h1>
        <p style="max-width:560px;opacity:.9">Tap a destination to see the vibe and what you can do there.</p>
    </div>
</header>

<section class="sec">
    <div class="w">@include('partials.map')</div>
</section>
@endsection
