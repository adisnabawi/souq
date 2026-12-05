@extends('layouts.main')
@section('title', 'Upload pictures')

@section('content')
<nav aria-label="breadcrumb" class="small">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('index') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active" aria-current="page">Pictures - {{ Str::limit($ad->ad_title, 30) }}</li>
    </ol>
</nav>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="surface p-4 p-lg-5">
            <div class="d-flex align-items-center gap-2 mb-3 small text-muted-souq">
                <span class="badge text-bg-light border rounded-pill"><i class="fas fa-check"></i></span> Details
                <i class="fas fa-chevron-right mx-1"></i>
                <span class="badge text-bg-primary rounded-pill">2</span> Pictures
            </div>
            <h1 class="h3 mb-1">{{ $ad->ad_title }}</h1>
            <p class="text-muted-souq mb-4">{{ $imgs->count() }} of 10 pictures. The first picture is used as the cover.</p>

            @if (session('status'))
                <div class="alert alert-success"><i class="fas fa-check-circle me-1"></i> {{ session('status') }}</div>
            @endif
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
            @endforeach

            @if($imgs->isNotEmpty())
            <div class="row row-cols-2 row-cols-md-4 g-3 mb-4">
                @foreach($imgs as $img)
                <div class="col">
                    <div class="position-relative rounded-3 overflow-hidden border" style="aspect-ratio: 1">
                        <img src="{{ url('storage/' . $img->im_url) }}" alt="Picture {{ $loop->iteration }}" class="w-100 h-100" style="object-fit:cover">
                        @if($loop->first)
                            <span class="badge text-bg-primary position-absolute top-0 start-0 m-2">Cover</span>
                        @endif
                        <form action="{{ route('ads.image.delete', ['id' => $img->im_id]) }}" method="post" class="position-absolute top-0 end-0 m-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light btn-sm text-danger shadow-sm" aria-label="Delete picture" title="Delete picture"><i class="far fa-trash-alt"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            @if($imgs->count() < 10)
            <form action="{{ route('ads.submit.image', ['id' => $ad->ad_id]) }}" method="post" enctype="multipart/form-data" class="p-4 rounded-3 border border-2 border-dashed mb-4" style="border-style: dashed !important; background:#f8fafc">
                @csrf
                <label for="image" class="form-label fw-semibold"><i class="fas fa-cloud-upload-alt text-primary me-1"></i> Add a picture</label>
                <div class="input-group">
                    <input type="file" class="form-control" id="image" name="image" accept="image/png,image/jpeg" required>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
                <div class="form-text">JPG or PNG, up to 5 MB.</div>
            </form>
            @endif

            <div class="d-flex flex-wrap justify-content-between gap-2">
                <a href="{{ route('ads.edit', ['id' => $ad->ad_id]) }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Back to details</a>
                <a href="{{ route('product', ['id' => $ad->ad_id]) }}" class="btn btn-primary"><i class="fas fa-check me-1"></i> Done, view my ad</a>
            </div>
        </div>
    </div>
</div>
@endsection
