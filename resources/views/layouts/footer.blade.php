<footer class="souq-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <img src="{{ url('logo.png') }}" alt="Souq" class="footer-logo mb-3" style="height:48px">
                <p class="mb-3">A free marketplace for the community. Buy, sell and offer services to people around your campus.</p>
                <a href="{{ route('ads') }}" class="btn btn-accent btn-sm"><i class="far fa-edit me-1"></i> Post a free ad</a>
            </div>
            <div class="col-lg-8">
                <div class="row g-4">
                    @foreach($category as $cats)
                    <div class="col-sm-4">
                        @foreach($cats as $cat)
                            <h6><a href="{{ route('listing', ['category' => $cat->cat_id]) }}">{{ $cat->cat_name }}</a></h6>
                            <ul class="list-unstyled small mb-4">
                            @foreach($cat->subcategory as $sub)
                                <li class="mb-1"><a href="{{ route('listing', ['category' => $cat->cat_id, 'subcategory' => $sub->sub_id]) }}">{{ $sub->sub_name }}</a></li>
                            @endforeach
                            </ul>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container py-3 d-flex flex-column flex-md-row justify-content-between gap-2">
            <div class="d-flex gap-3">
                <a href="{{ route('howto') }}">How To</a>
                <a href="{{ route('howto') }}#safety">Safety tips</a>
                <a href="{{ route('howto') }}#faq">FAQ</a>
            </div>
            <div>Developed by <a href="https://adisazizan.xyz" target="_blank" rel="noopener">Adis Nabawi</a> for the IIUM Community &copy; {{ date('Y') }}</div>
        </div>
    </div>
</footer>
