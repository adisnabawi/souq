{{-- Grid card for one ad. Expects $ad with image, status and likes loaded; location is optional. --}}
<article class="surface ad-card" data-reveal>
    <div class="ad-thumb">
        @if($ad->image->isNotEmpty())
            <img src="{{ url('storage/' . $ad->image->first()->im_url) }}" alt="{{ $ad->ad_title }}" loading="lazy">
        @else
            <img src="{{ url('empty.jpeg') }}" alt="No picture" loading="lazy">
        @endif

        @if($ad->stat_id != 1 && $ad->status)
            <span class="ad-badge status-{{ $ad->stat_id }}">{{ $ad->status->stat_name }}</span>
        @endif

        @if($ad->image->count() > 1)
            <span class="ad-photos"><i class="far fa-images me-1"></i>{{ $ad->image->count() }}</span>
        @endif

        @include('partials.like-button', ['ad' => $ad])
    </div>
    <div class="ad-body">
        <div class="ad-price">{{ $ad->formatted_price }}</div>
        <a href="{{ route('product', ['id' => $ad->ad_id]) }}" class="ad-title">{{ $ad->ad_title }}</a>
        <div class="ad-meta d-flex justify-content-between gap-2">
            <span class="text-truncate">
                @if($ad->relationLoaded('location') && $ad->location)
                    <i class="fas fa-map-marker-alt me-1"></i>{{ $ad->location->loc_name }}
                @elseif($ad->relationLoaded('category') && $ad->category)
                    <i class="fas fa-tag me-1"></i>{{ $ad->category->cat_name }}
                @endif
            </span>
            <span class="text-nowrap">{{ $ad->created_at?->diffForHumans(short: true) }}</span>
        </div>
    </div>
</article>
