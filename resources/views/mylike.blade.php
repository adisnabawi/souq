@extends('layouts.main')
@section('title', 'My Likes')

@section('content')
<div class="section-title">
    <div>
        <h1 class="h3 mb-1"><i class="fas fa-heart text-danger me-2"></i>My Likes</h1>
        <p>Ads you've saved, {{ Auth::user()->name }}</p>
    </div>
    <a href="{{ route('listing') }}" class="btn btn-outline-primary btn-sm">Browse more ads</a>
</div>

@if($ads->isEmpty())
    <div class="surface empty-state">
        <i class="far fa-heart d-block"></i>
        <h5 class="text-body">No likes yet</h5>
        <p class="mb-3">Tap the heart on any ad to save it here.</p>
        <a href="{{ route('listing') }}" class="btn btn-primary">Browse ads</a>
    </div>
@else
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        @foreach($ads as $like)
            <div class="col">@include('partials.ad-card', ['ad' => $like->ads])</div>
        @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">{{ $ads->links() }}</div>
@endif
@endsection
