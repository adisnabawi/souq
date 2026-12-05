{{-- Heart toggle for an ad. Expects $ad with the "likes" relation loaded. --}}
@auth
    @if($ad->likes)
        <form action="{{ route('unlikes') }}" method="post">
            @csrf
            <input type="hidden" name="likeid" value="{{ $ad->likes->like_id }}">
            <button type="submit" class="likebtn liked {{ $class ?? '' }}" aria-label="Remove from likes" title="Remove from likes">
                <i class="fas fa-heart"></i>
            </button>
        </form>
    @else
        <form action="{{ route('likes') }}" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $ad->ad_id }}">
            <button type="submit" class="likebtn {{ $class ?? '' }}" aria-label="Add to likes" title="Add to likes">
                <i class="far fa-heart"></i>
            </button>
        </form>
    @endif
@else
    <a href="{{ route('login') }}" class="likebtn {{ $class ?? '' }}" aria-label="Log in to like this ad" title="Log in to like this ad">
        <i class="far fa-heart"></i>
    </a>
@endauth
