@php
    $faqs = [
        ['Are real estate agents exempt from Do Not Call rules?', 'No. There is no general exemption for real estate agents. Calls to homeowners to offer listing or buying services, including calls to expired and FSBO sellers, are telemarketing calls, so numbers on the National Do Not Call Registry must be removed unless an exemption such as an established business relationship or written permission applies.'],
        ['Can I call open house visitors who are on the Do Not Call list?', 'Usually for up to 3 months. Real estate licensing courses generally treat an open house sign-in as an inquiry, and the established business relationship exemption lets you call someone up to 3 months after their inquiry. After that, you need their written permission or a later inquiry or transaction. If they ask you to stop, stop right away.'],
        ['What is the established business relationship exemption?', 'Under the federal rules you may call a consumer on the registry for up to 18 months after their last purchase or transaction with you, or up to 3 months after they made an inquiry or application. If they ask you to stop calling, you must stop, even within those windows.'],
        ['How often do you have to scrub against the Do Not Call list?', 'At least every 31 days. Download the current registry data for the area codes you call and remove listed numbers before calling, and check your internal do-not-call list before every campaign.'],
        ['What are the penalties for calling numbers on the Do Not Call list?', 'The FTC can seek civil penalties of more than $50,000 per violating call. Under the TCPA, consumers can sue for $500 per violation, up to $1,500 if the violation was willful or knowing, and state laws can add their own penalties.'],
        ['Do Do Not Call rules apply to text messages?', 'Yes. The FCC treats texts like calls for these protections, and marketing texts to cell phones generally need the recipient&#39;s prior consent. Always include an easy way to opt out and honor it right away.'],
        ['Does the CAN-SPAM Act apply to real estate emails?', 'Yes, to commercial emails such as new listing alerts, market updates and newsletters sent to promote your services. Each one needs accurate sender details, a subject line that is not misleading, your physical postal address and a working way to opt out, and opt-outs must be honored within 10 business days. Emails whose main purpose is an existing transaction, such as closing updates, are largely exempt but still cannot use false sender information.'],
        ['Can a virtual assistant make real estate cold calls?', 'A trained caller can dial for you if your lists are scrubbed and calls follow federal and state rules. Some states also limit what unlicensed callers may say; in Texas, calls asking whether someone wants to buy, sell or lease must be made by a license holder.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('og_image', asset('assets/images/blog/Media management.jpg'))
@section('title', 'Do Not Call Rules for Real Estate Agents: Exemptions (2026)')
@section('meta_description', 'Can agents call numbers on the Do Not Call list? The exemptions (18 months, 3 months, open house sign-ins), scrubbing every 31 days, hours and penalties.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => 'Do Not Call Rules for Real Estate Agents (2026 Guide)',
        'description' => 'A plain-English guide to the National Do Not Call Registry for real estate agents: exemptions, scrubbing, calling hours, texts, internal do-not-call lists, penalties and state rules.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2026-12-07',
        'dateModified' => '2026-12-25',
        'image' => asset('assets/images/blog/Media management.jpg'),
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
                                        <li class="breadcrumb-item active" aria-current="page">Do Not Call Rules</li>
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
                            <img width="2240" height="1260" src="{{ asset('assets/images/blog/Media management.jpg') }}" alt="Real estate agent checking a call list against the Do Not Call Registry" fetchpriority="high" decoding="async">
                        </div>
                        <div class="blog-content">
                            <div class="blog-post-meta">
                                <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                <span class="category two">December 7, 2026</span>
                            </div>
                            <h1 class="title">Do Not Call Rules for Real Estate Agents (2026 Guide)</h1>

                            <div class="guide-summary">
                                <h2>Quick answer</h2>
                                <p>Real estate agents get <strong>no general exemption</strong> from Do Not Call rules. Before cold calling, <strong>scrub your lists against the National Do Not Call Registry at least every 31 days</strong>, keep your own internal do-not-call list, call only between <strong>8 a.m. and 9 p.m.</strong> in the person&#39;s time zone (some states are stricter), and get consent before marketing texts. You may call registered numbers only with an exemption, such as an <strong>established business relationship</strong> (18 months after a transaction, 3 months after an inquiry) or written permission.</p>
                            </div>

                            <p>Cold calling still works for listings, expired and FSBO sellers, and investor leads, but it is also one of the easiest ways for an agent or team to get fined. This guide explains the federal Do Not Call rules in plain English, what counts as an exemption, how to set up compliant calling and where state rules add more limits.</p>

                            <h2>Do Not Call rules at a glance</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Rule</th><th>What it means for agents</th></tr></thead>
                                    <tbody>
                                        <tr><td>National Do Not Call Registry</td><td>Remove registered numbers before telemarketing calls</td></tr>
                                        <tr><td>Scrub frequency</td><td>At least every 31 days</td></tr>
                                        <tr><td>Calling hours (federal)</td><td>8 a.m. to 9 p.m. in the called person&#39;s local time</td></tr>
                                        <tr><td>Internal do-not-call list</td><td>Anyone who asks you to stop must not be called again</td></tr>
                                        <tr><td>Established business relationship</td><td>18 months after a transaction, 3 months after an inquiry</td></tr>
                                        <tr><td>Texts</td><td>Treated like calls; get consent for marketing texts and honor STOP</td></tr>
                                        <tr><td>State rules</td><td>Can add their own lists, shorter hours or call limits</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <h2>Are real estate agents exempt from the Do Not Call Registry?</h2>
                            <p>No. Calls to homeowners offering to list or sell their home, or to find out whether they want to buy or sell, are telemarketing. That includes calls to expired listings and FSBO sellers to win the listing. The registry covers consumers&#39; home and cell phones, so registered numbers must be scrubbed from your lists unless an exemption applies.</p>

                            <h2>Which exemptions can agents use?</h2>
                            <ul class="guide-list">
                                <li><strong>Established business relationship:</strong> up to 18 months after the person&#39;s last transaction with you, or up to 3 months after they made an inquiry or application, for example a buyer who filled in a form on your website.</li>
                                <li><strong>Written permission:</strong> the person agreed in writing to receive calls from you, including the number to call.</li>
                                <li><strong>Personal relationships:</strong> calls to friends, family and acquaintances are generally not covered, but do not stretch this to people you have never met.</li>
                            </ul>
                            <p>Even with an exemption, if someone asks you to stop calling, add them to your internal do-not-call list and stop.</p>
                            <p><strong>Open house sign-ins:</strong> real estate licensing courses generally treat signing an open house register as an inquiry, so you may follow up for up to 3 months even if the visitor&#39;s number is on the registry. A consent line on the sign-in sheet gives you a clearer record. See our <a href="{{ route('blog.open_house_follow_up') }}">open house follow-up scripts</a>.</p>

                            <h2>How do you set up compliant cold calling?</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Register and download:</strong> get access to the registry data for the area codes you call, directly or through your dialer or data provider.</li>
                                <li style="list-style:decimal;"><strong>Scrub every list</strong> before calling and again at least every 31 days.</li>
                                <li style="list-style:decimal;"><strong>Keep an internal do-not-call list</strong> and check it before every campaign.</li>
                                <li style="list-style:decimal;"><strong>Identify yourself</strong> on every call: your name, your company and why you are calling.</li>
                                <li style="list-style:decimal;"><strong>Call within allowed hours</strong> for the person&#39;s time zone and your state.</li>
                                <li style="list-style:decimal;"><strong>Document</strong> scrub dates, consent records and opt-out requests.</li>
                            </ol>

                            <h2>Do Do Not Call rules apply to texts?</h2>
                            <p>Yes. The FCC treats text messages like calls for these protections. Marketing texts and calls made with an autodialer or prerecorded voice to cell phones generally need the recipient&#39;s prior consent, and every text should include a simple way to opt out, such as replying STOP. When in doubt, call by hand instead of texting.</p>

                            <h2>Does the CAN-SPAM Act apply to real estate emails?</h2>
                            <p>Yes. Do Not Call rules cover calls and texts; email is covered by the federal CAN-SPAM Act, which applies to any email whose main purpose is to promote a product or service, including listing alerts, market updates and newsletters. It has no exemption for real estate. According to the FTC, every commercial email must:</p>
                            <ul class="guide-list">
                                <li><strong>Use accurate sender information:</strong> the From, To and reply-to details must identify you or your brokerage.</li>
                                <li><strong>Use an honest subject line</strong> that reflects what the email is about.</li>
                                <li><strong>Identify the message as an advertisement</strong> where it is one.</li>
                                <li><strong>Include your valid physical postal address.</strong></li>
                                <li><strong>Explain how to opt out</strong> and honor opt-outs within 10 business days, without charging a fee or asking for more than an email address.</li>
                                <li><strong>Watch what others send for you:</strong> you stay responsible when an assistant or vendor sends email on your behalf.</li>
                            </ul>
                            <p>Emails whose main purpose is an existing deal, such as closing timelines or document requests, are transactional and largely exempt, but they still may not use false sender details. Each email that breaks the rules can bring a separate civil penalty of tens of thousands of dollars, so build the address and unsubscribe link into your CRM templates once.</p>

                            <h2>What are the penalties?</h2>
                            <ul class="guide-list">
                                <li><strong>FTC:</strong> civil penalties of more than $50,000 per violating call.</li>
                                <li><strong>TCPA lawsuits:</strong> consumers can sue for $500 per violation, up to $1,500 if the violation was willful or knowing, and class actions multiply that quickly.</li>
                                <li><strong>State laws:</strong> several states add their own penalties and private lawsuits.</li>
                            </ul>

                            <h2>Which state rules add more limits?</h2>
                            <p>Several states keep their own no-call lists or set stricter rules. Florida, for example, limits calls to 8 a.m. to 8 p.m. and no more than three calls to the same person in 24 hours on the same subject. Some states also limit what an unlicensed caller may say: in <a href="{{ route('rules.state', 'texas') }}">Texas</a>, calls asking whether someone wants to buy, sell or lease must be made by a license holder. Check our <a href="{{ route('rules.hub') }}">assistant rules by state</a> and your state&#39;s telemarketing law before you start a campaign.</p>

                            <h2>Can a cold caller or ISA handle this for you?</h2>
                            <p>Yes, if the process above is built in. Our <a href="{{ route('service.cold_calling') }}">real estate cold calling</a> and <a href="{{ route('service.wholesale_cold_calling') }}">wholesale cold calling</a> teams work scrubbed lists, call within legal hours and log opt-outs in your CRM. For scripts, see <a href="{{ route('blog.wholesale_scripts') }}">wholesale cold calling scripts</a> and <a href="{{ route('blog.isa_scripts_expired_fsbo') }}">ISA scripts for expired and FSBO leads</a>.</p>

                            <div class="guide-cta">
                                <p><strong>Want compliant cold calling without doing the dialing?</strong> Zingo Assist callers work your scrubbed lists inside legal calling hours and log every opt-out. Try one free for two days.</p>
                                <a class="btn-guide" href="{{ route('service.cold_calling') }}">See real estate cold calling services</a>
                            </div>

                            <h2>Frequently asked questions</h2>
                            @foreach ($faqs as $f)
                                <h3>{{ $f[0] }}</h3>
                                <p>{!! $f[1] !!}</p>
                            @endforeach

                            <h2>Sources</h2>
                            <ul class="guide-list">
                                <li><a href="https://www.ftc.gov/legal-library/browse/rules/telemarketing-sales-rule" target="_blank" rel="noopener">FTC: Telemarketing Sales Rule</a></li>
                                <li><a href="https://www.ftc.gov/business-guidance/resources/complying-telemarketing-sales-rule" target="_blank" rel="noopener">FTC: Complying with the Telemarketing Sales Rule</a></li>
                                <li><a href="https://telemarketing.donotcall.gov/" target="_blank" rel="noopener">National Do Not Call Registry for telemarketers</a></li>
                                <li><a href="https://www.fcc.gov/consumers/guides/stop-unwanted-robocalls-and-texts" target="_blank" rel="noopener">FCC: Stop unwanted robocalls and texts (TCPA)</a></li>
                                <li><a href="https://www.ftc.gov/business-guidance/resources/can-spam-act-compliance-guide-business" target="_blank" rel="noopener">FTC: CAN-SPAM Act compliance guide for business</a></li>
                                <li><a href="{{ route('rules.state', 'florida') }}">Zingo Assist: Florida rules (Telephone Solicitation Act)</a></li>
                            </ul>

                            <p class="guide-note">General information, not legal advice. Telemarketing rules change; confirm your calling program with a lawyer. Last reviewed December 25, 2026.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('partials.blog-footer')
@endsection
