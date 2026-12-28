@php
    $faqs = [
        ['How much does a real estate ISA cost per month?', 'A managed offshore inside sales agent typically costs about $8 to $15 per hour: roughly $640 to $1,200 a month part-time (about 80 hours) or $1,300 to $2,400 a month full-time (about 160 hours). A US-based ISA usually costs about $25 to $45 per hour, or $4,000 to $7,200 a month full-time. These are 2026 market ranges, not a Zingo Assist price list.'],
        ['Is it better to pay an ISA hourly or per appointment?', 'Hourly is simpler to budget and pays for every follow-up call, including long-term nurture that books appointments months later. Pay-per-appointment can work for small campaigns, but check exactly what counts as an appointment, who owns the lead data and whether nurture calls are included.'],
        ['What extra costs come with a real estate ISA?', 'Budget for a dialer seat and data, often about $50 to $300 a month, a CRM seat if your CRM charges per user, and the lead sources themselves. An in-house ISA also adds payroll taxes, benefits, equipment and management time.'],
        ['Is a real estate ISA worth the cost?', 'Usually, if you have more leads than you can call. The math is simple: compare the ISA&#39;s monthly cost with your average commission. If the extra appointments add even one closing every month or two, the ISA typically pays for itself. Use the ROI calculator with your own numbers.'],
        ['How much does a virtual ISA cost for realtors?', 'A virtual ISA through a managed offshore agency typically costs about $8 to $15 per hour, roughly $640 to $1,200 a month part-time or $1,300 to $2,400 a month full-time, and a US-based virtual ISA about $25 to $45 per hour, in typical 2026 market ranges. Budget about $50 to $300 a month on top for a dialer and data.'],
        ['How much should I pay a real estate lead caller?', 'It depends on how you hire. Through an agency you pay the agency&#39;s hourly or monthly rate, which covers the caller&#39;s pay, training, management and backup. A freelance caller sets their own hourly rate. An in-house caller is usually paid a base wage plus a bonus per appointment or closing, plus payroll taxes and benefits. Check your state&#39;s license rules before paying anyone per closing.'],
        ['Can an offshore ISA call leads in every state?', 'Not in the same way. In Texas, TREC says an unlicensed assistant may not call people to ask whether they want to buy, sell or lease, even just to set an appointment, so qualifying calls there need a license holder. California allows only limited contacts to gauge general interest. Check the rules for each state you call into.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('og_image', asset('assets/images/blog/Handling Email Communication.jpg'))
@section('title', 'Real Estate ISA Cost and Virtual ISA Pricing (2026)')
@section('meta_description', 'Real estate ISA cost in 2026: virtual ISA pricing for realtors, hourly and monthly rates, what to pay a lead caller, hourly vs per appointment and ROI.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => 'How Much Does a Real Estate ISA Cost? (2026 Pricing)',
        'description' => 'What a real estate inside sales agent costs in 2026: hourly and monthly rates, offshore vs US-based vs in-house, hourly vs pay-per-appointment, extra costs and ROI.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2026-12-07',
        'dateModified' => '2026-12-28',
        'image' => asset('assets/images/blog/Handling Email Communication.jpg'),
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
                                        <li class="breadcrumb-item active" aria-current="page">Real Estate ISA Cost</li>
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
                            <img src="{{ asset('assets/images/blog/Handling Email Communication.jpg') }}" alt="Real estate inside sales agent calling and following up leads" width="2240" height="1260" fetchpriority="high" decoding="async">
                        </div>
                        <div class="blog-content">
                            <div class="blog-post-meta">
                                <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                <span class="category two">December 7, 2026</span>
                            </div>
                            <h1 class="title">How Much Does a Real Estate ISA Cost? (2026 Pricing)</h1>

                            <div class="guide-summary">
                                <h2>Quick answer</h2>
                                <p>A <strong>real estate ISA (inside sales agent) costs about $8 to $15 per hour</strong> through a managed offshore agency, which is roughly <strong>$640 to $1,200 a month part-time</strong> or <strong>$1,300 to $2,400 a month full-time</strong>. A <strong>US-based ISA</strong> usually costs <strong>$25 to $45 per hour</strong>, or $4,000 to $7,200 a month full-time. Add about $50 to $300 a month for a dialer and data. An in-house ISA costs a salary or base pay plus bonuses, payroll taxes and benefits.</p>
                            </div>

                            <p>An ISA is the person who calls your new leads within minutes, follows up the ones that are not ready yet and books appointments for your agents. Teams usually hire one when leads start going cold faster than agents can call them. This guide shows what an ISA costs under each hiring model, the costs that are easy to miss, and how to check whether an ISA will pay for itself.</p>

                            <h2>Real estate ISA pricing at a glance</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Hiring model</th><th>How you pay</th><th>Typical cost</th><th>Best for</th></tr></thead>
                                    <tbody>
                                        <tr><td>Managed offshore ISA</td><td>Hourly or monthly plan</td><td>$8 – $15 / hr</td><td>Teams that want speed to lead and nurture at a predictable cost</td></tr>
                                        <tr><td>US-based ISA (agency or freelance)</td><td>Hourly or monthly plan</td><td>$25 – $45 / hr</td><td>Teams that want a native US caller on every lead</td></tr>
                                        <tr><td>In-house ISA (employee)</td><td>Base pay plus bonus per appointment or closing</td><td>Salary plus payroll taxes, benefits and equipment</td><td>Large teams with an in-office sales manager</td></tr>
                                        <tr><td>Pay-per-appointment service</td><td>A fee for each appointment set</td><td>Varies widely by vendor</td><td>Short campaigns with a clear appointment definition</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="guide-note" style="border:0;padding-top:0;margin-top:0;">Hourly ranges are typical 2026 US market benchmarks, not Zingo Assist pricing. <a href="{{ route('service.real_estate_isa') }}#lead-final">Request a quote</a> for your lead volume.</p>

                            <h2>How much does an ISA cost per month?</h2>
                            <p>Most agencies sell ISA time as a monthly block of hours. Using the hourly ranges above:</p>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Plan</th><th>Hours per month</th><th>Managed offshore</th><th>US-based</th></tr></thead>
                                    <tbody>
                                        <tr><td>Part-time (peak lead hours)</td><td>≈ 80</td><td>$640 – $1,200</td><td>$2,000 – $3,600</td></tr>
                                        <tr><td>Full-time (one dedicated ISA)</td><td>≈ 160</td><td>$1,300 – $2,400</td><td>$4,000 – $7,200</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p>Part-time works when your leads arrive in predictable windows, for example evenings and weekends. Full-time makes sense once new leads, aged leads and nurture calls fill a whole day.</p>

                            <h2 id="virtual-isa-pricing">Virtual ISA pricing for realtors: what the rate includes</h2>
                            <p>A <strong>virtual ISA</strong> is a remote inside sales agent who works your leads from your CRM and dialer. When you compare virtual ISA pricing, check what each quote includes, not just the hourly rate:</p>
                            <ul class="guide-list">
                                <li><strong>Usually included in an agency rate:</strong> the caller&#39;s pay, recruiting and vetting, script and CRM training, a manager or point of contact, and a replacement if the ISA leaves.</li>
                                <li><strong>Usually extra:</strong> the dialer seat, phone numbers, data and skip tracing, and a CRM seat if your CRM charges per user (often about $50 to $300 a month in total).</li>
                                <li><strong>Ask about:</strong> minimum hours, whether unused hours roll over, after-hours or weekend coverage, live transfers to your agents and who owns the call recordings and lead data.</li>
                            </ul>
                            <p>See how a virtual ISA works day to day in our <a href="{{ route('blog.isa_vs_va') }}#virtual-isa">virtual ISA guide</a>.</p>

                            <h2 id="lead-caller-pay">How much should you pay a real estate lead caller?</h2>
                            <p>"What to pay" depends on who employs the caller:</p>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>How you hire</th><th>What you pay</th><th>What it covers</th></tr></thead>
                                    <tbody>
                                        <tr><td>Agency (offshore or US)</td><td>The agency&#39;s hourly or monthly rate (ranges above)</td><td>Caller&#39;s pay, training, management and backup</td></tr>
                                        <tr><td>Freelance caller</td><td>The caller&#39;s own hourly rate</td><td>Their time only; you train and manage</td></tr>
                                        <tr><td>In-house employee</td><td>Base wage plus a bonus per appointment or closing</td><td>Plus payroll taxes, benefits, equipment and your management time</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p>Bonuses tied to closings can raise license questions for unlicensed callers in some states, so check with your broker first. Texas, for example, does not let an unlicensed assistant make calls to find out whether someone wants to buy, sell or lease; see the <a href="{{ route('rules.state', 'texas') }}">Texas rules</a>.</p>

                            <h2>Should you pay an ISA hourly or per appointment?</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th></th><th>Hourly or monthly ISA</th><th>Pay per appointment</th></tr></thead>
                                    <tbody>
                                        <tr><td>Budget</td><td>Fixed and predictable</td><td>Changes with results</td></tr>
                                        <tr><td>Long-term nurture</td><td>Included: every follow-up call is worked</td><td>Often skipped, because it does not pay the caller today</td></tr>
                                        <tr><td>Appointment quality</td><td>You set the qualification rules</td><td>Check what counts as an appointment</td></tr>
                                        <tr><td>CRM and data</td><td>Every call logged in your CRM</td><td>Check who owns the lead data</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p>For most teams with steady lead flow, an hourly ISA working inside your own CRM gives more control. Pay per appointment can be a test before you commit.</p>

                            <h2>What drives the price of a real estate ISA?</h2>
                            <ul class="guide-list">
                                <li><strong>Spoken English and objection handling:</strong> the strongest callers sit at the top of each range.</li>
                                <li><strong>Coverage hours:</strong> speed to lead often means evenings and weekends, when buyers browse listings.</li>
                                <li><strong>Experience with your tools:</strong> an ISA who already knows Follow Up Boss, kvCORE or Lofty and your dialer ramps up faster.</li>
                                <li><strong>Management:</strong> agencies include training, quality checks and a replacement if the ISA leaves; freelancers usually do not.</li>
                                <li><strong>Lead mix:</strong> new online leads, aged leads, past clients and expired or FSBO lists each need different scripts and time.</li>
                            </ul>

                            <h2>What extra costs should you budget for?</h2>
                            <ul class="guide-list">
                                <li><strong>Dialer seat and data:</strong> often about $50 to $300 a month.</li>
                                <li><strong>CRM seat:</strong> if your CRM charges per user.</li>
                                <li><strong>Lead sources:</strong> portal, ad or list costs, which the ISA works but does not replace.</li>
                                <li><strong>Compliance:</strong> Do Not Call scrubbing and consent records for outbound calls.</li>
                                <li><strong>In-house only:</strong> payroll taxes, benefits, equipment, desk space and recruiting time.</li>
                            </ul>

                            <h2>Is a real estate ISA worth it? A simple ROI check</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;">Take the ISA&#39;s monthly cost, including dialer and data.</li>
                                <li style="list-style:decimal;">Take your average commission per closing.</li>
                                <li style="list-style:decimal;">Divide the monthly cost by the commission: that is how many closings a month the ISA needs to add to break even.</li>
                            </ol>
                            <p><strong>Example only:</strong> a full-time offshore ISA at $1,800 a month plus $200 for a dialer costs $2,000. With an average commission of $8,000, the ISA breaks even if the extra appointments add one closing every four months. Plug in your own numbers with our free <a href="{{ route('tool.va_roi_calculator') }}">VA ROI calculator</a>.</p>

                            <h2>Which state rules affect ISA calls?</h2>
                            <p>Federal Do Not Call and telemarketing rules apply everywhere, and some states limit what unlicensed callers may say. In <a href="{{ route('rules.state', 'texas') }}">Texas</a>, TREC says an unlicensed assistant may not call people to ask whether they want to buy, sell or lease, even just to set an appointment. <a href="{{ route('rules.state', 'california') }}">California</a> allows only limited contacts to gauge general interest. Compare all states on our <a href="{{ route('rules.hub') }}">assistant rules by state</a> page.</p>

                            <div class="guide-cta">
                                <p><strong>Want every lead called within minutes?</strong> A Zingo Assist ISA works your leads inside your CRM and books appointments for your agents. Try one free for two days.</p>
                                <a class="btn-guide" href="{{ route('service.real_estate_isa') }}">See real estate ISA services</a>
                            </div>

                            <p>Still deciding on the role? Read <a href="{{ route('blog.isa_vs_va') }}">real estate ISA vs virtual assistant</a>, our <a href="{{ route('blog.isa_scripts_expired_fsbo') }}">ISA scripts for expired and FSBO leads</a> and <a href="{{ route('blog.speed_to_lead') }}">speed to lead in real estate</a>. For other roles, see the <a href="{{ route('blog.re_va_cost') }}">real estate virtual assistant pricing guide</a>.</p>

                            <h2>Frequently asked questions</h2>
                            @foreach ($faqs as $f)
                                <h3>{{ $f[0] }}</h3>
                                <p>{!! $f[1] !!}</p>
                            @endforeach

                            <h2>Sources</h2>
                            <ul class="guide-list">
                                <li><a href="https://www.ftc.gov/legal-library/browse/rules/telemarketing-sales-rule" target="_blank" rel="noopener">FTC: Telemarketing Sales Rule</a></li>
                                <li><a href="https://www.donotcall.gov/" target="_blank" rel="noopener">National Do Not Call Registry</a></li>
                                <li><a href="{{ route('rules.state', 'texas') }}">Zingo Assist: Texas unlicensed assistant rules</a> (TREC guidance)</li>
                                <li><a href="{{ route('rules.state', 'california') }}">Zingo Assist: California unlicensed assistant rules</a> (DRE guidelines)</li>
                            </ul>

                            <p class="guide-note">Rates are typical market ranges observed in 2026 and are provided for budgeting only. They are not a quote and not legal advice. Last reviewed December 28, 2026.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('partials.blog-footer')
@endsection
