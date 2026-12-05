@extends('layouts.main')
@section('title', 'Edit your advertisements')

@section('content')
<nav aria-label="breadcrumb" class="small">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit {{ Str::limit($ad->ad_title, 30) }}</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="surface p-4 p-lg-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Edit ad</h1>
                <div class="d-flex gap-2">
                    <a href="{{ route('product', ['id' => $ad->ad_id]) }}" class="btn btn-outline-secondary btn-sm"><i class="far fa-eye me-1"></i> View</a>
                    <a href="{{ route('ads.image', ['id' => $ad->ad_id]) }}" class="btn btn-outline-primary btn-sm"><i class="far fa-images me-1"></i> Pictures</a>
                </div>
            </div>
            <form action="{{ route('ads.edit.submit', ['id' => $ad->ad_id]) }}" method="post">
                @csrf
                @include('partials.ad-form', ['ad' => $ad, 'status' => $status])
                <button type="submit" class="btn btn-primary btn-lg"><i class="far fa-save me-1"></i> Save changes</button>
            </form>
        </div>
    </div>
</div>
@endsection
