@php
    $faqs = [
        ['When should you follow up after an open house?', 'The same day, ideally within a few hours, while the visit is fresh. Send a thank-you text or email that evening, call the next day, and then move interested visitors onto a regular follow-up plan.'],
        ['What do you say when following up with open house visitors?', 'Thank them for coming, mention something specific about the home, ask what they thought and whether it fits what they are looking for, and offer one helpful next step such as similar homes, a second showing or a lender introduction.'],
        ['Can you text open house visitors?', 'Only if they gave you their number and agreed to be contacted, for example with a consent line on the sign-in sheet. Include an easy way to opt out and honor it right away.'],
        ['How do you follow up with neighbors who visit an open house?', 'Thank them for stopping by, ask whether they know anyone who might like the area, and offer a free home value review for their own property. Neighbors are often future sellers, so add them to a light nurture plan.'],
        ['What if an open house visitor already has an agent?', 'Respect that relationship. Thank them, offer to answer any questions about the home through their agent, and do not solicit them as a client. Your brokerage and professional rules apply.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('og_image', asset('assets/images/blog/10 Tasks to Outsource to a Virtual Assistant Today.jpg'))
@section('title', 'Open House Follow-Up Scripts and Timeline')
@section('meta_description', 'Open house follow-up scripts and timing: same-day texts and emails, next-day call script, neighbor and buyer scripts, and a 2-week follow-up timeline.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => 'Open House Follow-Up Scripts and Timeline',
        'description' => 'Open house follow-up scripts for buyers and neighbors with a same-day, next-day and two-week timeline, sign-in consent tips and CRM setup.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2026-12-08',
        'image' => asset('assets/images/blog/10 Tasks to Outsource to a Virtual Assistant Today.jpg'),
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
                                        <li class="breadcrumb-item active" aria-current="page">Open House Follow-Up</li>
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
                            <img width="2240" height="1260" src="{{ asset('assets/images/blog/10 Tasks to Outsource to a Virtual Assistant Today.jpg') }}" alt="Agent following up with open house visitors" fetchpriority="high" decoding="async">
                        </div>
                        <div class="blog-content">
                            <div class="blog-post-meta">
                                <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                <span class="category two">December 8, 2026</span>
                            </div>
                            <h1 class="title">Open House Follow-Up Scripts and Timeline</h1>

                            <div class="guide-summary">
                                <h2>Quick answer</h2>
                                <p>Follow up with <strong>open house visitors the same day</strong>: a thank-you text or email that evening, a <strong>call the next day</strong>, and then a two-week plan of useful touches (similar homes, a second showing, a lender introduction). Use different scripts for buyers and neighbors, only text people who agreed on the sign-in sheet, and respect visitors who already work with another agent.</p>
                            </div>

                            <p>An open house can produce a stack of sign-ins and very few appointments. The difference is almost always the follow-up: who gets contacted, how fast and with what. These scripts and the timeline below turn visitors into conversations while the visit is still fresh.</p>

                            <h2>The open house follow-up timeline</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>When</th><th>Touch</th><th>Goal</th></tr></thead>
                                    <tbody>
                                        <tr><td>Same evening</td><td>Thank-you text or email</td><td>Be remembered</td></tr>
                                        <tr><td>Next day</td><td>Phone call</td><td>Find out what they thought and what they need</td></tr>
                                        <tr><td>Days 3 to 5</td><td>Similar homes or a market snapshot</td><td>Add value</td></tr>
                                        <tr><td>Week 2</td><td>Check-in call or text</td><td>Offer a showing or next step</td></tr>
                                        <tr><td>After week 2</td><td>Move to your nurture plan</td><td>Stay in touch until they are ready</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <h2>What should the sign-in sheet capture?</h2>
                            <ul class="guide-list">
                                <li>Name, phone and email.</li>
                                <li>"Are you working with an agent?" (yes or no).</li>
                                <li>"Are you a neighbor, buying, or just looking?"</li>
                                <li>A consent line for follow-up by phone, text and email.</li>
                            </ul>

                            <h2>Which same-day messages work?</h2>
                            <ul class="guide-list">
                                <li><strong>Text (with consent):</strong> "Hi Lisa, thanks for stopping by 45 Pine Street today! Was there anything you wanted to know about the home? Happy to send similar places too."</li>
                                <li><strong>Email:</strong> subject "Thanks for visiting 45 Pine Street". Include the listing link, two similar homes and one line asking what they liked.</li>
                            </ul>

                            <h2>What is the next-day call script for buyers?</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;">"Hi Lisa, it&#39;s Alex from the open house at 45 Pine yesterday. Do you have a minute?"</li>
                                <li style="list-style:decimal;">"What did you think of the home?"</li>
                                <li style="list-style:decimal;">"Is it close to what you&#39;re looking for, or is something missing?"</li>
                                <li style="list-style:decimal;">"When are you hoping to move? Have you talked to a lender yet?"</li>
                                <li style="list-style:decimal;">"I can send a few homes that fit better, or set up a second look at Pine. Which would help more?"</li>
                            </ol>

                            <h2>What do you say to neighbors?</h2>
                            <p>"Hi Mark, thanks for stopping by the open house on your street. Do you know anyone who&#39;d love to live in the neighborhood? And if you&#39;re ever curious what your own home might be worth in this market, I&#39;m happy to put together a free value review." Then add them to a light, monthly nurture list.</p>

                            <h2>What if the visitor already has an agent?</h2>
                            <p>Thank them and offer to answer questions about the home through their agent. Do not try to win them as a client. Mark them in your CRM as represented so nobody on your team solicits them later.</p>

                            <h2>How do you set this up in your CRM?</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;">Enter every sign-in the same evening, tagged with the property and "open house".</li>
                                <li style="list-style:decimal;">Tag the lead type: buyer, neighbor or represented.</li>
                                <li style="list-style:decimal;">Start an open house action plan with the timeline above.</li>
                                <li style="list-style:decimal;">After two weeks, move active buyers to your <a href="{{ route('blog.lead_follow_up_plan') }}">90-day lead follow-up plan</a>.</li>
                            </ol>

                            <h2>Which rules apply?</h2>
                            <p>Text and call only people who gave consent, honor opt-outs and respect calling hours and Do Not Call rules; see our <a href="{{ route('blog.dnc_rules') }}">Do Not Call rules for real estate agents</a>. If an unlicensed assistant makes follow-up calls, check your state&#39;s limits: in Texas, calls asking whether someone wants to buy, sell or lease must be made by a license holder. Compare states on our <a href="{{ route('rules.hub') }}">assistant rules by state</a> page.</p>

                            <div class="guide-cta">
                                <p><strong>Want every open house visitor followed up the same day?</strong> A Zingo Assist ISA enters your sign-ins, sends the thank-yous, calls the next day and books showings for you. Try one free for two days.</p>
                                <a class="btn-guide" href="{{ route('service.real_estate_isa') }}">See real estate ISA services</a>
                            </div>

                            <h2>Frequently asked questions</h2>
                            @foreach ($faqs as $f)
                                <h3>{{ $f[0] }}</h3>
                                <p>{{ $f[1] }}</p>
                            @endforeach

                            <h2>Sources</h2>
                            <ul class="guide-list">
                                <li><a href="https://www.fcc.gov/consumers/guides/stop-unwanted-robocalls-and-texts" target="_blank" rel="noopener">FCC: Stop unwanted robocalls and texts (TCPA)</a></li>
                                <li><a href="{{ route('rules.state', 'texas') }}">Zingo Assist: Texas unlicensed assistant rules</a> (TREC guidance)</li>
                            </ul>

                            <p class="guide-note">Scripts are examples to adapt to your market and brokerage policy. Not legal advice. Last reviewed December 8, 2026.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('partials.blog-footer')
@endsection
