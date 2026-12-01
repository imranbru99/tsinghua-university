@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Qingspan offers Innovation Skills Diagnostic, Systems Methods Coaching, Tech Survey Block, Innovation Lab Studio, Venture Research Cohort, and Advisor Progress Review across Menlo Park, Palo Alto, Redwood City, Mountain View & Peninsula.</p>
        <div class="grid-3">
            @foreach([
                ['innovation-skills-diagnostic','Innovation Skills Diagnostic','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
                ['systems-methods-coaching','Systems Methods Coaching','https://images.unsplash.com/photo-1504384308090-c894fd50f36a?auto=format&fit=crop&w=1600&q=80'],
                ['tech-survey-block','Tech Survey Block','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['innovation-lab-studio','Innovation Lab Studio','https://images.unsplash.com/photo-1553877522-43269d4a9842?auto=format&fit=crop&w=1600&q=80'],
                ['venture-research-cohort','Venture Research Cohort','https://images.unsplash.com/photo-1582719478250-c89cae1dc537?auto=format&fit=crop&w=1600&q=80'],
                ['advisor-progress-review','Advisor Progress Review','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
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
