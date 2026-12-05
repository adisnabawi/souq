@extends('layouts.main')
@section('title', 'Welcome to SOUQ')

@section('content')
<section class="hero mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7 hero-copy">
            <span class="badge rounded-pill text-bg-light text-uppercase fw-semibold mb-3">Free for the community</span>
            <h1 class="mb-3">Buy and sell around campus, free.</h1>
            <p class="lead mb-4">Students and staff post ads for free. Find textbooks, gadgets, fashion and services from people near you.</p>

            <form action="{{ route('listing') }}" method="get" class="hero-search d-flex gap-2" role="search">
                <span class="d-flex align-items-center ps-2 text-muted"><i class="fas fa-search"></i></span>
                <input type="search" name="q" class="form-control form-control-lg" placeholder="What are you looking for?" aria-label="Search ads">
                <button class="btn btn-primary px-4" type="submit">Search</button>
            </form>

            <div class="d-flex gap-4 mt-4">
                <div class="hero-stat"><strong>{{ number_format($stats['ads']) }}</strong> active ads</div>
                <div class="hero-stat"><strong>{{ number_format($stats['sellers']) }}</strong> sellers</div>
                <div class="hero-stat"><strong>RM 0</strong> to post</div>
            </div>
        </div>
        <div class="col-lg-5 text-center d-none d-lg-block">
            <div class="hero-showcase" aria-hidden="true">
                <span class="hero-orbit"></span>
                <span class="hero-chip" style="--x: 6%; --y: 14%; --d: 0s"><i class="fas fa-book"></i> Books</span>
                <span class="hero-chip" style="--x: 64%; --y: 4%; --d: -1.2s"><i class="fas fa-laptop"></i> Gadgets</span>
                <span class="hero-chip" style="--x: 70%; --y: 72%; --d: -2.4s"><i class="fas fa-tshirt"></i> Fashion</span>
                <span class="hero-chip" style="--x: 0%; --y: 70%; --d: -3.1s"><i class="fas fa-tools"></i> Services</span>
                <div class="hero-badge">
                    <x-logo :size="132" :wordmark="false" intro float />
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('ads') }}" class="btn btn-accent btn-lg"><i class="far fa-edit me-1"></i> Post your ad now</a>
            </div>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="section-title" data-reveal>
        <div>
            <h2>Browse categories</h2>
            <p>From books and stationery to laptops and beyond</p>
        </div>
    </div>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 g-3">
        @foreach($cats as $cat)
        <div class="col">
            <a href="{{ route('listing', ['category' => $cat->cat_id]) }}" class="surface category-tile h-100" data-reveal>
                <span class="icon"><img src="{{ url($cat->cat_image) }}" alt=""></span>
                {{ $cat->cat_name }}
            </a>
        </div>
        @endforeach
        <div class="col">
            <a href="{{ route('listing') }}" class="surface category-tile h-100" data-reveal>
                <span class="icon"><img src="{{ url('more.png') }}" alt=""></span>
                All categories
            </a>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="section-title" data-reveal>
        <div>
            <h2>Fresh listings</h2>
            <p>The latest ads from the community</p>
        </div>
        <a href="{{ route('listing') }}" class="btn btn-outline-primary btn-sm">View all <i class="fas fa-arrow-right ms-1"></i></a>
    </div>

    @if($products->isEmpty())
        <div class="surface empty-state">
            <i class="far fa-folder-open d-block"></i>
            <p class="mb-3">No ads yet. Be the first to post one!</p>
            <a href="{{ route('ads') }}" class="btn btn-primary">Post a free ad</a>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            @foreach($products as $ad)
                <div class="col">@include('partials.ad-card', ['ad' => $ad])</div>
            @endforeach
        </div>
    @endif
</section>

<section class="surface p-4 p-lg-5" data-reveal>
    <div class="section-title">
        <div>
            <h2>How Souq works</h2>
            <p>Three steps to sell something you no longer need</p>
        </div>
        <a href="{{ route('howto') }}" class="btn btn-outline-primary btn-sm">Read the guide</a>
    </div>
    <div class="row g-4">
        <div class="col-md-4 d-flex gap-3" data-reveal>
            <span class="step-number">1</span>
            <div><h5 class="mb-1">Create an account</h5><p class="text-muted-souq mb-0">Sign up with your email. It's free.</p></div>
        </div>
        <div class="col-md-4 d-flex gap-3" data-reveal>
            <span class="step-number">2</span>
            <div><h5 class="mb-1">Post your ad</h5><p class="text-muted-souq mb-0">Add a title, price, category and a few clear pictures.</p></div>
        </div>
        <div class="col-md-4 d-flex gap-3" data-reveal>
            <span class="step-number">3</span>
            <div><h5 class="mb-1">Meet and deal</h5><p class="text-muted-souq mb-0">Buyers contact you. Meet on campus and mark the ad as sold.</p></div>
        </div>
    </div>
</section>
@endsection
