@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Steadystride offers balance labs, chair strength, mobility flows, walking clubs, caregiver partner sessions, and home-visit assessments across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['balance-lab','Balance Lab','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['chair-strength','Chair Strength','https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1600&q=80'],
                ['mobility-flow','Mobility Flow','https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80'],
                ['walking-club','Walking Club','https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?auto=format&fit=crop&w=1600&q=80'],
                ['caregiver-partner-session','Caregiver Partner Session','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['home-visit-assessment','Home Visit Assessment','https://images.unsplash.com/photo-1581579438747-1dc4a2b3f0d0?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection