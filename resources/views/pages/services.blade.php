@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cityharbor offers Urban Campus Admissions, Urban Degree Tracks, City Skills Studios, Internship Review Desk, City College Registrar, and Urban Continuing Programs pathways across San Francisco, Oakland, Berkeley, Daly City & Bay Area.</p>
        <div class="grid-3">
            @foreach([
                ['urban-campus-admissions','Urban Campus Admissions','https://images.unsplash.com/photo-1486405971450-6969831d4aeb?auto=format&fit=crop&w=1600&q=80'],
                ['urban-degree-tracks','Urban Degree Tracks','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['city-skills-studios','City Skills Studios','https://images.unsplash.com/photo-1542744094117-9fa110f8f1a0?auto=format&fit=crop&w=1600&q=80'],
                ['internship-review-desk','Internship Review Desk','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['city-college-registrar','City College Registrar','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['urban-continuing-programs','Urban Continuing Programs','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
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
