@extends('layouts.app')
@section('title', 'Experiences | Trippy Planner')
@section('page', 'experiences')
@section('content')
<header class="hd">
    <div class="w">
        <div class="eye">Experiences</div>
        <h1 style="font-size:clamp(2.4rem,7vw,5.5rem)">Your adventure catalogue.</h1>
        <p style="max-width:560px;opacity:.9">Scroll sideways through every way to spend a day in Bali.</p>
    </div>
</header>
@foreach($groups as $group)
<section class="sec" style="padding:50px 0">
    <div class="w">
        <h2 class="rv">{{ $group['title'] }}</h2>
    </div>
    <div class="rail">@foreach($group['experiences'] as $experience)<a class="tile exp-{{ $group['theme'] }}" href="{{ route('plan') }}">
        <h3>{{ $experience }}</h3>
        <p>Add it to your trip and we’ll handle bookings and transfers.</p>
    </a>
    @endforeach
    </div>
</section>
@endforeach
@endsection
