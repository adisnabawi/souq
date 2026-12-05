<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ url('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ url('logo_crop.png') }}" type="image/png" sizes="180x180">
    <link rel="apple-touch-icon" href="{{ url('logo_crop.png') }}">
    <meta name="theme-color" content="#0f766e">
    <script nonce="{{ Vite::cspNonce() }}">
        (function (d) {
            try { if (!sessionStorage.getItem('souqSeen')) { d.classList.add('souq-first'); sessionStorage.setItem('souqSeen', '1'); } } catch (e) {}
            if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
                d.classList.add('motion');
                setTimeout(function () { if (!window.souqMotion) d.classList.remove('motion'); }, 2500);
            }
        })(document.documentElement);
    </script>
    <title>Souq: @yield('title') - An easy gateway for students to do business</title>
    <meta name="description" content="@yield('description', 'A free community marketplace. Post your ads for free.')">
    <meta property="og:image" content="@yield('image')" />
    <meta property="og:description" content="@yield('description')" />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    @if(Route::currentRouteName() == 'product')
    <link rel="stylesheet" href="{{ url('gallery/jsgallery.css') }}" />
    @endif
    <link rel="stylesheet" href="{{ asset('css/main.css') }}?v=3">
</head>
<body>
    @php
        $initial = Auth::check() ? Str::upper(Str::substr(Auth::user()->name, 0, 1)) : null;
    @endphp
    <nav class="navbar navbar-expand-lg souq-navbar sticky-top" aria-label="Main navigation">
        <div class="container">
            <a class="navbar-brand me-lg-4" href="{{ route('index') }}">
                <x-logo :size="36" once aria-label="Souq home" />
            </a>

            {{-- Mobile: quick search + menu button --}}
            <div class="d-flex align-items-center gap-2 d-lg-none">
                <a href="{{ route('listing') }}" class="icon-btn" aria-label="Search ads"><i class="fas fa-search"></i></a>
                <button class="icon-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#mainNav" aria-controls="mainNav" aria-label="Open menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <div class="offcanvas offcanvas-end souq-drawer" tabindex="-1" id="mainNav" aria-labelledby="mainNavLabel">
                <div class="offcanvas-header">
                    <x-logo :size="32" id="mainNavLabel" aria-label="Souq menu" />
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
                </div>

                <div class="offcanvas-body align-items-lg-center">
                    {{-- Mobile: account card --}}
                    <div class="drawer-account d-lg-none">
                        @auth
                            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none">
                                <span class="avatar">{{ $initial }}</span>
                                <span class="min-w-0">
                                    <span class="d-block fw-bold text-body text-truncate">{{ Auth::user()->name }}</span>
                                    <span class="d-block small text-muted-souq text-truncate">{{ Auth::user()->email }}</span>
                                </span>
                                <i class="fas fa-chevron-right ms-auto text-muted-souq"></i>
                            </a>
                        @else
                            <p class="fw-semibold mb-1">Welcome to Souq</p>
                            <p class="small text-muted-souq mb-3">Log in to post ads, save likes and see sellers' phone numbers.</p>
                            <div class="d-flex gap-2">
                                <a href="{{ route('login') }}" class="btn btn-primary flex-fill">Log in</a>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary flex-fill">Sign up</a>
                            </div>
                        @endauth
                    </div>

                    <div class="drawer-label d-lg-none">Explore</div>
                    <ul class="navbar-nav me-auto gap-lg-1">
                        <li class="nav-item d-lg-none">
                            <a class="nav-link @if(request()->routeIs('index')) active @endif" href="{{ route('index') }}"><i class="fas fa-home nav-icon"></i>Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('listing')) active @endif" href="{{ route('listing') }}"><i class="fas fa-th-large nav-icon"></i>Browse</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('howto')) active @endif" href="{{ route('howto') }}"><i class="far fa-question-circle nav-icon"></i>How To</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="https://bookshop.iium.edu.my" target="_blank" rel="noopener"><i class="fas fa-book nav-icon"></i>Bookshop <i class="fas fa-external-link-alt small ms-1 opacity-50 d-lg-none"></i></a>
                        </li>
                    </ul>

                    @unless(request()->routeIs('index', 'listing'))
                    <form class="nav-search flex-grow-1 me-lg-3 d-none d-lg-flex" action="{{ route('listing') }}" method="get" role="search">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            <input class="form-control border-start-0" type="search" name="q" placeholder="Search ads..." aria-label="Search ads">
                        </div>
                    </form>
                    @endunless

                    @auth
                    {{-- Mobile: account links --}}
                    <div class="drawer-label d-lg-none">My account</div>
                    <ul class="navbar-nav d-lg-none">
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}"><i class="fas fa-store nav-icon"></i>My ads</a></li>
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('like.list')) active @endif" href="{{ route('like.list') }}"><i class="far fa-heart nav-icon"></i>My likes</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.index', ['id' => Auth::id()]) }}"><i class="far fa-user nav-icon"></i>Public profile</a></li>
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('account.edit')) active @endif" href="{{ route('account.edit') }}"><i class="fas fa-cog nav-icon"></i>Account settings</a></li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link text-danger w-100 text-start"><i class="fas fa-sign-out-alt nav-icon"></i>Log out</button>
                            </form>
                        </li>
                    </ul>
                    @endauth

                    {{-- Desktop: account menu --}}
                    <ul class="navbar-nav align-items-center gap-2 d-none d-lg-flex">
                        @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="avatar avatar-sm">{{ $initial }}</span>
                                {{ Str::limit(Auth::user()->name, 18) }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userMenu">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-store fa-fw me-2"></i>My ads</a></li>
                                <li><a class="dropdown-item" href="{{ route('like.list') }}"><i class="far fa-heart fa-fw me-2"></i>My likes</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.index', ['id' => Auth::id()]) }}"><i class="far fa-user fa-fw me-2"></i>Public profile</a></li>
                                <li><a class="dropdown-item" href="{{ route('account.edit') }}"><i class="fas fa-cog fa-fw me-2"></i>Account settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt fa-fw me-2"></i>{{ __('Log Out') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                        @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Log in</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Sign up</a></li>
                        @endauth
                    </ul>

                    <div class="drawer-cta ms-lg-2">
                        <a href="{{ route('ads') }}" class="btn btn-accent w-100"><i class="fas fa-plus me-1"></i> Post Free Ad</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    @include('layouts.footer')

    {{-- Mobile bottom tab bar --}}
    <nav class="mobile-tabbar d-lg-none" aria-label="Quick navigation">
        <a href="{{ route('index') }}" class="@if(request()->routeIs('index')) active @endif"><i class="fas fa-home"></i><span>Home</span></a>
        <a href="{{ route('listing') }}" class="@if(request()->routeIs('listing', 'product')) active @endif"><i class="fas fa-th-large"></i><span>Browse</span></a>
        <a href="{{ route('ads') }}" class="tabbar-sell" aria-label="Post a free ad"><span class="tabbar-sell-btn"><i class="fas fa-plus"></i></span><span>Sell</span></a>
        <a href="{{ route('like.list') }}" class="@if(request()->routeIs('like.list')) active @endif"><i class="far fa-heart"></i><span>Likes</span></a>
        @auth
            <a href="{{ route('dashboard') }}" class="@if(request()->routeIs('dashboard', 'account.edit', 'ads.edit', 'ads.image')) active @endif"><span class="avatar avatar-xs">{{ $initial }}</span><span>Me</span></a>
        @else
            <a href="{{ route('login') }}" class="@if(request()->routeIs('login', 'register')) active @endif"><i class="far fa-user"></i><span>Log in</span></a>
        @endauth
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    @if(Route::currentRouteName() == 'product')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs" crossorigin="anonymous"></script>
    <script src="{{ url('gallery/jquery.jsgallery.min.js') }}"></script>
    <script nonce="{{ Vite::cspNonce() }}">
    $("body").jsgallery({
        imgSelector: "#carouselSouq img",
        currentImage: 0,
        customHTMLFooter: "",
        bgClickClose: true,
        leftNavHTML: '<i class="fas fa-chevron-circle-left"></i>',
        rightNavHTML: '<i class="fas fa-chevron-circle-right"></i>',
        closeHTML: '<i class="far fa-times-circle"></i>'
    });
    </script>
    @endif
    <script src="{{ asset('js/motion.js') }}?v=1" defer></script>
    @stack('scripts')
</body>
</html>
