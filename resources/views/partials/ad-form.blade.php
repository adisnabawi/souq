{{-- Shared fields for creating and editing an ad. $ad is null when creating. --}}
@php
    $ad = $ad ?? null;
    $selectedCategory = old('category', $ad?->cat_id);
@endphp

@if (session('status'))
    <div class="alert alert-success"><i class="fas fa-check-circle me-1"></i> {{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Please fix the following:</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@isset($status)
<div class="mb-3">
    <label for="status" class="form-label fw-semibold">Status</label>
    <select class="form-select" id="status" name="status" required>
        @foreach($status as $stat)
            <option value="{{ $stat->stat_id }}" @selected(old('status', $ad?->stat_id) == $stat->stat_id)>{{ $stat->stat_name }}</option>
        @endforeach
    </select>
    <div class="form-text">Set to "Withdrawn" to hide the ad from everyone else.</div>
</div>
@endisset

<div class="mb-3">
    <label for="title" class="form-label fw-semibold">Title</label>
    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" maxlength="200" placeholder="e.g. Calculus textbook, 3rd edition" value="{{ old('title', $ad?->ad_title) }}" required>
</div>

<div class="mb-3">
    <label for="price" class="form-label fw-semibold">Price</label>
    <div class="input-group">
        <span class="input-group-text">RM</span>
        <input type="text" inputmode="decimal" class="form-control @error('price') is-invalid @enderror" id="price" name="price" placeholder="100.00" value="{{ old('price', $ad?->ad_price) }}" required>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="category" class="form-label fw-semibold">Category</label>
        <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required data-subcategory-url="{{ route('subcategory') }}" data-subcategory-target="subcategory">
            @foreach($cats as $cat)
                <option value="{{ $cat->cat_id }}" @selected($selectedCategory == $cat->cat_id)>{{ $cat->cat_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6" data-subcategory-wrapper hidden>
        <label for="subcategory" class="form-label fw-semibold">Sub-category</label>
        <select class="form-select @error('subcategory') is-invalid @enderror" id="subcategory" name="subcategory" required data-selected="{{ old('subcategory', $ad?->sub_id) }}"></select>
    </div>
</div>

<div class="mb-3">
    <label for="location" class="form-label fw-semibold">Campus</label>
    <select class="form-select @error('location') is-invalid @enderror" id="location" name="location" required>
        @foreach($locations as $loc)
            <option value="{{ $loc->loc_id }}" @selected(old('location', $ad?->loc_id) == $loc->loc_id)>{{ $loc->loc_name }}</option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label for="description" class="form-label fw-semibold">Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" rows="6" name="description" maxlength="5000" placeholder="Condition, reason for selling, how to contact you..." required>{{ old('description', $ad?->ad_description) }}</textarea>
</div>

@push('scripts')
<script src="{{ asset('js/subcategory.js') }}"></script>
@endpush
