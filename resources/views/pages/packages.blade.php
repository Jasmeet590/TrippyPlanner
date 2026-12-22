@extends('layouts.app')
@section('title', 'Packages | Trippy Planner')
@section('page', 'packages')
@section('content')
<header class="hd"><div class="w"><div class="eye">Trips & packages</div><h1 style="font-size:clamp(2.4rem,7vw,5.5rem)">Pick a starting point. Make it yours.</h1><p style="max-width:560px;opacity:.9">Every package is customizable. Prices below are placeholders, edit them in the package list.</p></div></header><section class="sec"><div class="w">
@php
$packages = [
['The Bali Intro','Balanced','For first-time travelers','6–7 days','Boutique stays','Ubud rice terraces & temples','Nusa Penida day trip','Sunset at Uluwatu','Spa evening','linear-gradient(160deg,#2F5D50,#54C7C0)'],
['Bali After Dark','Party','For friends & nightlife lovers','5–6 days','Seminyak villa','Canggu beach clubs','Seminyak nightlife','DJ events','Recovery pool day','linear-gradient(160deg,#1b1240,#7a2f6b,#F29A65)'],
['Island Reset','Chill','For couples & slow holidays','6–8 days','Private villa','Private pool villa','Couples massage','Sunset dinner','Hot springs','linear-gradient(180deg,#F29A65,#E7D8BD,#54C7C0)'],
['Bali on a Budget','Budget','For students & smart spenders','5–7 days','Budget hotel','Hostel or budget hotel','Waterfalls & swings','Scooter day','Local warung food','linear-gradient(160deg,#E7D8BD,#2F5D50)'],
['The Adventure Run','Adventure','For thrill seekers','6–7 days','Boutique stay','Mount Batur sunrise','River rafting','ATV ride','Snorkelling','linear-gradient(160deg,#183D35,#2F5D50 50%,#F29A65)'],
] ;
@endphp
@foreach($packages as $package)<article class="pk rv"><div class="cv" style="background:{{ $package[9] }}"><div><div class="eye" style="color:#ffe2cc">{{ $package[1] }}</div><h2 style="margin:0">{{ $package[0] }}</h2></div></div><div class="bd"><p><b>{{ $package[2] }}</b></p><p>{{ $package[3] }} · {{ $package[4] }}</p><div class="pr">From ₹ XX,XXX</div><p>@foreach(array_slice($package,5,4) as $item)<span class="chip" style="cursor:default">{{ $item }}</span>@endforeach</p><a class="btn g" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode('Hi! I’d like to enquire about '.$package[0]) }}">Enquire</a></div></article>@endforeach
</div></section>
@endsection
