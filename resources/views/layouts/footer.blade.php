<footer class="souq-footer">
    <div class="container">
        <div class="footer-cta" data-reveal>
            <div class="d-flex align-items-center gap-3">
                <span class="footer-cta-icon"><i class="fas fa-tag"></i></span>
                <div>
                    <h2 class="h5 mb-1">Got something you no longer need?</h2>
                    <p class="mb-0">Post it on Souq in a minute. It's free, always.</p>
                </div>
            </div>
            <a href="{{ route('ads') }}" class="btn btn-accent"><i class="far fa-edit me-1"></i> Post a free ad</a>
        </div>

        <div class="row g-4 g-lg-5 py-5">
            <div class="col-lg-4">
                <a href="{{ route('index') }}" class="d-inline-block mb-3 text-decoration-none" aria-label="Souq home">
                    <x-logo :size="36" />
                </a>
                <p class="footer-blurb">A free marketplace for the community. Buy, sell and offer services to people around your campus.</p>
                <nav class="footer-quick" aria-label="Footer">
                    <a href="{{ route('listing') }}"><i class="fas fa-store"></i> Browse ads</a>
                    <a href="{{ route('howto') }}"><i class="far fa-question-circle"></i> How To</a>
                    <a href="{{ route('howto') }}#safety"><i class="fas fa-shield-alt"></i> Safety tips</a>
                    <a href="{{ route('howto') }}#faq"><i class="far fa-comments"></i> FAQ</a>
                </nav>
            </div>

            <div class="col-lg-8">
                <h2 class="footer-heading">Categories</h2>

                {{-- Desktop: every category with its sub-categories --}}
                <div class="row row-cols-3 g-4 d-none d-lg-flex">
                    @foreach($categories as $cat)
                        <div class="col">
                            <a href="{{ route('listing', ['category' => $cat->cat_id]) }}" class="footer-cat">
                                <span class="footer-cat-icon"><img src="{{ url($cat->cat_image) }}" alt=""></span>
                                {{ $cat->cat_name }}
                            </a>
                            <ul class="list-unstyled footer-subs">
                                @foreach($cat->subcategory as $sub)
                                    <li><a href="{{ route('listing', ['category' => $cat->cat_id, 'subcategory' => $sub->sub_id]) }}">{{ $sub->sub_name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>

                {{-- Mobile: collapsible sections --}}
                <div class="footer-accordion d-lg-none">
                    @foreach($categories as $cat)
                        <details>
                            <summary>
                                <span class="footer-cat-icon"><img src="{{ url($cat->cat_image) }}" alt=""></span>
                                <span class="flex-grow-1">{{ $cat->cat_name }}</span>
                                <i class="fas fa-chevron-down footer-chevron"></i>
                            </summary>
                            <div class="footer-chips">
                                <a href="{{ route('listing', ['category' => $cat->cat_id]) }}" class="is-all">All {{ $cat->cat_name }}</a>
                                @foreach($cat->subcategory as $sub)
                                    <a href="{{ route('listing', ['category' => $cat->cat_id, 'subcategory' => $sub->sub_id]) }}">{{ $sub->sub_name }}</a>
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container py-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
            <div>&copy; {{ date('Y') }} Souq. Made for the IIUM community.</div>
            <div>Developed by <span class="fw-semibold text-body">Adis Nabawi</span></div>
        </div>
    </div>
</footer>
