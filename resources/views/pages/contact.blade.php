@extends('layouts.landing')

@section('content')
    <section class="mb-5 position-relative animate-on-scroll animate-fade-up animate-delay-1">
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-lg position-relative">
            <img src="{{ asset('imagas/blue.jpg') }}" alt="Contact hero" class="w-100 h-100 object-fit-cover" style="object-position: top center;">
            <div class="position-absolute inset-0 d-flex flex-column justify-content-center align-items-center text-center text-white px-4" style="text-shadow: 0 12px 28px rgba(0,0,0,.65);">
                <span class="badge bg-primary rounded-pill mb-3 animate-on-scroll animate-fade-up animate-delay-2">Get in touch</span>
                <h2 class="display-6 fw-semibold mb-3 animate-on-scroll animate-fade-up animate-delay-3">Talk to our style experts</h2>
                <p class="lead mb-0 animate-on-scroll animate-fade-up animate-delay-4">Whether you need product advice or project support, we’re ready to help.</p>
            </div>
        </div>
    </section>

    <section class="row g-4 animate-on-scroll animate-left animate-delay-1">
        <div class="col-lg-7">
            <span class="badge bg-primary rounded-pill mb-3">Contact</span>
            <h1 class="display-5 fw-semibold">{{ $contact['heading'] }}</h1>
            <p class="lead text-muted">{{ $contact['paragraph'] }}</p>
            <p class="mb-4 text-muted">{{ $contact['helpText'] ?? 'Our team is ready to answer questions, offer guidance, and support your next fashion project.' }}</p>

            <div class="list-group shadow-sm rounded-4 overflow-hidden">
                <div class="list-group-item border-0">
                    <p class="text-uppercase small text-muted mb-1">Email</p>
                    <a href="mailto:{{ $contact['email'] }}" class="h5 mb-0 text-decoration-none text-dark">{{ $contact['email'] }}</a>
                </div>
                <div class="list-group-item border-0">
                    <p class="text-uppercase small text-muted mb-1">Phone</p>
                    <p class="h5 mb-0 text-dark">{{ $contact['phone'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-5 animate-on-scroll animate-right animate-delay-2">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <p class="text-uppercase small text-primary mb-3">Ready to chat?</p>
                    <h2 class="h4 fw-semibold">Send a quick note to start your next launch.</h2>
                    <p class="text-muted">This demo uses static contact information, but you can wire a real form in minutes using Laravel validation and mail support.</p>
                    <div class="mt-4 d-flex flex-wrap gap-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary floating-chip">Sales support</span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary floating-chip">Product strategy</span>
                        <span class="badge bg-danger bg-opacity-10 text-danger floating-chip">Design feedback</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-5 animate-on-scroll animate-fade-up animate-delay-3">
        <div class="row row-cols-1 row-cols-md-3 g-3">
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h3 class="h6 fw-semibold">Office Hours</h3>
                        <p class="text-muted mb-0">Mon–Fri, 9am–6pm ET</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h3 class="h6 fw-semibold">Support</h3>
                        <p class="text-muted mb-0">Response within one business day</p>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h3 class="h6 fw-semibold">Next step</h3>
                        <p class="text-muted mb-0">Share your idea and we’ll recommend the best launch plan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-5 animate-on-scroll animate-rotate animate-delay-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h4 fw-semibold">A little more about how we can help</h2>
                <p class="text-muted">Wear Fusion makes online fashion shopping smarter. Upload a photo, explore AI-curated outfit matches, and order the items that suit your style.</p>
                <p class="text-muted mt-3">Founder: Faheem Raza</p>
            </div>
        </div>
    </section>
@endsection
