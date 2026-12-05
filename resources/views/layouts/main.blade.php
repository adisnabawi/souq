<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ url('logo_crop.png') }}" type="image/png" sizes="16x16">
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
    <script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property=60cabe7a8df958001949753f&product=inline-share-buttons" async="async"></script>
    @endif
    <link rel="stylesheet" href="{{ asset('css/main.css') }}?v=2">
</head>
<body>
    <nav class="navbar navbar-expand-lg souq-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('index') }}">
                <img src="{{ url('logo.png') }}" alt="Souq" height="40">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('listing')) active @endif" href="{{ route('listing') }}">Browse</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('howto')) active @endif" href="{{ route('howto') }}">How To</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="https://bookshop.iium.edu.my" target="_blank" rel="noopener">Bookshop</a>
                    </li>
                </ul>

                @unless(request()->routeIs('index', 'listing'))
                <form class="d-flex nav-search flex-grow-1 me-lg-3 mb-2 mb-lg-0" action="{{ route('listing') }}" method="get" role="search">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input class="form-control border-start-0" type="search" name="q" placeholder="Search ads..." aria-label="Search ads">
                    </div>
                </form>
                @endunless

                <ul class="navbar-nav align-items-lg-center gap-lg-2">
                    @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="avatar" style="width:30px;height:30px;font-size:.8rem">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</span>
                            {{ Str::limit(Auth::user()->name, 18) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="userMenu">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-th-large fa-fw me-2"></i>My Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('like.list') }}"><i class="far fa-heart fa-fw me-2"></i>My Likes</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.index', ['id' => Auth::id()]) }}"><i class="far fa-user fa-fw me-2"></i>Public Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('account.edit') }}"><i class="fas fa-cog fa-fw me-2"></i>Account Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt fa-fw me-2"></i>{{ __('Log Out') }}</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @endauth
                    @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Log in</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Sign up</a></li>
                    @endguest
                    <li class="nav-item">
                        <a href="{{ route('ads') }}" class="btn btn-accent"><i class="far fa-edit me-1"></i> Post Free Ad</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    @if(Route::currentRouteName() == 'product')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha384-1H217gwSVyLSIfaLxHbE7dRb3v4mYCKbpQvzx0cegeju1MVsGrX5xXxAvs/HgeFs" crossorigin="anonymous"></script>
    <script src="{{ url('gallery/jquery.jsgallery.min.js') }}"></script>
    <script>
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
    @stack('scripts')
</body>
</html>
