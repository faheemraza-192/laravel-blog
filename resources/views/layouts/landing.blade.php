<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $pageTitle ?? config('app.name', 'Laravel') }}</title>
        @fonts
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            html {
                scrollbar-width: none;
                -ms-overflow-style: none;
            }

            html::-webkit-scrollbar {
                display: none;
            }

            body {
                touch-action: pan-y;
                overscroll-behavior-x: contain;
                overflow-x: hidden;
            }

            .animate-on-scroll {
                opacity: 0;
                transform: translateY(24px);
                visibility: hidden;
                transition: opacity .65s ease, transform .65s ease, visibility 0s .65s;
                will-change: opacity, transform;
            }

            .animate-on-scroll.visible {
                opacity: 1;
                transform: translateY(0);
                visibility: visible;
                transition: opacity .65s ease, transform .65s ease;
            }

            .animate-left {
                transform: translateX(-32px);
            }

            .animate-right {
                transform: translateX(32px);
            }

            .animate-fade-up {
                transform: translateY(28px);
            }

            .animate-rotate {
                transform: translateY(16px) rotate(-6deg);
            }

            .animate-on-scroll.animate-left.visible,
            .animate-on-scroll.animate-right.visible,
            .animate-on-scroll.animate-fade-up.visible,
            .animate-on-scroll.animate-rotate.visible {
                opacity: 1;
                transform: translateX(0) translateY(0) rotate(0deg);
            }

            .animate-delay-1 { transition-delay: 0.06s; }
            .animate-delay-2 { transition-delay: 0.12s; }
            .animate-delay-3 { transition-delay: 0.18s; }
            .animate-delay-4 { transition-delay: 0.24s; }
            .animate-delay-5 { transition-delay: 0.30s; }

            .floating-text {
                display: inline-block;
                animation: float-wave 8s ease-in-out infinite alternate;
                will-change: transform;
            }

            .floating-chip {
                animation: float-wave 10s ease-in-out infinite alternate;
            }

            .flowing-circle {
                position: absolute;
                width: 4rem;
                height: 4rem;
                border-radius: 50%;
                border: 2px solid rgba(13, 110, 253, .2);
                animation: circle-shift 6s ease-in-out infinite;
                pointer-events: none;
                mix-blend-mode: screen;
            }

            .flowing-circle:nth-child(1) {
                top: 1.5rem;
                right: 2rem;
                animation-duration: 7s;
            }

            .flowing-circle:nth-child(2) {
                bottom: 2rem;
                left: 1rem;
                animation-duration: 9s;
            }

            @keyframes float-wave {
                from {
                    transform: translateX(-8px) translateY(0);
                }
                to {
                    transform: translateX(8px) translateY(-10px);
                }
            }

            @keyframes circle-shift {
                0% {
                    transform: translate(0, 0) scale(1);
                    opacity: .55;
                }
                50% {
                    transform: translate(14px, -18px) scale(1.08);
                    opacity: .35;
                }
                100% {
                    transform: translate(-12px, 12px) scale(.95);
                    opacity: .55;
                }
            }
        </style>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-light text-body min-vh-100">
        <header class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm py-3 border-bottom align-items-center">
            <div class="container d-flex align-items-center justify-content-between">
                <a class="navbar-brand fw-bold text-dark" href="{{ route('home') }}">Wear Fusion</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landingNavbar" aria-controls="landingNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                @php $currentRoute = Route::currentRouteName(); @endphp

                <div class="collapse navbar-collapse" id="landingNavbar">
                    <div class="navbar-nav ms-auto gap-2 align-items-center">
                        @foreach ($menuItems as $item)
                            <a
                                href="{{ route($item['route']) }}"
                                style="min-width: 110px;"
                                class="btn btn-sm px-4 fw-semibold text-nowrap {{ (isset($item['show_active']) ? $item['show_active'] : true) && $currentRoute === $item['route'] ? 'btn-light text-dark border shadow-sm' : 'btn-outline-primary' }}"
                            >
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </header>

        <div class="container" style="padding-top: 6.5rem;">
            <main>
                @yield('content')
            </main>

            <footer class="mt-5 pt-5 border-top text-body-secondary" style="min-height: 30vh;">
                <div class="row gy-4 align-items-start" style="min-height: calc(30vh - 3rem);">
                    <div class="col-md-3">
                        <a href="{{ route('home') }}" class="d-inline-block mb-3 text-decoration-none text-dark fw-bold">Wear Fusion</a>
                        <p class="mb-1 text-muted">Wear Fusion brings AI-powered clothing selection to online shopping. Select looks, compare styles, and order with confidence.</p>
                        <p class="mb-0 text-muted"><strong>Founder:</strong> Faheem Raza</p>
                        <p class="mb-1"><strong>Phone</strong></p>
                        <p class="mb-2 text-muted">+1 (555) 014-2100</p>
                        <p class="mb-1"><strong>Email</strong></p>
                        <p class="mb-0 text-muted"><a href="mailto:hello@wearfusion.example" class="text-decoration-none text-muted">hello@wearfusion.example</a></p>
                    </div>
                    <div class="col-md-3">
                        <h3 class="h6 fw-semibold">Company</h3>
                        <ul class="list-unstyled text-muted mb-0">
                            <li><a href="{{ route('about') }}" class="text-decoration-none text-muted">About us</a></li>
                            <li><a href="#" class="text-decoration-none text-muted">Careers</a></li>
                            <li><a href="#" class="text-decoration-none text-muted">Press</a></li>
                            <li><a href="#" class="text-decoration-none text-muted">Privacy</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h3 class="h6 fw-semibold">Quick links</h3>
                        <ul class="list-unstyled text-muted mb-0">
                            <li><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
                            <li><a href="{{ route('about') }}" class="text-decoration-none text-muted">About</a></li>
                            <li><a href="{{ route('contact') }}" class="text-decoration-none text-muted">Contact</a></li>
                            <li><a href="#" class="text-decoration-none text-muted">Support</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3">
                        <h3 class="h6 fw-semibold">Hashtags</h3>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-secondary bg-opacity-10 text-dark">#startup</span>
                            <span class="badge bg-secondary bg-opacity-10 text-dark">#launch</span>
                            <span class="badge bg-secondary bg-opacity-10 text-dark">#product</span>
                            <span class="badge bg-secondary bg-opacity-10 text-dark">#design</span>
                            <span class="badge bg-secondary bg-opacity-10 text-dark">#growth</span>
                        </div>
                        <div class="mt-4">
                            <p class="mb-1"><strong>Headquarters</strong></p>
                            <p class="text-muted mb-0">Remote-first team with global customers.</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-4 mt-4 border-top">
                    <p class="mb-2 mb-sm-0 text-muted">&copy; {{ date('Y') }} Wear Fusion. All rights reserved.</p>
                    <p class="mb-0 text-muted">{{ $footerText ?? 'Built with Laravel and Bootstrap.' }}</p>
                </div>
            </footer>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const items = document.querySelectorAll('.animate-on-scroll');
                if (items.length > 0) {
                    if ('IntersectionObserver' in window) {
                        const observer = new IntersectionObserver(function (entries, obs) {
                            entries.forEach(function (entry) {
                                if (entry.isIntersecting || entry.intersectionRatio > 0) {
                                    entry.target.classList.add('visible');
                                    obs.unobserve(entry.target);
                                }
                            });
                        }, { threshold: 0.15 });

                        items.forEach(function (item) {
                            observer.observe(item);
                            const rect = item.getBoundingClientRect();
                            if (rect.top < window.innerHeight && rect.bottom > 0) {
                                item.classList.add('visible');
                                observer.unobserve(item);
                            }
                        });
                    } else {
                        items.forEach(function (item) {
                            item.classList.add('visible');
                        });
                    }
                }

                const currentRoute = '{{ Route::currentRouteName() }}';
                const routeMap = {
                    home: { prev: null, next: '{{ route('about') }}' },
                    about: { prev: '{{ route('home') }}', next: '{{ route('contact') }}' },
                    contact: { prev: '{{ route('about') }}', next: null },
                };

                let touchStartX = 0;
                let touchStartY = 0;
                let horizontalSwipe = false;

                document.addEventListener('touchstart', function (event) {
                    const touch = event.changedTouches[0];
                    touchStartX = touch.clientX;
                    touchStartY = touch.clientY;
                    horizontalSwipe = false;
                }, { passive: true });

                document.addEventListener('touchmove', function (event) {
                    const touch = event.changedTouches[0];
                    const dx = touch.clientX - touchStartX;
                    const dy = touch.clientY - touchStartY;
                    if (Math.abs(dx) > 30 && Math.abs(dx) > Math.abs(dy)) {
                        horizontalSwipe = true;
                    }
                }, { passive: true });

                document.addEventListener('touchend', function (event) {
                    if (!horizontalSwipe) {
                        return;
                    }

                    const touch = event.changedTouches[0];
                    const dx = touch.clientX - touchStartX;
                    const dy = touch.clientY - touchStartY;
                    if (Math.abs(dx) < 80 || Math.abs(dx) <= Math.abs(dy)) {
                        return;
                    }

                    const direction = dx < 0 ? 'next' : 'prev';
                    const target = routeMap[currentRoute] ? routeMap[currentRoute][direction] : null;

                    if (target) {
                        window.location.href = target;
                    }
                }, { passive: true });

                const flashAlerts = document.querySelectorAll('.alert');
                flashAlerts.forEach(function (alert) {
                    setTimeout(function () {
                        alert.style.transition = 'opacity 0.4s ease';
                        alert.style.opacity = '0';
                        setTimeout(function () {
                            alert.remove();
                        }, 400);
                    }, 3000);
                });
            });
        </script>
    </body>
</html>
