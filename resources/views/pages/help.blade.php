@extends('layouts.landing')

@section('content')
    <section class="row g-4 animate-on-scroll animate-left animate-delay-1">
        <div class="col-lg-7">
            <span class="badge bg-primary rounded-pill mb-3">Help</span>
            <h1 class="display-5 fw-semibold">{{ $help['heading'] }}</h1>
            <p class="lead text-muted">{{ $help['paragraph'] }}</p>
            <p class="mb-4 text-muted">{{ $help['description'] }}</p>

            <div class="list-group shadow-sm rounded-4 overflow-hidden">
                <div class="list-group-item border-0">
                    <p class="text-uppercase small text-muted mb-1">Email</p>
                    <a href="mailto:{{ $help['email'] }}" class="h5 mb-0 text-decoration-none text-dark">{{ $help['email'] }}</a>
                </div>
                <div class="list-group-item border-0">
                    <p class="text-uppercase small text-muted mb-1">Phone</p>
                    <p class="h5 mb-0 text-dark">{{ $help['phone'] }}</p>
                </div>
            </div>
        </div>

        <div class="col-lg-5 animate-on-scroll animate-right animate-delay-2">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <p class="text-uppercase small text-primary mb-3">Support topics</p>
                    <h2 class="h4 fw-semibold">Help for every question</h2>
                    <p class="text-muted">Use this page for product questions, account help, or technical issues. We’ll point you to the right resource fast.</p>
                    <div class="mt-4 d-flex flex-wrap gap-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary floating-chip">Product support</span>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary floating-chip">Styling guides</span>
                        <span class="badge bg-success bg-opacity-10 text-success floating-chip">Technical help</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
