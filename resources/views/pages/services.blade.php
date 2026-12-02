@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aerospanwell offers Aerospace Aptitude Diagnostic, Aerodynamics Math Coaching, Flight Manual Literacy Block, Louisiana Street Hangar Lab, Aerospace Engineering Cohort, and Program Lead Progress Review across Houston, Downtown, Montrose, Clear Lake & Greater Houston.</p>
        <div class="grid-3">
            @foreach([
                ['aerospace-aptitude-diagnostic','Aerospace Aptitude Diagnostic','https://images.unsplash.com/photo-1446776877081-d28269c5b52d?auto=format&fit=crop&w=1600&q=80'],
                ['aerodynamics-math-coaching','Aerodynamics Math Coaching','https://images.unsplash.com/photo-1517976487492-5750f31954c3?auto=format&fit=crop&w=1600&q=80'],
                ['flight-manual-literacy-block','Flight Manual Literacy Block','https://images.unsplash.com/photo-1451187586969-59503bb93c96?auto=format&fit=crop&w=1600&q=80'],
                ['louisiana-street-hangar-lab','Louisiana Street Hangar Lab','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['aerospace-engineering-cohort','Aerospace Engineering Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['program-lead-progress-review','Program Lead Progress Review','https://images.unsplash.com/photo-1526374965328-7f61d4dc18e9?auto=format&fit=crop&w=1600&q=80'],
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
