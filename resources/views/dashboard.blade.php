@extends('layouts.main')
@section('title', 'My Dashboard')

@section('content')
<nav aria-label="breadcrumb" class="small">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
</nav>

<div class="row g-4">
    <aside class="col-lg-3">
        <div class="surface p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="avatar">{{ Str::upper(Str::substr(Auth::user()->name, 0, 1)) }}</div>
                <div class="min-w-0">
                    <div class="fw-bold text-truncate">{{ Auth::user()->name }}</div>
                    <div class="small text-muted-souq text-truncate">{{ Auth::user()->email }}</div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <a href="{{ route('ads') }}" class="btn btn-accent"><i class="far fa-edit me-1"></i> Post a new ad</a>
                <a href="{{ route('like.list') }}" class="btn btn-outline-primary"><i class="far fa-heart me-1"></i> My likes</a>
                <a href="{{ route('account.edit') }}" class="btn btn-outline-secondary"><i class="fas fa-cog me-1"></i> Account settings</a>
                <a href="{{ route('profile.index', ['id' => Auth::id()]) }}" class="btn btn-link text-muted-souq">View public profile</a>
            </div>
        </div>
    </aside>

    <div class="col-lg-9">
        <div class="section-title">
            <div>
                <h1 class="h3 mb-1">My ads</h1>
                <p>{{ $products->total() }} {{ Str::plural('ad', $products->total()) }} in total</p>
            </div>
        </div>

        @unless(Auth::user()->phone)
            <div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2">
                <span><i class="fas fa-phone-alt me-1"></i> Add a phone number so signed-in buyers can call or WhatsApp you.</span>
                <a href="{{ route('account.edit') }}" class="btn btn-sm btn-primary">Add phone number</a>
            </div>
        @endunless

        @if (session('status'))
            <div class="alert alert-success"><i class="fas fa-check-circle me-1"></i> {{ session('status') }}</div>
        @endif

        @if (request()->query('verified'))
            <div class="alert alert-success">Your email address has been verified.</div>
        @endif

        @forelse($products as $product)
        <div class="surface mb-3 overflow-hidden">
            <div class="row g-0 align-items-center">
                <div class="col-sm-3">
                    <a href="{{ route('product', ['id' => $product->ad_id]) }}" class="d-block position-relative" style="aspect-ratio: 4/3; background:#eef2f6">
                        <img src="{{ $product->image->isNotEmpty() ? url('storage/' . $product->image->first()->im_url) : url('empty.jpeg') }}" alt="{{ $product->ad_title }}" class="w-100 h-100" style="object-fit:cover">
                        @if($product->stat_id != 1 && $product->status)
                            <span class="ad-badge status-{{ $product->stat_id }}">{{ $product->status->stat_name }}</span>
                        @endif
                    </a>
                </div>
                <div class="col-sm-9">
                    <div class="p-3 p-lg-4 d-flex flex-column flex-md-row justify-content-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('product', ['id' => $product->ad_id]) }}" class="listing-title"><h5 class="mb-1 text-truncate">{{ $product->ad_title }}</h5></a>
                            <div class="fw-bold text-primary mb-2">{{ $product->formatted_price }}</div>
                            <span class="badge rounded-pill text-bg-light border">{{ $product->category?->cat_name }}</span>
                            <span class="small text-muted-souq ms-2"><i class="far fa-clock me-1"></i>{{ $product->created_at?->diffForHumans() }}</span>
                        </div>
                        <div class="d-flex gap-2 align-self-md-center flex-shrink-0">
                            <a href="{{ route('ads.edit', ['id' => $product->ad_id]) }}" class="btn btn-outline-primary btn-sm"><i class="far fa-edit me-1"></i> Edit</a>
                            <a href="{{ route('ads.image', ['id' => $product->ad_id]) }}" class="btn btn-outline-secondary btn-sm"><i class="far fa-images me-1"></i> Pictures</a>
                            <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteAdModal" data-action="{{ route('ads.destroy', ['id' => $product->ad_id]) }}" data-title="{{ $product->ad_title }}"><i class="far fa-trash-alt me-1"></i> Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="surface empty-state">
            <i class="far fa-folder-open d-block"></i>
            <h5 class="text-body">You haven't posted any ads yet</h5>
            <p class="mb-3">It's free and only takes a minute.</p>
            <a href="{{ route('ads') }}" class="btn btn-primary">Post your first ad</a>
        </div>
        @endforelse

        <div class="mt-3 d-flex justify-content-center">{{ $products->links() }}</div>
    </div>
</div>

@include('partials.delete-ad-modal')
@endsection
