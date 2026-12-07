@php
    $faqs = [
        ['How fast should you respond to a Zillow lead?', 'Within five minutes, and never later than an hour. Zillow buyers often contact more than one agent while they browse, and they usually work with the first one who reaches them with a helpful answer.'],
        ['Why do Zillow leads not answer the phone?', 'Many Zillow leads are early in their search, inquired late at night, or did not expect a call. A text right after the first call, calls at different times of day and a useful message (similar homes, a tour time) raise the contact rate.'],
        ['What should you say when calling a Zillow lead?', 'Start with the home they asked about, not with yourself: confirm the property, ask what caught their eye, then ask about timing, financing and whether they are working with an agent. Offer a specific next step, such as a showing time or similar homes.'],
        ['How long should you follow up with Zillow leads?', 'Keep a structured plan for at least 90 days: daily touches in week one, two or three a week until week four, then weekly and finally monthly nurture until they buy, tell you to stop or opt out.'],
        ['Can an ISA or virtual assistant handle Zillow leads?', 'Yes. An inside sales agent can respond within minutes, qualify the buyer, log every touch in your CRM and book showings for your agents. Check your state rules on unlicensed callers; in Texas, calls asking whether someone wants to buy, sell or lease must be made by a license holder.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('og_image', asset('assets/images/blog/Observing Industry News.jpg'))
@section('title', 'Zillow Lead Follow-Up: ISA Scripts and Timing')
@section('meta_description', 'How to follow up Zillow leads: respond in 5 minutes, first-call and text scripts, a 30-day follow-up schedule, CRM setup and when to use an ISA.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => 'Zillow Lead Follow-Up: ISA Scripts and Timing',
        'description' => 'How real estate teams follow up Zillow leads: response time, first-call and text scripts, a 30-day schedule, CRM setup, compliance and when to use an inside sales agent.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2026-12-07',
        'image' => asset('assets/images/blog/Observing Industry News.jpg'),
        'faqs' => $faqs,
    ])
@endpush

@section('content')
    <section class="banner-section two inner">
        <div class="container">
            <div class="row justify-content-center align-items-center mb-30-none">
                <div class="col-xl-12 mb-30">
                    <div class="banner-content two">
                        <div class="banner-content-header">
                            <h2 class="title">Blog</h2>
                            <div class="breadcrumb-area">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                        <li class="breadcrumb-item"><a href="{{ route('blog') }}">Blog</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Zillow Lead Follow-Up</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="blog-section ptb-120">
        <div class="container">
            <div class="row justify-content-center mb-60-none">
                <div class="col-xl-8 col-lg-10 mb-60">
                    <div class="blog-item details">
                        <div class="blog-thumb">
                            <img width="2240" height="1260" src="{{ asset('assets/images/blog/Observing Industry News.jpg') }}" alt="Inside sales agent following up Zillow buyer leads" fetchpriority="high" decoding="async">
                        </div>
                        <div class="blog-content">
                            <div class="blog-post-meta">
                                <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                <span class="category two">December 7, 2026</span>
                            </div>
                            <h1 class="title">Zillow Lead Follow-Up: ISA Scripts and Timing</h1>

                            <div class="guide-summary">
                                <h2>Quick answer</h2>
                                <p>To convert <strong>Zillow leads</strong>, call within <strong>five minutes</strong>, text right after if they do not answer, and open with the home they asked about. Qualify timing, financing and whether they have an agent, then offer a specific showing time. If you miss them, follow a set schedule: daily touches in week one, two or three a week until day 30, then weekly and monthly nurture. Log every touch in your CRM, or let an <strong>inside sales agent (ISA)</strong> run it for you.</p>
                            </div>

                            <p>Zillow leads are valuable and expensive, and most are lost the same way: a slow first response, one or two attempts, then silence. The buyer was still looking; they just found someone who called back. This guide gives you the timing, scripts and schedule an ISA uses to turn more Zillow inquiries into showings.</p>

                            <h2>Why does speed matter so much with Zillow leads?</h2>
                            <p>A Zillow buyer usually inquires while looking at a specific home and often contacts more than one agent. The first agent who reaches them with a helpful answer about that home has the advantage. Research on online sales leads has long shown that contact rates fall sharply after the first hour. See our <a href="{{ route('blog.speed_to_lead') }}">speed to lead guide</a> for the evidence and a five-minute workflow.</p>

                            <h2>What should you say on the first call?</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Open with the home:</strong> "Hi Sarah, this is Alex with [Team]. You just asked about 123 Oak Street. Did I catch you at a good time?"</li>
                                <li style="list-style:decimal;"><strong>Ask what caught their eye:</strong> "What did you like about that one?"</li>
                                <li style="list-style:decimal;"><strong>Qualify gently:</strong> "When are you hoping to move?" "Have you talked to a lender yet?" "Are you working with an agent already?"</li>
                                <li style="list-style:decimal;"><strong>Offer a next step:</strong> "I can get you in Thursday at 5 or Saturday morning. Which works better?"</li>
                                <li style="list-style:decimal;"><strong>Confirm and log:</strong> confirm the time by text and record the answers in your CRM.</li>
                            </ol>
                            <p>Questions about price, value, offers or contract terms go to the licensed agent.</p>

                            <h2>Which texts work when they do not answer?</h2>
                            <ul class="guide-list">
                                <li><strong>Right after a missed call:</strong> "Hi Sarah, it's Alex with [Team]. I just tried you about 123 Oak Street. Want me to set up a tour, or send a few similar homes?"</li>
                                <li><strong>Day 2:</strong> "Quick update: 123 Oak is still available, and two similar homes came on this week. Want the links?"</li>
                                <li><strong>Day 5:</strong> "Still looking around [area]? I can send new listings in your price range as they come up."</li>
                            </ul>
                            <p>Text only people who have given consent, keep messages short and honor any opt-out immediately.</p>

                            <h2>What is a good 30-day Zillow follow-up schedule?</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Day</th><th>Touch</th><th>Purpose</th></tr></thead>
                                    <tbody>
                                        <tr><td>Day 1</td><td>Call within 5 minutes, text, second call later</td><td>First contact and a showing offer</td></tr>
                                        <tr><td>Day 2</td><td>Call at a different time, text with similar homes</td><td>Reach them and add value</td></tr>
                                        <tr><td>Days 3 to 7</td><td>Call or text daily, one email with listings</td><td>Stay first in line</td></tr>
                                        <tr><td>Days 8 to 30</td><td>Two or three touches a week</td><td>New listings, a market update, a check-in call</td></tr>
                                        <tr><td>Day 30 onward</td><td>Weekly, then monthly</td><td>Long-term nurture until they are ready</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p>The full long-term plan is in our <a href="{{ route('blog.lead_follow_up_plan') }}">real estate lead follow-up plan from day 1 to day 90</a>.</p>

                            <h2>How should you set up Zillow leads in your CRM?</h2>
                            <ul class="guide-list">
                                <li><strong>Route automatically:</strong> send Zillow leads into Follow Up Boss, kvCORE / BoldTrail or Lofty with the property address and source tagged.</li>
                                <li><strong>Instant alert:</strong> notify the ISA or agent on duty the moment a lead arrives.</li>
                                <li><strong>Action plan:</strong> build the 30-day schedule above as tasks and templates.</li>
                                <li><strong>Stages:</strong> new, attempted, contacted, showing set, nurture, so nothing sits untouched.</li>
                            </ul>
                            <p>See how teams run this in <a href="{{ route('blog.follow_up_boss_va') }}">how top teams use a virtual assistant in Follow Up Boss</a>.</p>

                            <h2>Which numbers tell you if your Zillow follow-up works?</h2>
                            <ul class="guide-list">
                                <li><strong>Median response time</strong> from inquiry to first call.</li>
                                <li><strong>Contact rate:</strong> share of Zillow leads you actually speak with.</li>
                                <li><strong>Showings set</strong> per week from Zillow leads.</li>
                                <li><strong>Follow-up completion:</strong> share of scheduled touches done on time.</li>
                            </ul>

                            <h2>Should an ISA handle your Zillow leads?</h2>
                            <p>If leads arrive while you are at showings or appointments, an ISA is usually the fix: someone whose only job is to answer fast, qualify and book. Compare the roles in <a href="{{ route('blog.isa_vs_va') }}">real estate ISA vs virtual assistant</a> and the budget in <a href="{{ route('blog.isa_cost') }}">how much a real estate ISA costs</a>. Check your state&#39;s rules on unlicensed callers first; see <a href="{{ route('rules.hub') }}">assistant rules by state</a>.</p>

                            <div class="guide-cta">
                                <p><strong>Want every Zillow lead called within minutes?</strong> A Zingo Assist ISA works your Zillow leads inside your CRM, follows the full schedule and books showings for your agents. Try one free for two days.</p>
                                <a class="btn-guide" href="{{ route('service.real_estate_isa') }}">See real estate ISA services</a>
                            </div>

                            <h2>Frequently asked questions</h2>
                            @foreach ($faqs as $f)
                                <h3>{{ $f[0] }}</h3>
                                <p>{{ $f[1] }}</p>
                            @endforeach

                            <h2>Sources</h2>
                            <ul class="guide-list">
                                <li><a href="https://hbr.org/2011/03/the-short-life-of-online-sales-leads" target="_blank" rel="noopener">Harvard Business Review: The Short Life of Online Sales Leads</a></li>
                                <li><a href="https://www.fcc.gov/consumers/guides/stop-unwanted-robocalls-and-texts" target="_blank" rel="noopener">FCC: Stop unwanted robocalls and texts (TCPA)</a></li>
                            </ul>

                            <p class="guide-note">Scripts are examples to adapt to your market and brokerage policy. Not legal advice. Zillow is a trademark of Zillow, Inc.; Zingo Assist is not affiliated with Zillow. Last reviewed December 7, 2026.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('partials.blog-footer')
@endsection
