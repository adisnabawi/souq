@extends('layouts.main')
@section('title', 'Profile on ' . $poster->name)

@section('content')
<div class="row g-4">
    <aside class="col-lg-3">
        <div class="surface p-4 text-center">
            <div class="avatar avatar-lg mx-auto mb-3">{{ Str::upper(Str::substr($poster->name, 0, 1)) }}</div>
            <h1 class="h5 mb-1">{{ $poster->name }}</h1>
            <p class="text-muted-souq small mb-3 text-break">{{ $poster->email }}</p>
            <div class="text-start">
                @include('partials.seller-contact', ['seller' => $poster, 'subject' => 'Souq'])
            </div>
            <hr>
            <div class="small text-muted-souq"><strong class="text-body">{{ $ads->total() }}</strong> {{ Str::plural('ad', $ads->total()) }} posted</div>
        </div>
    </aside>

    <div class="col-lg-9">
        <div class="section-title">
            <h2>Ads by {{ $poster->name }}</h2>
        </div>
        @if($ads->isEmpty())
            <div class="surface empty-state">
                <i class="far fa-folder-open d-block"></i>
                <p class="mb-0">This seller has no ads right now.</p>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 g-3">
                @foreach($ads as $ad)
                    <div class="col">@include('partials.ad-card', ['ad' => $ad])</div>
                @endforeach
            </div>
            <div class="mt-4 d-flex justify-content-center">{{ $ads->links() }}</div>
        @endif
    </div>
</div>
@endsection
