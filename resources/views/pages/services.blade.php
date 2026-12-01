@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Kaistlane offers Research Skills Diagnostic, Advanced Methods Coaching, Tech Literature Block, Yuseong Lab Studio, Tech Venture Cohort, and PI Progress Review across Daejeon, Sejong, Cheongju, Gongju & Chungcheong Hub.</p>
        <div class="grid-3">
            @foreach([
                ['research-skills-diagnostic','Research Skills Diagnostic','https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-methods-coaching','Advanced Methods Coaching','https://images.unsplash.com/photo-1504917591158-50959af42fc4?auto=format&fit=crop&w=1600&q=80'],
                ['tech-literature-block','Tech Literature Block','https://images.unsplash.com/photo-1582719478250-29e1fe6b5f33?auto=format&fit=crop&w=1600&q=80'],
                ['yuseong-lab-studio','Yuseong Lab Studio','https://images.unsplash.com/photo-1532619576448-2c9c4443d03c?auto=format&fit=crop&w=1600&q=80'],
                ['tech-venture-cohort','Tech Venture Cohort','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['pi-progress-review','PI Progress Review','https://images.unsplash.com/photo-1553877522-43269d4a9842?auto=format&fit=crop&w=1600&q=80'],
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
