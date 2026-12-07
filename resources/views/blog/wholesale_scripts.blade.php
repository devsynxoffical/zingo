@php
    $faqs = [
        ['What is the best cold calling script for real estate wholesaling?', 'The best scripts are short and conversational: introduce yourself, ask a simple permission question, ask whether the owner would consider an offer on the property, then qualify condition, motivation, timeline and price. Adapt the opener to the list, for example absentee owners, tired landlords or inherited properties.'],
        ['How do you handle "How did you get my number?"', 'Answer honestly and briefly: owner and property information comes from public records and data providers. Then ask permission to continue, and if they ask not to be called, add them to your internal do-not-call list right away.'],
        ['What questions should a wholesale cold caller ask?', 'Ask about the property condition (repairs, roof, systems, occupancy), the reason for selling, the timeline, the price they have in mind and whether there is a mortgage, and who else is on title or involved in the decision.'],
        ['Is cold calling for real estate wholesaling legal?', 'Yes, when you follow the federal Telephone Consumer Protection Act and Telemarketing Sales Rule, scrub your lists against the National Do Not Call Registry, call only during permitted hours, honor opt-out requests and follow state rules, which can be stricter. Some states also regulate wholesaling itself, so check with a local attorney.'],
        ['Should I record wholesale cold calls?', 'Recording helps with training and quality control, but some states require every party to consent to a recording. Tell the caller at the start that the call may be recorded, or check your states&#39; consent rules before recording.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('og_image', asset('assets/images/blog/Content Creation.jpg'))
@section('title', 'Wholesale Cold Calling Scripts for Motivated Sellers')
@section('meta_description', 'Wholesale real estate cold calling scripts by lead type, objection handlers, qualifying questions, voicemail and text follow-up, and the rules to follow.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => 'Wholesale Cold Calling Scripts for Motivated Sellers',
        'description' => 'Cold calling scripts for real estate wholesalers by lead type, with objection handlers, qualifying questions, voicemail and text follow-up and compliance basics.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2026-12-07',
        'image' => asset('assets/images/blog/Content Creation.jpg'),
        'faqs' => array_map(fn ($f) => [$f[0], html_entity_decode($f[1], ENT_QUOTES)], $faqs),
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
                                        <li class="breadcrumb-item active" aria-current="page">Wholesale Cold Calling Scripts</li>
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
                            <img width="2240" height="1260" src="{{ asset('assets/images/blog/Content Creation.jpg') }}" alt="Cold caller using a script to qualify motivated sellers for a wholesaler" fetchpriority="high" decoding="async">
                        </div>
                        <div class="blog-content">
                            <div class="blog-post-meta">
                                <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                <span class="category two">December 7, 2026</span>
                            </div>
                            <h1 class="title">Wholesale Cold Calling Scripts for Motivated Sellers</h1>

                            <div class="guide-summary">
                                <h2>Quick answer</h2>
                                <p>A good <strong>wholesale cold calling script</strong> is short: introduce yourself, ask permission to continue, ask whether the owner would consider an offer on the property, then <strong>qualify condition, motivation, timeline and price</strong> and book a follow-up with your acquisitions manager. Change the opener for each list (absentee owners, tired landlords, pre-foreclosures, inherited homes) and always scrub lists, call within legal hours and honor opt-outs.</p>
                            </div>

                            <p>Scripts do not close deals; conversations do. A script keeps your caller on track, makes the important questions automatic and gives your acquisitions team the same notes on every lead. Use the templates below as a starting point and adapt them to your market, your buy box and your own voice.</p>

                            <h2>What is the basic wholesale cold calling script?</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Intro:</strong> "Hi, is this John? This is Maria with [Company]. I&#39;m calling about the property on Elm Street. Did I catch you at an OK time?"</li>
                                <li style="list-style:decimal;"><strong>Purpose:</strong> "We buy houses in [area], and I wanted to see if you&#39;d ever consider an offer on that one."</li>
                                <li style="list-style:decimal;"><strong>If open:</strong> move to the qualifying questions below.</li>
                                <li style="list-style:decimal;"><strong>If not now:</strong> "Totally understand. Would it be OK if I checked back in a few months?" Log the answer and the date.</li>
                                <li style="list-style:decimal;"><strong>If not interested or "don&#39;t call":</strong> thank them, end the call and add them to your internal do-not-call list.</li>
                            </ol>

                            <h2>How should the opener change by lead type?</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>List</th><th>Opener angle</th></tr></thead>
                                    <tbody>
                                        <tr><td>Absentee owner</td><td>"Managing a property from out of town can be a hassle. Have you thought about selling the one on Elm Street?"</td></tr>
                                        <tr><td>Tired landlord</td><td>"Some owners we talk to are ready to be done with tenants and repairs. Is that something you&#39;ve thought about?"</td></tr>
                                        <tr><td>Pre-foreclosure</td><td>"I&#39;m not here to pressure you. We buy houses as-is, and I wanted to see if a quick sale could be one of your options." Never promise to stop a foreclosure.</td></tr>
                                        <tr><td>Inherited or probate</td><td>"I&#39;m sorry for your loss. I&#39;m calling because we buy houses as-is, if that would ever help with the property." Be patient and respectful.</td></tr>
                                        <tr><td>Vacant property</td><td>"I noticed the house on Elm Street looks empty. Would you consider an offer on it as-is?"</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <h2>Which qualifying questions should every caller ask?</h2>
                            <ul class="guide-list">
                                <li><strong>Condition:</strong> "What kind of work does the house need? How old are the roof and the AC? Is anyone living there?"</li>
                                <li><strong>Motivation:</strong> "What has you thinking about selling?"</li>
                                <li><strong>Timeline:</strong> "If the numbers worked, how soon would you want to sell?"</li>
                                <li><strong>Price:</strong> "Do you have a number in mind? Is there a mortgage on the property?"</li>
                                <li><strong>Decision makers:</strong> "Is anyone else on title or involved in the decision?"</li>
                            </ul>
                            <p>These match the criteria our <a href="{{ route('service.wholesale_cold_calling') }}">wholesale cold calling team</a> logs for every seller, so your acquisitions manager knows which leads to call first.</p>

                            <h2>How do you handle common objections?</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Objection</th><th>Response</th></tr></thead>
                                    <tbody>
                                        <tr><td>"How did you get my number?"</td><td>"Owner information comes from public records and data providers. Is it OK if I ask you one quick question?" If they say no, thank them and add them to your do-not-call list.</td></tr>
                                        <tr><td>"What&#39;s your offer?"</td><td>"I want to make sure it&#39;s a fair number, so I&#39;d need a few details about the condition first. Can I ask a couple of questions?"</td></tr>
                                        <tr><td>"I&#39;m not interested."</td><td>"No problem at all. Would it be OK to check back next year in case anything changes?"</td></tr>
                                        <tr><td>"I&#39;ll list it with an agent."</td><td>"That makes sense. If you&#39;d rather avoid repairs and showings, an as-is cash offer can be worth comparing. Want one to compare?"</td></tr>
                                        <tr><td>"Call me later."</td><td>"Sure. Is morning or evening better, and what day works?" Book it in the CRM.</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <h2>What should you say in voicemails and follow-up texts?</h2>
                            <ul class="guide-list">
                                <li><strong>Voicemail:</strong> "Hi John, this is Maria with [Company]. I&#39;m calling about your property on Elm Street. We buy houses as-is. Call me back at [number] if you&#39;d ever consider an offer. Thanks!"</li>
                                <li><strong>Text (only with consent):</strong> "Hi John, Maria with [Company]. Would you consider an as-is offer on your Elm Street property? Reply STOP to opt out."</li>
                            </ul>

                            <h2>How do you hand a hot lead to your acquisitions manager?</h2>
                            <p>Log the call in your CRM (REsimpli, Podio, InvestorFuse or similar) with the answers to the five qualifying questions, the seller&#39;s exact words about motivation and the best time to call back. Send hot leads the same day. Track dials, contacts, conversations and leads per list so you know which lists to keep calling. A <a href="{{ route('service.investor_va') }}">virtual assistant for real estate investors</a> can keep the lists, CRM and follow-up organized behind your callers.</p>

                            <h2>Which rules must wholesale cold callers follow?</h2>
                            <ul class="guide-list">
                                <li><strong>Do Not Call:</strong> scrub every list against the National Do Not Call Registry and keep an internal do-not-call list. See our <a href="{{ route('blog.dnc_rules') }}">Do Not Call rules for real estate</a> guide.</li>
                                <li><strong>Calling hours:</strong> federal rules allow calls only between 8 a.m. and 9 p.m. in the called person&#39;s time zone; some states are stricter. Florida allows 8 a.m. to 8 p.m. and no more than three calls in 24 hours on the same subject.</li>
                                <li><strong>Texts and autodialers:</strong> get consent before texting or using automated dialing to cell phones.</li>
                                <li><strong>Recording:</strong> some states require every party to consent to a recorded call.</li>
                                <li><strong>Wholesaling laws:</strong> some states regulate wholesaling or require disclosures. Check with a local attorney.</li>
                            </ul>

                            <div class="guide-cta">
                                <p><strong>Want trained callers working your lists every day?</strong> Zingo Assist wholesale cold callers use your scripts, qualify every seller and log every lead in your CRM. Try one free for two days.</p>
                                <a class="btn-guide" href="{{ route('service.wholesale_cold_calling') }}">See wholesale cold calling services</a>
                            </div>

                            <h2>Frequently asked questions</h2>
                            @foreach ($faqs as $f)
                                <h3>{{ $f[0] }}</h3>
                                <p>{!! $f[1] !!}</p>
                            @endforeach

                            <h2>Sources</h2>
                            <ul class="guide-list">
                                <li><a href="https://www.ftc.gov/legal-library/browse/rules/telemarketing-sales-rule" target="_blank" rel="noopener">FTC: Telemarketing Sales Rule</a></li>
                                <li><a href="https://www.fcc.gov/consumers/guides/stop-unwanted-robocalls-and-texts" target="_blank" rel="noopener">FCC: Stop unwanted robocalls and texts (TCPA)</a></li>
                                <li><a href="https://www.donotcall.gov/" target="_blank" rel="noopener">National Do Not Call Registry</a></li>
                                <li><a href="{{ route('rules.state', 'florida') }}">Zingo Assist: Florida rules (Telephone Solicitation Act)</a></li>
                            </ul>

                            <p class="guide-note">Scripts are examples to adapt to your market. Not legal advice; confirm your calling program and wholesaling practices with a local attorney. Last reviewed December 7, 2026.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('partials.blog-footer')
@endsection
