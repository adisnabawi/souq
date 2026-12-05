@extends('layouts.main')
@section('title', 'Post your advertisements')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-4">
        <div class="hero h-100">
            <h1 class="h2 mb-3">Post a free ad</h1>
            <p class="mb-4">Students and staff can post ads free of charge. No more paying for advertisements.</p>
            <ul class="list-unstyled small mb-0">
                <li class="mb-2"><i class="fas fa-check me-2"></i>Use a clear, specific title</li>
                <li class="mb-2"><i class="fas fa-check me-2"></i>Set a fair price</li>
                <li class="mb-2"><i class="fas fa-check me-2"></i>Add pictures in the next step</li>
                <li><i class="fas fa-check me-2"></i>Mention the condition honestly</li>
            </ul>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="surface p-4 p-lg-5">
            <div class="d-flex align-items-center gap-2 mb-4 small text-muted-souq">
                <span class="badge text-bg-primary rounded-pill">1</span> Details
                <i class="fas fa-chevron-right mx-1"></i>
                <span class="badge text-bg-light border rounded-pill">2</span> Pictures
            </div>
            <form action="{{ route('ads.submit') }}" method="post">
                @csrf
                @include('partials.ad-form')
                <button type="submit" class="btn btn-primary btn-lg">Continue to pictures <i class="fas fa-arrow-right ms-1"></i></button>
            </form>
        </div>
    </div>
</div>
@endsection
