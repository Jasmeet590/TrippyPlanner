@extends('layouts.app')

@section('title', 'Home | Trippy Planner')
@section('page', 'home')

@section('content')
    <section class="hero">
        <video
            class="hero-video"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            aria-hidden="true"
        >
            <source src="{{ asset('videos/trippy-planner-home.mp4') }}" type="video/mp4">
        </video>

        <div class="w">
            <div>
                <div class="eye" style="color:#ffe2cc">Bali · Custom trips</div>
                <h1>Your next escape starts here.</h1>
                <p style="max-width:520px;font-size:1.1rem">
                    Some trips are planned. Some trips become unforgettable. Let’s make yours.
                </p>
                <p>
                    <a class="btn" href="{{ route('plan') }}">Plan my trip</a>
                    <a class="btn o" href="{{ route('explore') }}">Explore Bali</a>
                </p>
            </div>

            <div>
                <div class="glass">
                    <div style="font-size:.7rem;letter-spacing:.15em;opacity:.8">FROM</div>
                    <b>YOUR CITY</b>
                    <div style="font-size:.7rem;letter-spacing:.15em;opacity:.8;margin-top:8px">TO</div>
                    <b>BALI, INDONESIA</b>
                    <div class="trk">
                        <i class="a" id="t0">DREAMING</i> →
                        <i id="t1">BOOKING</i> →
                        <i id="t2">DEPARTING</i>
                    </div>
                </div>

                <div class="pass" id="pass">
                    <div>
                        <b>TRIPPY PLANNER AIRLINES</b>
                        DESTINATION: <b>BALI</b>
                        TRAVELER: <b>YOU</b>
                        SEAT: <b>WINDOW TO PARADISE</b>
                        BOARDING: <b>YOUR NEXT ADVENTURE</b>
                    </div>
                    <div class="st">READY TO ESCAPE</div>
                </div>
            </div>
        </div>

        <div class="scr">SCROLL TO TAKE OFF ↓</div>
    </section>

    <section id="jr">
        <div class="st">
            <div class="la"></div>
            <div class="lb" id="lb"></div>
            <div class="ph" id="ph"></div>
            <span class="cl" id="c1" style="top:18%;left:10%">☁</span>
            <span class="cl" id="c2" style="top:60%;left:70%">☁</span>
            <span class="cl" id="c3" style="top:35%;left:50%">☁</span>

            <svg class="route" viewBox="0 0 1000 60" preserveAspectRatio="none">
                <path
                    id="rp"
                    d="M0 50Q500 -40 1000 40"
                    fill="none"
                    stroke="#fff"
                    stroke-width="2"
                    stroke-dasharray="8 8"
                    pathLength="1"
                />
            </svg>

            <span id="jp" class="plane" style="animation:none;top:50%;left:5%">✈</span>

            <div id="jt">
                <div class="eye" id="je">Boarding · TP 001</div>
                <h2 id="jh">Your routine called. You didn’t answer.</h2>
                <p id="js" style="opacity:.9"></p>
            </div>
        </div>
    </section>

    <section class="sec">
        <div class="w">
            <div class="eye rv">Pick your vibe</div>
            <h2 class="rv">What kind of trip is yours?</h2>

            <div class="vibes rv">
                <button class="vb on" style="background:linear-gradient(160deg,#183D35,#2F5D50 50%,#F29A65)">
                    <h3>Adventure</h3>
                    <ul>
                        <li><a href="{{ route('experiences') }}">ATV</a></li>
                        <li><a href="{{ route('experiences') }}">Rafting</a></li>
                        <li><a href="{{ route('experiences') }}">Volcano hikes</a></li>
                        <li><a href="{{ route('experiences') }}">Waterfalls</a></li>
                    </ul>
                </button>

                <button class="vb" style="background:linear-gradient(180deg,#F29A65,#E7D8BD 45%,#54C7C0)">
                    <h3>Chill</h3>
                    <ul>
                        <li><a href="{{ route('experiences') }}">Beach days</a></li>
                        <li><a href="{{ route('experiences') }}">Pool villas</a></li>
                        <li><a href="{{ route('experiences') }}">Massages</a></li>
                        <li><a href="{{ route('experiences') }}">Sunset</a></li>
                    </ul>
                </button>

                <button class="vb" style="background:linear-gradient(160deg,#1b1240,#7a2f6b 55%,#F29A65)">
                    <h3>Party</h3>
                    <ul>
                        <li><a href="{{ route('experiences') }}">Beach clubs</a></li>
                        <li><a href="{{ route('experiences') }}">Nightlife</a></li>
                        <li><a href="{{ route('experiences') }}">DJ events</a></li>
                        <li><a href="{{ route('experiences') }}">Canggu nights</a></li>
                    </ul>
                </button>

                <button class="vb" style="background:linear-gradient(160deg,#E7D8BD,#2F5D50)">
                    <h3>Explore</h3>
                    <ul>
                        <li><a href="{{ route('experiences') }}">Temples</a></li>
                        <li><a href="{{ route('experiences') }}">Rice terraces</a></li>
                        <li><a href="{{ route('experiences') }}">Local markets</a></li>
                        <li><a href="{{ route('experiences') }}">Culture</a></li>
                    </ul>
                </button>
            </div>
        </div>
    </section>

    <section class="sec" style="background:var(--card)">
        <div class="w">
            <div class="eye rv">Bali, your way</div>
            <h2 class="rv">Pick a place. Feel the island.</h2>
            @include('partials.map')
        </div>
    </section>

    <section class="sec">
        <div class="w" style="text-align:center">
            <h2 class="rv">You dream it. We plan it.</h2>
            <p class="rv">No unnecessary extras. Pay for what you actually choose.</p>
            <a class="btn g" href="{{ route('plan') }}">Build my trip</a>
        </div>
    </section>
@endsection
