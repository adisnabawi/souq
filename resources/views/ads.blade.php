@extends('layouts.main')
@section('title', 'Post your advertisements')

@section('content')
<div class="row">
    <div class="col-md-4">
        <h1>SOUQ: Post your advertisements</h1>
        <h4>A marketplace for IIUM Community</h4>
        <p>Students and staff can post their ads free of charge. No more paying for advertisements</p>
    </div>
    <div class="col-md-8">
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif
        @foreach ($errors->all() as $error)
            <div class="alert alert-danger">
                {{ $error }}
            </div>
        @endforeach
        <form action="{{ route('ads.submit') }}" method="post">
        @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" placeholder="Product name" name="title" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price (RM)</label>
                <input type="text" class="form-control" placeholder="100.00" name="price" required>
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" aria-label="category" name="category" required data-subcategory-url="{{ route('subcategory') }}" data-subcategory-target="subcategory">
                    @foreach($cats as $cat)
                    <option value="{{ $cat->cat_id}}">{{ $cat->cat_name }}</option>                    
                    @endforeach
                </select>
            </div>
            <div class="mb-3" data-subcategory-wrapper hidden>
                <label for="subcategory" class="form-label">Sub-Category</label>
                <select class="form-select" aria-label="subcategory" name="subcategory" id="subcategory"></select>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <select class="form-select" name="location" required>
                    @foreach($locations as $loc)
                    <option value="{{ $loc->loc_id}}">{{ $loc->loc_name }}</option>                    
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="" rows="3" name="description" required></textarea>
            </div>
            <div class="mb-3">
                <input type="submit" class="btn btn-primary" value="Post Advertisement">
            </div>
        </form>
    </div>
</div>
<script src="{{ asset('js/subcategory.js') }}"></script>

@endsection