@extends('layouts.main')
@section('title', 'List of ads')

@php
    $sortOptions = [
        'newest' => 'Newest first',
        'oldest' => 'Oldest first',
        'pricelowtohigh' => 'Price: low to high',
        'pricehightolow' => 'Price: high to low',
    ];
    $currentSort = array_key_exists(request()->query('sort'), $sortOptions) ? request()->query('sort') : 'newest';
@endphp

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $catname?->cat_name ?? 'All categories' }}</h1>
        <p class="text-muted-souq mb-0">
            <strong>{{ number_format($ads->total()) }}</strong> {{ Str::plural('ad', $ads->total()) }}
            in {{ $locname?->loc_name ?? 'All Campus' }}
            @if(request()->filled('q'))
                matching "<strong>{{ request()->query('q') }}</strong>"
            @endif
        </p>
    </div>
    <div class="dropdown">
        <button class="btn btn-outline-secondary bg-white dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-sort-amount-down me-1"></i> {{ $sortOptions[$currentSort] }}
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            @foreach($sortOptions as $value => $label)
                <li><a class="dropdown-item @if($currentSort === $value) active @endif" href="{{ request()->fullUrlWithQuery(['sort' => $value, 'page' => null]) }}">{{ $label }}</a></li>
            @endforeach
        </ul>
    </div>
</div>

<div class="row g-4">
    <aside class="col-lg-3">
        <form action="{{ route('listing') }}" method="get" class="surface filter-card p-3 p-lg-4">
            @if(request()->filled('sort'))
                <input type="hidden" name="sort" value="{{ $currentSort }}">
            @endif

            <div class="mb-3">
                <label for="q" class="form-label">Keyword</label>
                <input type="search" id="q" class="form-control" placeholder="What are you looking for?" name="q" value="{{ request()->query('q') }}">
            </div>

            <div class="mb-3">
                <label for="location" class="form-label">Campus</label>
                <select name="location" id="location" class="form-select">
                    @foreach($locations as $loc)
                        <option value="{{ $loc->loc_id }}" @selected(request()->query('location') == $loc->loc_id)>{{ $loc->loc_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select name="category" id="category" class="form-select" data-subcategory-url="{{ route('subcategory') }}" data-subcategory-target="subcategory">
                    <option value="">All categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->cat_id }}" @selected(request()->query('category') == $cat->cat_id)>{{ $cat->cat_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3" data-subcategory-wrapper hidden>
                <label for="subcategory" class="form-label">Sub-category</label>
                <select class="form-select" name="subcategory" id="subcategory" data-placeholder="All sub-categories" data-selected="{{ request()->query('subcategory') }}"></select>
            </div>

            <div class="mb-4">
                <label class="form-label">Price (RM)</label>
                <div class="input-group">
                    <input type="number" class="form-control" placeholder="Min" name="minprice" min="0" step="any" value="{{ request()->query('minprice') }}" aria-label="Minimum price">
                    <span class="input-group-text">-</span>
                    <input type="number" class="form-control" placeholder="Max" name="maxprice" min="0" step="any" value="{{ request()->query('maxprice') }}" aria-label="Maximum price">
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Apply filters</button>
                @if(request()->hasAny(['q', 'location', 'category', 'subcategory', 'minprice', 'maxprice']))
                    <a href="{{ route('listing') }}" class="btn btn-link text-muted-souq">Clear all</a>
                @endif
            </div>
        </form>
    </aside>

    <div class="col-lg-9">
        @if($ads->isEmpty())
            <div class="surface empty-state">
                <i class="fas fa-search d-block"></i>
                <h5 class="text-body">No ads found</h5>
                <p class="mb-3">Try different keywords or remove some filters.</p>
                <a href="{{ route('listing') }}" class="btn btn-outline-primary">Show all ads</a>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 g-3">
                @foreach($ads as $ad)
                    <div class="col">@include('partials.ad-card', ['ad' => $ad])</div>
                @endforeach
            </div>
            <div class="mt-4 d-flex justify-content-center">
                {{ $ads->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/subcategory.js') }}"></script>
@endpush
