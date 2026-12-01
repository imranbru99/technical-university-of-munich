@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tumharbor offers Innovation Skills Diagnostic, Systems Methods Coaching, Patent Survey Block, Arcisstrasse Lab Studio, Venture Research Cohort, and PI Progress Review across Munich, Augsburg, Rosenheim, Ingolstadt & Upper Bavaria.</p>
        <div class="grid-3">
            @foreach([
                ['innovation-skills-diagnostic','Innovation Skills Diagnostic','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['systems-methods-coaching','Systems Methods Coaching','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
                ['patent-survey-block','Patent Survey Block','https://images.unsplash.com/photo-1567427017940-514a48278001?auto=format&fit=crop&w=1600&q=80'],
                ['arcisstrasse-lab-studio','Arcisstrasse Lab Studio','https://images.unsplash.com/photo-1507676180334-d03757bfdc3c?auto=format&fit=crop&w=1600&q=80'],
                ['venture-research-cohort','Venture Research Cohort','https://images.unsplash.com/photo-1561070791-25200d41794b?auto=format&fit=crop&w=1600&q=80'],
                ['pi-progress-review','PI Progress Review','https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80'],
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
