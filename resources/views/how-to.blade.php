@extends('layouts.main')
@section('title', 'How To')
@section('description', 'How to buy and sell on Souq, the free community marketplace.')

@section('content')
<section class="hero mb-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-2">How to use Souq</h1>
            <p class="lead mb-0">Everything you need to post your first ad, find a great deal and trade safely on campus.</p>
        </div>
    </div>
</section>

<div class="row g-4">
    <aside class="col-lg-3 d-none d-lg-block">
        <nav class="surface p-3 sticky-top" style="top: 90px">
            <div class="small text-uppercase fw-semibold text-muted-souq mb-2">On this page</div>
            <ul class="nav flex-column small">
                <li class="nav-item"><a class="nav-link px-0" href="#selling">Selling</a></li>
                <li class="nav-item"><a class="nav-link px-0" href="#buying">Buying</a></li>
                <li class="nav-item"><a class="nav-link px-0" href="#statuses">Ad statuses</a></li>
                <li class="nav-item"><a class="nav-link px-0" href="#safety">Safety tips</a></li>
                <li class="nav-item"><a class="nav-link px-0" href="#faq">FAQ</a></li>
            </ul>
        </nav>
    </aside>

    <div class="col-lg-9">
        <section id="selling" class="surface p-4 p-lg-5 mb-4">
            <h2 class="h3 mb-4"><i class="fas fa-store text-primary me-2"></i>Selling an item or service</h2>

            <div class="d-flex gap-3 mb-4">
                <span class="step-number">1</span>
                <div>
                    <h5 class="mb-1">Create a free account</h5>
                    <p class="text-muted-souq mb-0">
                        <a href="{{ route('register') }}">Sign up</a> with your name and email address, or
                        <a href="{{ route('login') }}">log in</a> if you already have an account.
                    </p>
                </div>
            </div>
            <div class="d-flex gap-3 mb-4">
                <span class="step-number">2</span>
                <div>
                    <h5 class="mb-1">Click "Post Free Ad"</h5>
                    <p class="text-muted-souq mb-0">
                        Fill in a clear title, the price in RM, a category and sub-category, your campus and a description.
                        Mention the condition, the reason for selling and how buyers can reach you.
                    </p>
                </div>
            </div>
            <div class="d-flex gap-3 mb-4">
                <span class="step-number">3</span>
                <div>
                    <h5 class="mb-1">Add pictures</h5>
                    <p class="text-muted-souq mb-0">
                        After saving the ad you'll be taken to the picture page. Upload up to 10 JPG or PNG pictures (max 5&nbsp;MB each).
                        Ads with bright, well-lit pictures get far more attention.
                    </p>
                </div>
            </div>
            <div class="d-flex gap-3">
                <span class="step-number">4</span>
                <div>
                    <h5 class="mb-1">Manage it from your dashboard</h5>
                    <p class="text-muted-souq mb-0">
                        Open <a href="{{ route('dashboard') }}">My Dashboard</a> to edit the details, add or remove pictures,
                        change the status once the item is reserved or sold, or delete the ad.
                        Add a phone number in <a href="{{ route('account.edit') }}">Account settings</a>
                        so signed-in buyers can call or WhatsApp you.
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('ads') }}" class="btn btn-accent"><i class="far fa-edit me-1"></i> Post a free ad</a>
            </div>
        </section>

        <section id="buying" class="surface p-4 p-lg-5 mb-4">
            <h2 class="h3 mb-4"><i class="fas fa-shopping-bag text-primary me-2"></i>Buying</h2>
            <ul class="list-unstyled mb-0">
                <li class="d-flex gap-3 mb-3">
                    <i class="fas fa-search text-primary mt-1"></i>
                    <span><strong>Search or browse.</strong> Use the search bar, or <a href="{{ route('listing') }}">browse all ads</a> and filter by category, campus and price range.</span>
                </li>
                <li class="d-flex gap-3 mb-3">
                    <i class="far fa-heart text-primary mt-1"></i>
                    <span><strong>Save favourites.</strong> Tap the heart on any ad to keep it in <em>My Likes</em> so you can compare later.</span>
                </li>
                <li class="d-flex gap-3 mb-3">
                    <i class="far fa-envelope text-primary mt-1"></i>
                    <span><strong>Contact the seller.</strong> Email the seller from the ad page. <a href="{{ route('login') }}">Log in</a> to see their phone number and contact them by call or WhatsApp. Click their name to see their other ads.</span>
                </li>
                <li class="d-flex gap-3">
                    <i class="far fa-handshake text-primary mt-1"></i>
                    <span><strong>Meet and pay.</strong> Inspect the item in person before paying. Souq does not process payments.</span>
                </li>
            </ul>
        </section>

        <section id="statuses" class="surface p-4 p-lg-5 mb-4">
            <h2 class="h3 mb-4"><i class="fas fa-tags text-primary me-2"></i>Ad statuses</h2>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 border h-100"><span class="badge text-bg-success mb-2">On Sale</span><p class="small text-muted-souq mb-0">Available. Buyers can contact you.</p></div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 border h-100"><span class="badge text-bg-warning mb-2">Reserved</span><p class="small text-muted-souq mb-0">Someone is interested and a deal is pending.</p></div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 border h-100"><span class="badge text-bg-danger mb-2">Sold</span><p class="small text-muted-souq mb-0">Still visible so buyers know it's gone.</p></div>
                </div>
                <div class="col-sm-6">
                    <div class="p-3 rounded-3 border h-100"><span class="badge text-bg-secondary mb-2">Withdrawn</span><p class="small text-muted-souq mb-0">Hidden from everyone except you.</p></div>
                </div>
            </div>
        </section>

        <section id="safety" class="surface p-4 p-lg-5 mb-4">
            <h2 class="h3 mb-4"><i class="fas fa-shield-alt text-primary me-2"></i>Safety tips</h2>
            <ul class="mb-0">
                <li class="mb-2">Meet in a public place on campus during the day, such as a cafeteria or library.</li>
                <li class="mb-2">Check the item before you pay. Avoid paying a deposit to people you haven't met.</li>
                <li class="mb-2">Never share your password, banking PIN or one-time codes with anyone.</li>
                <li class="mb-2">Be careful with prices that seem too good to be true.</li>
                <li>Do not post illegal, counterfeit or dangerous items.</li>
            </ul>
        </section>

        <section id="faq" class="surface p-4 p-lg-5">
            <h2 class="h3 mb-4"><i class="far fa-question-circle text-primary me-2"></i>Frequently asked questions</h2>
            <div class="accordion accordion-flush" id="faqAccordion">
                @foreach([
                    ['Is it really free?', 'Yes. Posting, browsing and liking ads costs nothing.'],
                    ['Who can use Souq?', 'Anyone in the community can browse. You need an account to post ads and save likes.'],
                    ['Who can see my phone number?', 'Only signed-in users. Guests only see a prompt to log in. Adding a phone number is optional, and you can change or remove it in Account settings.'],
                    ['How do I mark my item as sold?', 'Go to My Dashboard, click Edit on the ad and change the status to Sold.'],
                    ['How do I remove an ad?', 'To hide it for now, edit the ad and set its status to Withdrawn. To remove it for good, click Delete on the ad in My Dashboard. This permanently deletes the ad, its pictures and its likes.'],
                    ['Why was my picture rejected?', 'Only JPG and PNG images up to 5 MB are accepted, with up to 10 pictures per ad.'],
                    ['Who do I contact about a problem?', 'Email the site administrator. For security issues, please see the contact in the project README.'],
                ] as $i => [$question, $answer])
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}" aria-expanded="false" aria-controls="faq{{ $i }}">
                            {{ $question }}
                        </button>
                    </h3>
                    <div id="faq{{ $i }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted-souq">{{ $answer }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
