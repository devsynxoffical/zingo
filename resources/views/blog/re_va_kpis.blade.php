@php
    $faqs = [
        ['What KPIs should I track for a real estate virtual assistant?', 'Track the numbers tied to the tasks you delegated, not hours alone. For lead follow-up: speed to lead, contact rate, appointments set and show rate. For admin: tasks completed on time, CRM data quality and turnaround on requests. For transactions: deadlines met and missing documents. Review them together every week.'],
        ['How often should I review my VA\'s KPIs?', 'Daily in the first week, so you can fix the process early, then weekly once the work is consistent. Keep a monthly review for trends and for deciding whether to add hours or tasks.'],
        ['What is a good speed to lead for a real estate assistant?', 'As fast as you can make it during your covered hours. Research published in Harvard Business Review found that companies that tried to contact online leads within an hour were nearly seven times as likely to qualify them as those that waited an hour longer. Set a written target in minutes and measure it from the CRM.'],
        ['Should a VA\'s KPIs include closings?', 'Track closings for the business, but do not judge an admin assistant on them, because closings depend on your agents, the market and the lead source. Judge the assistant on the inputs they control, such as follow-ups completed and appointments set, and never pay an unlicensed assistant per closing.'],
        ['How do I measure the quality of a virtual assistant\'s work?', 'Spot-check a sample each week: listen to a few recorded calls, open a few CRM records and review a few completed files against your checklist. Count the errors you find and track that number over time.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('og_image', asset('assets/images/blog/Report Preparations and Presentations.jpg'))
@section('title', 'Real Estate Virtual Assistant KPIs: What to Track Weekly')
@section('meta_description', 'The KPIs to track for a real estate virtual assistant: lead follow-up, admin, listing and transaction metrics, a weekly scorecard and how to review it.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => 'Real Estate Virtual Assistant KPIs: What to Track Weekly',
        'description' => 'KPIs for a real estate virtual assistant by role: lead follow-up, admin and CRM, listing coordination and transactions, with a weekly scorecard and review routine.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2026-12-28',
        'image' => asset('assets/images/blog/Report Preparations and Presentations.jpg'),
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
                                        <li class="breadcrumb-item active" aria-current="page">Real Estate VA KPIs</li>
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
                            <img width="2240" height="1260" src="{{ asset('assets/images/blog/Report Preparations and Presentations.jpg') }}" alt="Weekly KPI scorecard for a real estate virtual assistant" fetchpriority="high" decoding="async">
                        </div>
                        <div class="blog-content">
                            <div class="blog-post-meta">
                                <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                <span class="category two">December 28, 2026</span>
                            </div>
                            <h1 class="title">Real Estate Virtual Assistant KPIs: What to Track Weekly</h1>

                            <div class="guide-summary">
                                <h2>Quick answer</h2>
                                <p>Track the <strong>KPIs tied to the work you delegated</strong>. For lead follow-up that means <strong>speed to lead, contact rate, appointments set and show rate</strong>. For admin and CRM work it means <strong>tasks done on time, data quality and turnaround</strong>. For listings and transactions it means <strong>deadlines met, missing documents and seller or client updates sent</strong>. Put five to eight of them on one weekly scorecard, pull the numbers from your CRM, and review them together every week.</p>
                            </div>

                            <p>Hiring a real estate virtual assistant is the easy part. Knowing whether the assistant is working is harder, because most of the work happens inside your CRM, inbox and transaction platform where you do not see it. A short list of KPIs fixes that. It shows what got done, what slipped and where your process needs a better checklist, and it gives you and the assistant the same picture of a good week.</p>

                            <h2>Which KPIs matter for a real estate VA?</h2>
                            <p>Pick KPIs by role. An assistant who only does admin should not be judged on appointments, and an ISA should not be judged on how tidy the shared drive is.</p>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Role or task</th><th>KPIs to track</th><th>Where the number comes from</th></tr></thead>
                                    <tbody>
                                        <tr><td>Lead follow-up and ISA calls</td><td>Speed to lead, contact rate, appointments set, show rate</td><td>CRM lead reports and dialer logs</td></tr>
                                        <tr><td>Admin, inbox and calendar</td><td>Requests completed on time, turnaround time, open items at end of day</td><td>Task manager or shared inbox</td></tr>
                                        <tr><td>CRM management</td><td>Records with an owner, stage and next task; duplicates found; stale leads reassigned</td><td>CRM smart lists</td></tr>
                                        <tr><td>Listing coordination</td><td>Days from signed listing to live, seller updates sent, MLS errors found</td><td>Listing checklist and MLS</td></tr>
                                        <tr><td>Transaction coordination</td><td>Deadlines met, missing documents, files complete at closing</td><td>Transaction platform and deadline calendar</td></tr>
                                        <tr><td>Marketing</td><td>Posts and emails published on schedule, approvals turned around</td><td>Content calendar</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <h2>What lead follow-up KPIs should a VA or ISA hit?</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Speed to lead:</strong> minutes from a new inquiry to the first call attempt during covered hours. A study published in <em>Harvard Business Review</em> found that companies that tried to contact online leads within an hour were nearly seven times as likely to qualify them as companies that waited an hour longer. See our <a href="{{ route('blog.speed_to_lead') }}">speed to lead guide</a>.</li>
                                <li style="list-style:decimal;"><strong>Contact rate:</strong> the share of leads the assistant actually spoke with. A low rate usually points to call timing or a missing text follow-up.</li>
                                <li style="list-style:decimal;"><strong>Follow-ups completed:</strong> tasks due this week that were done, from your <a href="{{ route('blog.lead_follow_up_plan') }}">lead follow-up plan</a>.</li>
                                <li style="list-style:decimal;"><strong>Appointments set:</strong> booked buyer consultations and listing appointments, with notes the agent can use.</li>
                                <li style="list-style:decimal;"><strong>Show rate:</strong> appointments that actually happened. It depends on confirmations and a clean hand-off, so it is a fair measure of the assistant&#39;s work.</li>
                                <li style="list-style:decimal;"><strong>Opt-outs logged:</strong> every do-not-call request recorded the same day. This is a compliance check, not a target to grow.</li>
                            </ol>
                            <p>Set your own targets from your first month of data rather than copying someone else&#39;s, because lead sources and markets differ.</p>

                            <h2>What admin and CRM KPIs show the back office is working?</h2>
                            <ul class="guide-list">
                                <li><strong>Requests completed on time:</strong> the share of tasks finished by the agreed deadline.</li>
                                <li><strong>Turnaround time:</strong> how long a routine request (a CMA pull, a calendar change, a document upload) takes from ask to done.</li>
                                <li><strong>End-of-day open items:</strong> what is still waiting and why, in the daily report.</li>
                                <li><strong>CRM data quality:</strong> the share of active contacts with an owner, a stage and a next task. Our <a href="{{ route('blog.crm_cleanup') }}">CRM cleanup checklist</a> shows what "clean" means.</li>
                                <li><strong>Error rate on spot checks:</strong> mistakes found when you review a sample of the week&#39;s work.</li>
                            </ul>

                            <h2>Which listing and transaction KPIs should you track?</h2>
                            <ul class="guide-list">
                                <li><strong>Days from signed listing to live:</strong> measured against your <a href="{{ route('blog.listing_checklist') }}">listing coordinator checklist</a>.</li>
                                <li><strong>Seller updates sent on schedule:</strong> using a <a href="{{ route('blog.seller_update') }}">weekly seller update template</a>.</li>
                                <li><strong>Contract deadlines met:</strong> inspection, appraisal, financing and closing dates confirmed before they are due.</li>
                                <li><strong>Missing documents:</strong> the count of open items per file, chased until zero. See the <a href="{{ route('blog.tc_checklist') }}">transaction coordinator checklist</a>.</li>
                                <li><strong>Files complete at closing:</strong> files that pass your broker&#39;s compliance review the first time.</li>
                            </ul>

                            <h2>What does a weekly VA scorecard look like?</h2>
                            <p>Keep it to one page. A sample layout for an assistant who does lead follow-up and admin:</p>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>KPI</th><th>Target (you set it)</th><th>This week</th><th>Last week</th><th>Note</th></tr></thead>
                                    <tbody>
                                        <tr><td>Speed to lead (minutes, covered hours)</td><td>Your target</td><td></td><td></td><td>Slowest lead and why</td></tr>
                                        <tr><td>Contact rate</td><td>Your target</td><td></td><td></td><td>By lead source</td></tr>
                                        <tr><td>Follow-up tasks completed</td><td>All due tasks</td><td></td><td></td><td>Overdue list</td></tr>
                                        <tr><td>Appointments set / held</td><td>Your target</td><td></td><td></td><td>No-shows and reasons</td></tr>
                                        <tr><td>Requests done on time</td><td>Your target</td><td></td><td></td><td>Anything late</td></tr>
                                        <tr><td>Errors found on spot checks</td><td>Trending down</td><td></td><td></td><td>What changed in the checklist</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p>The assistant fills it in from the CRM every Friday; you read it before a 15-minute call. Add a line for any task you delegate later.</p>

                            <h2>How should you review the numbers with your assistant?</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Week one, daily:</strong> look at the work itself, not just the numbers, and fix the checklist the same day.</li>
                                <li style="list-style:decimal;"><strong>After that, weekly:</strong> go through the scorecard, pick one thing to improve and agree how.</li>
                                <li style="list-style:decimal;"><strong>Monthly:</strong> look at trends and decide whether to add hours, add a task or move a task to a specialist such as an ISA or transaction coordinator.</li>
                                <li style="list-style:decimal;"><strong>Fix the process before the person:</strong> most misses come from an unclear instruction. Update the <a href="{{ route('blog.re_va_sop') }}">SOP</a>, then measure again.</li>
                            </ol>

                            <h2>Which KPIs should you avoid?</h2>
                            <ul class="guide-list">
                                <li><strong>Hours logged on their own:</strong> they show time spent, not results.</li>
                                <li><strong>Raw dial counts:</strong> high dials with low contacts usually means poor timing or a bad list.</li>
                                <li><strong>Closings or commission for an unlicensed assistant:</strong> closings depend on your agents and the market, and in many states paying unlicensed staff per closing breaks license law. See <a href="{{ route('rules.hub') }}">real estate assistant rules by state</a>.</li>
                                <li><strong>Calls to numbers you should not call:</strong> outbound campaigns must follow Do Not Call rules. See our <a href="{{ route('blog.dnc_rules') }}">Do Not Call guide for real estate</a>.</li>
                            </ul>

                            <div class="guide-cta">
                                <p><strong>Want an assistant who reports these numbers every week?</strong> Zingo Assist real estate virtual assistants work in your CRM and send a daily report and a weekly scorecard. Try one free for two days.</p>
                                <a class="btn-guide" href="{{ route('service.real_estate_virtual_assistant') }}">Explore real estate VA services</a>
                            </div>

                            <p>Still choosing a role? Compare an <a href="{{ route('blog.isa_vs_va') }}">ISA and a virtual assistant</a>, or see <a href="{{ route('blog.hire_re_va') }}">how to hire a real estate virtual assistant</a>.</p>

                            <h2>Frequently asked questions</h2>
                            @foreach ($faqs as $f)
                                <h3>{{ $f[0] }}</h3>
                                <p>{{ $f[1] }}</p>
                            @endforeach

                            <h2>Sources</h2>
                            <ul class="guide-list">
                                <li><a href="https://hbr.org/2011/03/the-short-life-of-online-sales-leads" target="_blank" rel="noopener">Harvard Business Review: The Short Life of Online Sales Leads (2011)</a></li>
                                <li><a href="https://www.ftc.gov/business-guidance/resources/complying-telemarketing-sales-rule" target="_blank" rel="noopener">FTC: Complying with the Telemarketing Sales Rule</a></li>
                                <li><a href="https://www.followupboss.com/features/action-plans" target="_blank" rel="noopener">Follow Up Boss: Action plans</a></li>
                            </ul>

                            <p class="guide-note">General guidance for real estate teams, not legal advice. Set targets from your own data and confirm compensation and calling rules with your broker. Last reviewed December 28, 2026.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('partials.blog-footer')
@endsection
