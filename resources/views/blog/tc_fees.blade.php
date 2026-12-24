@php
    $faqs = [
        ['How much does a transaction coordinator charge per file?', 'Most independent transaction coordinators charge a flat fee of about $300 to $600 per closed file in 2026, with $400 to $500 the most commonly quoted range. Licensed coordinators and complex files can cost more.'],
        ['How much does a transaction coordinator cost per transaction?', 'A per-file coordinator usually costs about $300 to $600 per closed transaction. With an hourly virtual coordinator the cost per transaction depends on your volume: a part-time plan of about $640 to $1,200 a month works out to roughly $160 to $300 per file at four closings a month, and less as volume grows.'],
        ['Who pays the transaction coordinator fee?', 'Usually whoever hired the coordinator: the agent, the team or the brokerage. Some agents pass the cost to their client as a separate admin or transaction fee. That only works if it is disclosed and agreed in writing, and it should appear on the closing statement.'],
        ['Is the transaction coordinator fee only paid at closing?', 'Often, but not always. Many per-file coordinators collect their fee at closing, sometimes through the closing statement, while others charge part of it up front or a smaller cancellation fee if the file falls through. Hourly and monthly virtual coordinators are paid for their time whether or not a deal closes.'],
        ['How do transaction coordinators price their services?', 'Most independent coordinators charge a flat fee per closed file, commonly about $300 to $600 in 2026. Some price listing-side setup as a separate, smaller package, add a cancellation fee for files that do not close, or sell hourly or monthly plans to teams with steady volume.'],
        ['Do transaction coordinators get paid if the deal falls through?', 'It depends on the agreement. Many per-file coordinators are paid only at closing, while others charge a smaller cancellation or onboarding fee for files that do not close. Ask before you sign.'],
        ['Is it cheaper to pay per file or hire an hourly virtual transaction coordinator?', 'Per file is simpler when you close a few deals a month. Once you close about four or more a month, an hourly or monthly virtual coordinator who runs every file is usually cheaper, and the same person can also handle listing and admin work.'],
        ['Does a transaction coordinator fee include the transaction software?', 'Usually not. Most coordinators work inside the agent&#39;s or brokerage&#39;s own platform, such as dotloop or SkySlope, so the software is a separate cost paid by whoever holds the account. If a coordinator brings their own software, ask whether its cost is built into the fee.'],
        ['Is a transaction coordinator fee the same for the listing side and the buyer side?', 'Often it is the same flat fee per side. Some coordinators price listing-side setup as a separate, lower package and charge the full fee from contract to close. Dual-agency files are usually billed per side.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('og_image', asset('assets/images/blog/Report Preparations and Presentations.jpg'))
@section('title', 'Transaction Coordinator Fees 2026: How Much TCs Charge')
@section('meta_description', 'How much transaction coordinators charge in 2026: per-file and hourly fees, who pays, whether the fee is paid only at closing, and when hourly costs less.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => 'Transaction Coordinator Fees in 2026: What TCs Charge',
        'description' => 'Per-file and hourly transaction coordinator fees, listing vs buyer side pricing, who pays and when an hourly coordinator costs less.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2026-11-25',
        'dateModified' => '2026-12-24',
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
                                        <li class="breadcrumb-item active" aria-current="page">Transaction Coordinator Fees</li>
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
                            <img width="2240" height="1260" src="{{ asset('assets/images/blog/Report Preparations and Presentations.jpg') }}" alt="Transaction coordinator reviewing fees and closing paperwork" fetchpriority="high" decoding="async">
                        </div>
                        <div class="blog-content">
                            <div class="blog-post-meta">
                                <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                <span class="category two">Updated December 24, 2026</span>
                            </div>
                            <h1 class="title">Transaction Coordinator Fees in 2026: What TCs Charge</h1>

                            <div class="guide-summary">
                                <h2>Quick answer</h2>
                                <p>Most transaction coordinators charge a <strong>flat fee of about $300 to $600 per closed file (per transaction)</strong>, with <strong>$400 to $500</strong> the most common quote. Licensed coordinators and complex files cost more. An <strong>hourly virtual transaction coordinator</strong> runs about <strong>$8 to $15 per hour offshore</strong> or <strong>$25 to $45 per hour in the US</strong>, which usually works out cheaper once you close about four or more deals a month. The agent or brokerage that hires the coordinator normally pays.</p>
                            </div>

                            <p>A good transaction coordinator is the difference between a calm closing and a missed inspection deadline. But fee structures vary more than most agents expect: per file, per side, hourly, monthly, with or without onboarding and cancellation fees. This guide lays out what coordinators charge in 2026, who pays, and how to work out which model is cheapest for your volume.</p>

                            <h2>Transaction coordinator fees at a glance</h2>
                            <p>Typical US ranges in 2026, based on published coordinator price lists and industry guides. Most of these sources sell coordination software or services, so treat them as benchmarks, not quotes.</p>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Fee model</th><th>Typical price</th><th>How it is billed</th><th>Best for</th></tr></thead>
                                    <tbody>
                                        <tr><td>Per file, contract to close</td><td>$300 – $600</td><td>Flat fee, usually paid at closing</td><td>Agents with a few files a month</td></tr>
                                        <tr><td>Listing-side setup package</td><td>Often lower than a full file</td><td>Flat fee per listing</td><td>Listing agents who only want launch and compliance</td></tr>
                                        <tr><td>Licensed coordinator, per file</td><td>Higher; some quote $750 – $1,000</td><td>Flat fee per file</td><td>Files where the brokerage wants a licensee involved</td></tr>
                                        <tr><td>Hourly virtual TC (offshore)</td><td>$8 – $15 / hr</td><td>≈ $640 – $1,200 / month at 80 hours</td><td>Teams with steady volume who want every file covered</td></tr>
                                        <tr><td>Hourly virtual TC (US-based)</td><td>$25 – $45 / hr</td><td>≈ $4,000 – $7,200 / month full-time</td><td>High-touch client communication</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="guide-note" style="border:0;padding-top:0;margin-top:0;">Ranges are indicative market benchmarks, not Zingo Assist pricing. <a href="{{ route('service.real_estate_transaction_coordinator') }}#lead-final">Request a quote</a> for your volume.</p>

                            <h2>What is usually included, and what costs extra</h2>
                            <p>A standard per-file fee normally covers the work in our <a href="{{ route('blog.tc_checklist') }}">contract-to-close checklist</a>: opening the file, building the deadline calendar from the executed contract, coordinating inspections, appraisal, lender and title, chasing signatures, weekly client updates and a complete compliance file for the broker.</p>
                            <p>Watch for these extras when you compare quotes:</p>
                            <ul class="guide-list">
                                <li><strong>Onboarding or setup fee:</strong> a one-time charge to learn your systems and templates.</li>
                                <li><strong>Listing input:</strong> entering the listing into the MLS or building the listing file is sometimes priced separately from the contract-to-close fee.</li>
                                <li><strong>Cancelled files:</strong> some coordinators charge a partial fee when a deal falls through; others are paid only at closing.</li>
                                <li><strong>Rush or short-close files:</strong> a premium for closings inside two or three weeks.</li>
                                <li><strong>Dual-agency files:</strong> usually billed per side.</li>
                            </ul>

                            <h2>Who pays the transaction coordinator fee?</h2>
                            <p>In most cases <strong>the party that hires the coordinator pays</strong>: the agent, the team or the brokerage. A brokerage with an in-house coordinator usually covers the cost as overhead.</p>
                            <p>Some agents pass the fee to their buyer or seller as an "admin" or "transaction" fee. Industry reporting has found these fees increasingly written into buyer and listing agreements, often in the hundreds of dollars per side. If you do this:</p>
                            <ul class="guide-list">
                                <li>Disclose it in writing in the buyer or listing agreement before the client signs.</li>
                                <li>Make sure it appears on the closing statement, so the lender and title company can see it.</li>
                                <li>Check your brokerage policy and your state rules; some brokerages do not allow separate client fees.</li>
                            </ul>

                            <h2 id="paid-at-closing">Is the transaction coordinator fee only paid at closing?</h2>
                            <p>Often, but it depends on the agreement. The common models:</p>
                            <ul class="guide-list">
                                <li><strong>Paid at closing:</strong> the coordinator is paid only when the file closes, either by the agent after closing or as a line item on the closing statement. Simple for the agent, but the coordinator carries the risk of deals that fall through, which is one reason per-file fees sit where they do.</li>
                                <li><strong>Part up front, rest at closing:</strong> a setup or onboarding amount when the file opens and the balance at closing.</li>
                                <li><strong>Cancellation fee:</strong> a smaller fee for files that do not close, to cover the work already done.</li>
                                <li><strong>Hourly or monthly:</strong> a virtual coordinator on an hourly or monthly plan is paid for their time whether or not a given deal closes.</li>
                            </ul>
                            <p>If the fee is charged to your client and paid from the closing, disclose it in writing before the client signs and make sure it appears on the closing statement. In Colorado, Commission Position CP-20, which covers transaction coordinators, warns that payments contingent on closing may violate RESPA; see <a href="{{ route('rules.state', 'colorado') }}">Colorado assistant rules</a> and ask your broker how to structure the fee.</p>

                            <h2>Per file vs hourly: which costs less?</h2>
                            <p>Run the numbers for your own volume. Example with a $450 per-file fee:</p>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Closed files a month</th><th>Per-file at $450</th><th>Part-time virtual TC (80 hrs)</th><th>Part-time cost per file</th></tr></thead>
                                    <tbody>
                                        <tr><td>2</td><td>$900</td><td>$640 – $1,200</td><td>$320 – $600</td></tr>
                                        <tr><td>4</td><td>$1,800</td><td>$640 – $1,200</td><td>$160 – $300</td></tr>
                                        <tr><td>6</td><td>$2,700</td><td>$640 – $1,200 (or full-time at $1,300 – $2,400)</td><td>$107 – $200</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <p>At two files a month, per file is simpler and usually similar in cost. From about four files a month, an hourly coordinator is usually cheaper, and the same person can take on listing coordination and admin. The trade-off: you pay for an hourly coordinator in slow months too. Compare the two roles in <a href="{{ route('blog.tc_vs_va') }}">transaction coordinator vs virtual assistant</a>.</p>

                            <h2 id="software">Transaction coordinator fees vs transaction software costs</h2>
                            <p>The coordinator&#39;s fee and the software are two different costs. Most coordinators work inside the platform the agent or brokerage already pays for (dotloop, SkySlope, Lone Wolf Transactions, Open to Close or a brokerage back office), so the software subscription stays with the account holder. When you compare quotes:</p>
                            <ul class="guide-list">
                                <li>Ask whether the coordinator uses your platform or their own, and whether their own software is included in the fee.</li>
                                <li>Check who keeps the files and the account if you stop working with the coordinator.</li>
                                <li>Check software prices on each vendor&#39;s current pricing page before you budget; plans and prices change, so check whether a plan is billed per user, per office or per file.</li>
                            </ul>

                            <h2 id="pricing-your-services">How to price transaction coordinator services (for coordinators)</h2>
                            <p>If you are a coordinator setting your own fee, start from your time and costs rather than copying a competitor&#39;s price:</p>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Time a few real files</strong> from intake to compliance sign-off, including email and phone time.</li>
                                <li style="list-style:decimal;"><strong>Set the hourly rate you need</strong>, then work out a base fee: hours per file × your hourly rate, plus your software and admin costs per file.</li>
                                <li style="list-style:decimal;"><strong>Allow for files that do not close</strong> if you are paid only at closing, or add a cancellation fee instead.</li>
                                <li style="list-style:decimal;"><strong>Price the extras separately:</strong> listing-side setup, MLS input, rush closings and dual-agency files.</li>
                                <li style="list-style:decimal;"><strong>Check the result against the market range</strong> in the table above ($300 to $600 per file is typical) and offer a monthly plan for agents with steady volume.</li>
                                <li style="list-style:decimal;"><strong>Put it in writing:</strong> scope, fee, timing and cancellation terms. See <a href="{{ route('blog.tc_checklist') }}#agreement">what to include in a transaction coordinator service agreement</a>.</li>
                            </ol>

                            <h2>Questions to ask before you hire a coordinator</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;">Is the fee per file or per side, and is it paid only at closing?</li>
                                <li style="list-style:decimal;">What happens to the fee if the deal cancels?</li>
                                <li style="list-style:decimal;">Which transaction platform and CRM do you already use (dotloop, SkySlope, Follow Up Boss)?</li>
                                <li style="list-style:decimal;">How and how often do you update my clients?</li>
                                <li style="list-style:decimal;">Who covers your files when you are out?</li>
                                <li style="list-style:decimal;">Are you licensed, and what will you not do as an unlicensed coordinator? See <a href="{{ route('rules.hub') }}">real estate assistant rules by state</a>.</li>
                            </ol>

                            <div class="guide-cta">
                                <p><strong>Want every file covered for one monthly cost?</strong> A Zingo Assist virtual transaction coordinator runs your contract-to-close checklist on every deal and updates your clients each week. Try one free for two days.</p>
                                <a class="btn-guide" href="{{ route('service.real_estate_transaction_coordinator') }}">See virtual transaction coordinator services</a>
                            </div>

                            <h2>Frequently asked questions</h2>
                            @foreach ($faqs as $f)
                                <h3>{{ $f[0] }}</h3>
                                <p>{{ $f[1] }}</p>
                            @endforeach

                            <p>For the cost of other real estate roles, see the <a href="{{ route('blog.re_va_cost') }}">real estate virtual assistant cost guide</a>.</p>

                            <h2>Sources</h2>
                            <ul class="guide-list">
                                <li><a href="https://www.rismedia.com/2023/10/23/what-cost-transaction-coordinator-real-estate/" target="_blank" rel="noopener">RISMedia: What does a transaction coordinator cost?</a></li>
                                <li><a href="https://www.paperlesspipeline.com/blog/how-to-determine-your-transaction-coordinator-fee-everything-tcs-need-to-know" target="_blank" rel="noopener">Paperless Pipeline: How to determine your transaction coordinator fee</a></li>
                                <li><a href="https://www.nekst.com/blog/complete-guide-to-real-estate-coordinator-fee-structures-understanding-the-variations" target="_blank" rel="noopener">Nekst: Real estate coordinator fee structures</a></li>
                                <li><a href="https://www.housingwire.com/articles/real-estate-junk-fees-report/" target="_blank" rel="noopener">HousingWire: Real estate admin and junk fees report</a></li>
                            </ul>

                            <p class="guide-note">Fees are typical market ranges observed in 2026 and are provided for budgeting only, not legal or tax advice. Last reviewed December 24, 2026.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('partials.blog-footer')
@endsection
