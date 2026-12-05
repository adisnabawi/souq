{{--
    Contact buttons for a seller. The phone number is only rendered for
    signed-in users; guests are asked to log in instead.
    Expects $seller (User) and optional $subject (string).
--}}
@php($subject = $subject ?? 'Souq')
<div class="d-grid gap-2">
    @auth
        @if($seller->phone)
            <div class="d-flex align-items-center gap-2 p-2 rounded-3 border bg-light">
                <i class="fas fa-phone-alt text-primary ms-1"></i>
                <span class="fw-semibold">{{ $seller->phone }}</span>
            </div>
            <div class="d-flex gap-2">
                <a href="tel:+{{ $seller->phoneDigits() }}" class="btn btn-primary flex-fill"><i class="fas fa-phone-alt me-1"></i> Call</a>
                <a href="https://wa.me/{{ $seller->phoneDigits() }}?text={{ rawurlencode('Hi, I saw your ad on ' . $subject) }}" target="_blank" rel="noopener" class="btn btn-success flex-fill"><i class="fab fa-whatsapp me-1"></i> WhatsApp</a>
            </div>
        @else
            <div class="small text-muted-souq"><i class="fas fa-phone-slash me-1"></i> No phone number provided.</div>
        @endif
    @else
        <a href="{{ route('login') }}" class="btn btn-outline-primary"><i class="fas fa-lock me-1"></i> Log in to see phone number</a>
    @endauth
    <a href="mailto:{{ $seller->email }}?subject={{ rawurlencode($subject) }}" class="btn btn-outline-secondary"><i class="far fa-envelope me-1"></i> Email seller</a>
</div>
