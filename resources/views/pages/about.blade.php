@extends('layouts.landing')

@section('content')
    <section class="mb-5 animate-on-scroll animate-right animate-delay-1">
        <span class="badge bg-primary rounded-pill mb-3">About us</span>
        <h1 class="display-5 fw-semibold">{{ $content['heading'] }}</h1>
        @foreach ($content['paragraphs'] as $paragraph)
            <p class="lead text-muted">{{ $paragraph }}</p>
        @endforeach
            <p class="text-muted mb-4">Founded by Faheem Raza, Wear Fusion blends AI and fashion to help shoppers find the best clothes quickly.</p>
            <p class="text-muted mb-4">We believe online shopping should feel personal, fast, and effortless so every customer can feel confident about what they choose.</p>
    </section>

    <section class="mb-4 animate-on-scroll animate-left animate-delay-2">
        <div class="d-flex flex-wrap gap-2">
            <span class="badge bg-info bg-opacity-10 text-info floating-chip">Human-centered design</span>
            <span class="badge bg-success bg-opacity-10 text-success floating-chip">AI-trained styling</span>
            <span class="badge bg-warning bg-opacity-10 text-warning floating-chip">Faster purchase decisions</span>
        </div>
    </section>

    <section class="mb-5 animate-on-scroll animate-fade-up animate-delay-3">
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-lg" style="max-height: calc(420px + 2vh);">
            <img src="{{ asset('imagas/OIP2.jpg') }}" alt="About Wear Fusion" class="w-100 h-100 object-fit-cover">
        </div>
    </section>

    <section class="row row-cols-1 row-cols-md-3 g-3 mb-5">
        @foreach ($content['stats'] as $stat)
            <div class="col animate-on-scroll animate-fade-up {{ $loop->odd ? 'animate-left' : 'animate-right' }} animate-delay-2">
                <div class="card h-100 border-0 shadow-sm text-center py-4">
                    <div class="card-body">
                        <p class="display-6 fw-semibold mb-2">{{ $stat['value'] }}</p>
                        <p class="text-uppercase small text-muted mb-0">{{ $stat['label'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    <section class="row g-4">
        <div class="col-lg-6 animate-on-scroll animate-left animate-delay-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="h4 fw-semibold">Our process</h2>
                    <p class="text-muted">Wear Fusion uses AI to compare styles, recommend outfits, and give shoppers confidence when choosing online clothing.</p>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3"><strong>1. Define the message.</strong> We focus on what your audience needs to know first.</li>
                        <li class="mb-3"><strong>2. Keep it fast.</strong> Clean copy and strong visuals help visitors act quickly.</li>
                        <li><strong>3. Ship with confidence.</strong> Simple pages are easier to update and refine after launch.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6 animate-on-scroll animate-right animate-delay-4 animate-rotate">
            <div class="card border-0 shadow-sm h-100 bg-primary text-white">
                <div class="card-body">
                    <h2 class="h4 fw-semibold text-white">What we believe</h2>
                    <p class="text-white-50">The best early-stage landing pages are focused, honest, and fast to iterate. You should never sacrifice clarity for unnecessary decoration.</p>
                    <p class="mb-0 text-white-75">This demo shows how to keep the design minimal while still looking professional and polished for your startup audience.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
