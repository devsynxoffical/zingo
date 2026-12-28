@php
    $faqs = [
        ['What is an SOP for a real estate virtual assistant?', 'A standard operating procedure (SOP) is a short written guide for one recurring task: what starts it, the exact steps in your tools, what "done" looks like, and when the assistant must hand the task back to the agent. It lets a virtual assistant do the work the same way every time without asking you.'],
        ['What SOPs should I write first for a real estate VA?', 'Start with the tasks that repeat every day and cost you leads when they slip: new lead follow-up, CRM logging rules, appointment confirmations, inbox and calendar rules and the end-of-day report. Add listing launch, transaction kickoff and weekly seller updates once those run smoothly.'],
        ['How long should a real estate VA SOP be?', 'Usually one page. If an SOP needs more than about ten steps, split it into two procedures. Pair each written SOP with a short screen recording of you doing the task once.'],
        ['Where should I keep my SOPs?', 'In one shared folder or wiki the assistant can always reach, such as Google Drive, Notion or your CRM&#39;s notes, with one document per task and a "last updated" date at the top.'],
        ['Can an SOP let an unlicensed assistant do licensed work?', 'No. An SOP organizes work; it does not change what the law allows. Each SOP should say which questions go back to the licensed agent, such as price, terms, negotiation and contract advice, and the rules differ by state.'],
    ];
    $sops = [
        ['new-lead', 'New lead follow-up', 'A new lead lands in the CRM.', [
            'Open the lead within 5 minutes during working hours and check the source, property and any message.',
            'Call. If no answer, leave the approved voicemail and send the approved text.',
            'Log the call, text and outcome in the CRM and set the stage.',
            'Apply the new-lead action plan or follow-up task sequence.',
            'If the lead wants to talk price, terms or a showing, book time with the agent; do not answer those questions yourself.',
        ], 'Every new lead has a first touch logged the same day and a next task scheduled.'],
        ['crm', 'CRM logging rules', 'Any call, text, email or meeting with a contact.', [
            'Log the activity on the contact, not in a personal note app.',
            'Update the stage using the definitions in this SOP (for example Lead, Nurture, Hot, Active client, Under contract, Closed).',
            'Add or remove tags only from the approved tag list.',
            'Set the next task with a due date; no contact is left without a next step unless it is closed or archived.',
        ], 'A weekly spot check of ten random contacts finds correct stages and a next task on each.'],
        ['confirm', 'Appointment confirmations', 'An appointment is booked for the agent.', [
            'Add it to the agent&#39;s calendar with the address, contact details and lead notes.',
            'Send the confirmation text or email template the same day.',
            'Send a reminder the day before and again two hours before.',
            'If the client cancels, offer two new times and update the calendar and CRM.',
        ], 'No-shows are logged and the agent never arrives without notes.'],
        ['inbox', 'Inbox and calendar rules', 'Daily, at the start and end of the shift.', [
            'Sort the inbox into folders or labels: action for agent, handled, waiting, reference.',
            'Reply to routine requests with approved templates; flag anything about price, terms or contracts for the agent.',
            'Protect blocked time on the agent&#39;s calendar; never book over it without asking.',
        ], 'The agent&#39;s "action" folder is short and every item in it truly needs the agent.'],
        ['listing', 'Listing launch', 'A listing agreement is signed.', [
            'Create the listing file and checklist in your transaction platform.',
            'Collect seller documents and disclosures and schedule photos and signage.',
            'Prepare the MLS input and listing description as drafts for agent approval.',
            'After approval, publish, then schedule the first seller update.',
        ], 'Listing goes live on the planned date with every document in the file.'],
        ['tc', 'Transaction kickoff', 'A purchase contract is fully executed.', [
            'Open the file and build the deadline calendar from the executed contract.',
            'Send introduction emails to the client, lender, title or escrow and the other agent.',
            'Collect earnest money confirmation and schedule inspections.',
            'Follow the <a href="' . route('blog.tc_checklist') . '">contract-to-close checklist</a> for the rest of the file.',
        ], 'Every contract date has a reminder two business days before it.'],
        ['seller', 'Weekly seller update', 'Every week while a listing is active.', [
            'Pull showings, feedback and online views for the week.',
            'Draft the update with the template and send it to the agent for review.',
            'Send it to the seller once approved and log it in the CRM.',
        ], 'Sellers hear from you every week without having to ask.'],
        ['eod', 'End-of-day report', 'The end of every shift.', [
            'List what was done, what is waiting and what needs the agent.',
            'Note any new hot leads and booked appointments.',
            'Keep it to five lines and send it at the same time each day.',
        ], 'The agent can read it in one minute and knows exactly what to do next.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('og_image', asset('assets/images/blog/Handling Administrative Tasks.jpg'))
@section('title', 'Real Estate Virtual Assistant SOP Template (8 Examples)')
@section('meta_description', 'A real estate VA SOP template plus 8 ready-to-adapt SOPs: lead follow-up, CRM rules, confirmations, listing launch, transaction kickoff and daily reports.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => 'Real Estate Virtual Assistant SOP Template (8 Examples)',
        'description' => 'A one-page SOP template for real estate virtual assistants and eight example procedures to adapt for your team.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2026-11-29',
        'image' => asset('assets/images/blog/Handling Administrative Tasks.jpg'),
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
                                        <li class="breadcrumb-item active" aria-current="page">VA SOP Template</li>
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
                            <img width="2240" height="1260" src="{{ asset('assets/images/blog/Handling Administrative Tasks.jpg') }}" alt="Real estate virtual assistant following a written SOP" fetchpriority="high" decoding="async">
                        </div>
                        <div class="blog-content">
                            <div class="blog-post-meta">
                                <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                <span class="category two">November 29, 2026</span>
                            </div>
                            <h1 class="title">Real Estate Virtual Assistant SOP Template (8 Examples)</h1>

                            <div class="guide-summary">
                                <h2>Quick answer</h2>
                                <p>A <strong>real estate virtual assistant SOP</strong> is a one-page guide for one recurring task. Every SOP needs the same eight fields: <strong>task name, owner, trigger, tools and access, steps, definition of done, hand-back rules and last updated date</strong>. Write the daily ones first (new lead follow-up, CRM logging, appointment confirmations, inbox rules and the end-of-day report), record one short screen video per SOP, and keep them all in one shared folder.</p>
                            </div>

                            <p>Most agents hire an assistant and then explain tasks one at a time, out loud, when they remember. The assistant gets busy, but the work is done differently every week and the agent keeps answering the same questions. SOPs fix that. Below is a copy-ready template and eight example SOPs you can adapt in an afternoon.</p>

                            <h2 id="template">The one-page SOP template</h2>
                            <p>Copy this into a document for each task. Keep it to one page; if a procedure grows past about ten steps, split it in two.</p>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Field</th><th>What to write</th></tr></thead>
                                    <tbody>
                                        <tr><td>Task name</td><td>One clear name, for example "New lead follow-up".</td></tr>
                                        <tr><td>Owner</td><td>Who does it (the assistant) and who approves it (the agent).</td></tr>
                                        <tr><td>Trigger and frequency</td><td>What starts the task: a new lead, a signed contract, every morning, every Friday.</td></tr>
                                        <tr><td>Tools and access</td><td>The CRM, dialer, calendar or transaction platform, and the login the assistant uses (their own seat, never yours).</td></tr>
                                        <tr><td>Steps</td><td>Numbered, one action per line, in the order they happen in the tool.</td></tr>
                                        <tr><td>Definition of done</td><td>How you can check it was done right, in one sentence.</td></tr>
                                        <tr><td>Hand back to the agent when</td><td>The situations the assistant must not handle alone, such as price, terms, negotiation or contract questions.</td></tr>
                                        <tr><td>Video and templates</td><td>Link to the screen recording and any email, text or script templates.</td></tr>
                                        <tr><td>Last updated</td><td>Date and who changed it.</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <h2 id="examples">8 example SOPs for a real estate VA</h2>
                            <p>Adapt the steps to your own tools and brokerage policy. Each example shows the trigger, the steps and the definition of done.</p>
                            @foreach ($sops as $n => $s)
                                <h3 id="{{ $s[0] }}">{{ $n + 1 }}. {{ $s[1] }}</h3>
                                <p><strong>Trigger:</strong> {{ $s[2] }}</p>
                                <ol class="guide-list" style="padding-left:20px;">
                                    @foreach ($s[3] as $step)<li style="list-style:decimal;">{!! $step !!}</li>@endforeach
                                </ol>
                                <p><strong>Done when:</strong> {!! $s[4] !!}</p>
                                @if ($s[0] === 'new-lead')
                                    <p>Speed matters most here. See <a href="{{ route('blog.speed_to_lead') }}">speed to lead in real estate</a> for the response workflow, and <a href="{{ route('blog.follow_up_boss_va') }}">how teams run a VA in Follow Up Boss</a> for action plans and smart lists.</p>
                                @elseif ($s[0] === 'listing')
                                    <p>A dedicated <a href="{{ route('service.listing_coordinator') }}">listing coordinator</a> runs this SOP for every listing.</p>
                                @endif
                            @endforeach

                            <h2 id="record">How to write and record an SOP in 30 minutes</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Do the task once while recording your screen</strong> and talking through each click.</li>
                                <li style="list-style:decimal;"><strong>Have the assistant write the steps</strong> from the video into the template. They will notice the steps you skip.</li>
                                <li style="list-style:decimal;"><strong>Review and add the hand-back rules</strong>: what must come back to you.</li>
                                <li style="list-style:decimal;"><strong>Let the assistant run it for a week</strong>, then fix anything that caused a question.</li>
                                <li style="list-style:decimal;"><strong>Put a last-updated date on it</strong> and review it whenever your tools or process change.</li>
                            </ol>

                            <h2 id="licensing">Keep licensed work with the agent</h2>
                            <p>An SOP organizes work; it does not change what the law allows. Every SOP that touches clients should say which questions go back to the licensed agent: price and value opinions, contract terms, negotiation and anything your state reserves for licensees. Some states also limit prospecting calls by unlicensed staff; Texas, for example, does not allow them. Check your state in our <a href="{{ route('rules.hub') }}">real estate assistant rules by state</a>.</p>

                            <h2 id="which-first">Which SOPs to write first</h2>
                            <p>Pick by frequency and cost of mistakes. Daily tasks that lose leads when they slip come first; listing and transaction SOPs come once those are steady. For the full list of tasks to hand over, use the free <a href="{{ route('blog.re_va_tasks_checklist') }}">real estate VA tasks checklist</a>; for a transaction coordinator, the <a href="{{ route('blog.tc_checklist') }}">transaction coordinator checklist</a> already works as a contract-to-close SOP. Once SOPs are in place, measure them with a <a href="{{ route('blog.re_va_kpis') }}">weekly real estate VA KPI scorecard</a>.</p>

                            <div class="guide-cta">
                                <p><strong>Want an assistant who already works this way?</strong> Zingo Assist real estate VAs are trained on these procedures and on the tools you use, and they help you write your own SOPs in the first week. Try one free for two days.</p>
                                <a class="btn-guide" href="{{ route('service.real_estate_virtual_assistant') }}">Explore real estate VA services</a>
                            </div>

                            <h2>Frequently asked questions</h2>
                            @foreach ($faqs as $f)
                                <h3>{{ $f[0] }}</h3>
                                <p>{!! $f[1] !!}</p>
                            @endforeach

                            <h2>Sources</h2>
                            <ul class="guide-list">
                                <li><a href="https://www.followupboss.com/features/action-plans" target="_blank" rel="noopener">Follow Up Boss: Action plans</a></li>
                                <li><a href="https://www.donotcall.gov/" target="_blank" rel="noopener">National Do Not Call Registry</a></li>
                                <li><a href="{{ route('rules.hub') }}">Zingo Assist: Unlicensed real estate assistant rules by state</a></li>
                            </ul>

                            <p class="guide-note">This guide is general guidance, not legal advice. What an unlicensed assistant may do depends on your state and brokerage. Last reviewed November 29, 2026.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('partials.blog-footer')
@endsection
