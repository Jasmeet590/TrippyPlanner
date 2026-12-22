@extends('layouts.app')
@section('title', 'Plan My Trip | Trippy Planner')
@section('page', 'build')
@section('content')
@php
$steps = [['Where are you travelling from?','from'],['Select your dates','dates'],['How many travelers?','who',['Solo','Couple','Friends','Group','Family']],['Choose your vibe','vibe',['Adventure','Relaxation','Party','Luxury','Budget','Culture','Mix everything']],['Pick your activities','acts',['ATV','River rafting','Nusa Penida','Snorkelling','Mount Batur sunrise','Waterfalls','Beach clubs','Temples','Nightlife','Spa','Shopping'],true],['Where will you stay?','stay',['Budget hotel','Boutique stay','Private villa','Luxury resort']],['Budget range (per person, excl. flights)','bud',['Under ₹50k','₹50k–90k','₹90k–1.5L','₹1.5L+']],['How do we reach you?','contact']];
@endphp
<header class="hd"><div class="w"><div class="eye">Build your trip</div><h1 style="font-size:clamp(2.4rem,7vw,5.5rem)">Design it in eight quick steps.</h1><p style="max-width:560px;opacity:.9">Fun, fast and no commitment.</p></div></header><section class="sec"><div class="w"><div class="step" id="bs">
<div id="step-form"><div class="pb"><i id="step-progress" style="width:0%"></i></div><div class="eye" id="step-count"></div><h2 id="step-title" style="font-size:2rem"></h2><div id="step-fields" data-steps="{{ json_encode($steps) }}"></div><p><button class="btn g" id="step-back" type="button" hidden>Back</button> <button class="btn" id="step-next" type="button">Next</button></p></div>
<div id="step-finish" hidden><div class="pb"><i style="width:100%"></i></div><div class="eye">All set</div><h2>Your Bali story starts here.</h2><pre id="trip-summary" style="white-space:pre-wrap;font:inherit;background:var(--bg);padding:16px;border-radius:16px"></pre><a class="btn" id="send-trip" target="_blank" rel="noopener">Send on WhatsApp</a> <button class="btn g" id="step-reset" type="button">Start over</button></div>
</div></div></section>
@endsection
