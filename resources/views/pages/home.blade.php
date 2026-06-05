@extends('layouts.landing')

@section('content')
    <section class="mb-5 animate-on-scroll animate-fade-up animate-delay-1">
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-lg position-relative">
            <img src="{{ asset('imagas/OIP.jpg') }}" alt="Fashion preview" class="w-100 h-100 object-fit-cover">
            <div class="position-absolute inset-0 d-flex flex-column justify-content-center align-items-center text-center px-4" style="text-shadow: 0 18px 40px rgba(0,0,0,.65);">
                <span class="badge bg-primary rounded-pill mb-3 animate-on-scroll animate-fade-up animate-delay-2">New season style</span>
                <h2 class="display-6 fw-semibold text-white mb-3 animate-on-scroll animate-fade-up animate-delay-3">AI-powered fashion for every look</h2>
                <p class="lead text-white mb-0 animate-on-scroll animate-fade-up animate-delay-4">Discover curated outfits, trend insights, and outfit confidence with a single hero moment.</p>
            </div>
        </div>
    </section>

    <section class="row g-5 align-items-center position-relative">
        <span class="flowing-circle"></span>
        <span class="flowing-circle"></span>

        <div class="col-lg-6 animate-on-scroll animate-left animate-delay-1">
            <span class="badge bg-primary rounded-pill mb-3">Fashion AI</span>
            <h1 class="display-5 fw-semibold floating-text">{{ $hero['heading'] }}</h1>
            <p class="lead text-muted">{{ $hero['subheading'] }}</p>
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ $hero['actionUrl'] }}" class="btn btn-primary btn-lg animate-on-scroll animate-right animate-delay-2">{{ $hero['actionText'] }}</a>
                <a href="{{ route('about') }}" class="btn btn-outline-secondary btn-lg animate-on-scroll animate-right animate-delay-3">Learn more about</a>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4 animate-on-scroll animate-right animate-delay-3">
                <span class="badge bg-white text-body shadow-sm floating-chip">Style discovery</span>
                <span class="badge bg-white text-body shadow-sm floating-chip">Trend matching</span>
                <span class="badge bg-white text-body shadow-sm floating-chip">Outfit confidence</span>
                <span class="badge bg-white text-body shadow-sm floating-chip">Smart recommendations</span>
            </div>

            <div class="row row-cols-1 row-cols-md-2 g-3 mt-4">
                @foreach ($features as $feature)
                    <div class="col animate-on-scroll {{ $loop->odd ? 'animate-left' : 'animate-right' }} animate-delay-3">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body">
                                <h2 class="h6 fw-semibold">{{ $feature['title'] }}</h2>
                                <p class="mb-0 text-muted">{{ $feature['text'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-6 animate-on-scroll animate-right animate-delay-2">
            <div class="card h-100 shadow-lg text-white bg-primary border-0">
                <div class="card-body p-5">
                    <p class="text-uppercase text-white-50 small mb-3">Capture interest</p>
                    <h2 class="fw-semibold">Make every landing section feel intentional.</h2>
                    <p class="text-white-50">This simple startup page uses shared layout data and component sections so each route stays consistent and easy to update.</p>

                    <div class="row g-3 mt-4">
                        <div class="col-6">
                            <div class="p-3 rounded-4 bg-white floating-chip">
                                <p class="text-body small mb-1">Landing page sections</p>
                                <p class="h6 mb-0 text-body">Style, copy, and links</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-4 bg-white floating-chip">
                                <p class="text-body small mb-1">Start with one page</p>
                                <p class="h6 mb-0 text-body">Keep it polished</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
