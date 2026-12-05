@extends('layouts.main')
@section('title', $product->ad_title)
@if($product->image->isNotEmpty())
    @section('image', url('storage/' . $product->image[0]->im_url))
@else
    @section('image', url('empty.jpeg'))
@endif
@section('description', $product->ad_title . ' (' . $product->category?->cat_name . ')')

@section('content')
<nav aria-label="breadcrumb" class="small">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('listing', ['category' => $product->cat_id]) }}">{{ $product->category?->cat_name }}</a></li>
        @if($product->subcategory)
            <li class="breadcrumb-item"><a href="{{ route('listing', ['category' => $product->cat_id, 'subcategory' => $product->sub_id]) }}">{{ $product->subcategory->sub_name }}</a></li>
        @endif
        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($product->ad_title, 30) }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="surface p-2 position-relative product-gallery">
            @if($product->image->isNotEmpty())
                <div id="carouselSouq" class="carousel slide" data-bs-ride="carousel">
                    @if($product->image->count() > 1)
                    <div class="carousel-indicators">
                        @foreach($product->image as $image)
                            <button type="button" data-bs-target="#carouselSouq" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}" @if($loop->first) aria-current="true" @endif aria-label="Picture {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                    @endif
                    <div class="carousel-inner">
                        @foreach($product->image as $image)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <img src="{{ url('storage/' . $image->im_url) }}" class="d-block w-100" alt="{{ $product->ad_title }} - picture {{ $loop->iteration }}">
                            </div>
                        @endforeach
                    </div>
                    @if($product->image->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselSouq" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselSouq" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                    @endif
                </div>
            @else
                <div class="carousel-inner">
                    <img src="{{ url('empty.jpeg') }}" class="d-block w-100" style="height:460px;object-fit:contain" alt="No picture">
                </div>
            @endif

            @if($product->stat_id != 1 && $product->status)
                <span class="ad-badge status-{{ $product->stat_id }}" style="font-size:.9rem">{{ $product->status->stat_name }}</span>
            @endif
            @include('partials.like-button', ['ad' => $product, 'class' => 'like-bigger'])
        </div>

        <div class="surface p-4 mt-4">
            <h2 class="h5 mb-3">Description</h2>
            <p class="mb-0" style="white-space: normal">{!! nl2br(e($product->ad_description)) !!}</p>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="surface p-4 mb-4">
            <h1 class="h4 mb-2">{{ $product->ad_title }}</h1>
            <div class="product-price mb-2">{{ $product->formatted_price }}</div>
            <div class="small text-muted-souq mb-3">
                <i class="far fa-clock me-1"></i>
                @if($product->created_at->isToday())
                    Today, {{ $product->created_at->format('h:iA') }}
                @else
                    Listed {{ $product->created_at->format('M d, Y') }}
                @endif
                <span class="mx-2">&middot;</span>
                <i class="far fa-heart me-1"></i>{{ $totallike }} {{ Str::plural('like', $totallike) }}
            </div>

            <dl class="row detail-list small">
                <dt class="col-5">Category</dt>
                <dd class="col-7">{{ $product->category?->cat_name }}</dd>
                <dt class="col-5">Sub-category</dt>
                <dd class="col-7">{{ $product->subcategory?->sub_name ?? '-' }}</dd>
                <dt class="col-5">Location</dt>
                <dd class="col-7">{{ $product->location?->loc_name ?? '-' }}</dd>
                <dt class="col-5">Status</dt>
                <dd class="col-7">{{ $product->status?->stat_name }}</dd>
            </dl>

            @auth
                @if(Auth::id() === $product->user_id)
                    <a href="{{ route('ads.edit', ['id' => $product->ad_id]) }}" class="btn btn-outline-primary w-100"><i class="far fa-edit me-1"></i> Edit this ad</a>
                @endif
            @endauth
        </div>

        @if($product->poster)
        <div class="surface p-4 mb-4">
            <div class="small text-uppercase fw-semibold text-muted-souq mb-3">Seller</div>
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="seller-avatar">{{ Str::upper(Str::substr($product->poster->name, 0, 1)) }}</div>
                <div class="min-w-0">
                    <a href="{{ route('profile.index', ['id' => $product->poster->id]) }}" class="fw-bold d-block text-truncate">{{ $product->poster->name }}</a>
                    <span class="small text-muted-souq text-break">{{ $product->poster->email }}</span>
                </div>
            </div>
            <a href="mailto:{{ $product->poster->email }}?subject={{ rawurlencode('Souq: ' . $product->ad_title) }}" class="btn btn-primary w-100"><i class="far fa-envelope me-1"></i> Contact seller</a>
        </div>
        @endif

        <div class="surface p-4">
            <div class="small text-uppercase fw-semibold text-muted-souq mb-3">Share this ad</div>
            <div class="sharethis-inline-share-buttons"
                 data-title="Souq - {{ $product->ad_title }}"
                 data-image="{{ $product->image->isNotEmpty() ? url('storage/' . $product->image[0]->im_url) : url('empty.jpeg') }}"></div>
        </div>
    </div>
</div>

@if($others->isNotEmpty())
<section class="mt-5">
    <div class="section-title">
        <h2>You may also like</h2>
        <a href="{{ route('listing', ['category' => $product->cat_id]) }}" class="btn btn-outline-primary btn-sm">More in {{ $product->category?->cat_name }}</a>
    </div>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        @foreach($others as $ad)
            <div class="col">@include('partials.ad-card', ['ad' => $ad])</div>
        @endforeach
    </div>
</section>
@endif
@endsection
