@php
    $x = [
        'quote_href' => '#lead-final',
        'pricing' => [
            'label' => 'Pricing',
            'title' => 'Real Estate Cold Calling Pricing',
            'desc' => 'What a dedicated real estate cold caller typically costs per hour and per month in 2026.',
            'plans' => [
                ['Part-time caller', '$8 – $15 / hr', '≈ $640 – $1,200 / month (80 hrs)', 'A daily 4-hour calling block on your best lists.'],
                ['Full-time caller', '$8 – $15 / hr', '≈ $1,300 – $2,400 / month (160 hrs)', 'A dedicated caller working your lists and follow-ups every day.', 'Most common'],
                ['US-based caller', '$25 – $45 / hr', '≈ $4,000 – $7,200 / month (160 hrs)', 'Native US caller for markets where local voices convert better.'],
            ],
            'note' => 'Typical US market ranges in 2026, not a Zingo Assist price list. Budget separately for a dialer seat and data such as expired, FSBO and skip-traced lists (often $50 – $300 / month). We quote after a free consultation; see the <a href="' . route('blog.re_va_cost') . '">real estate VA cost guide</a>.',
        ],
        'day' => [
            'label' => 'A typical day',
            'title' => 'A Day With Your Real Estate Cold Caller',
            'desc' => 'A sample calling day, scheduled inside legal calling hours for each lead&#39;s time zone.',
            'items' => [
                ['8:30', '<strong>List prep:</strong> load fresh expired, FSBO and circle-prospecting lists, already scrubbed against Do Not Call.'],
                ['9:00', '<strong>Power hour:</strong> first calling block on the newest leads, when sellers are most reachable.'],
                ['11:00', '<strong>Follow-ups:</strong> call back everyone who asked for a call today.'],
                ['1:00', '<strong>CRM logging:</strong> notes, motivation, timeline and next call date on every contact.'],
                ['3:00', '<strong>Second block:</strong> past clients, sphere and geographic farm calls.'],
                ['5:00', '<strong>Evening block:</strong> homeowners who work days, until local calling-hour limits.'],
                ['6:30', '<strong>Daily scorecard:</strong> dials, conversations, appointments booked and opt-outs logged.'],
            ],
        ],
        'tools' => [
            'label' => 'Tools',
            'title' => 'Cold Calling Tools We Work In',
            'items' => [
                ['Mojo', 'Triple-line dialing and expired/FSBO data'],
                ['Vulcan7', 'Expired and FSBO leads with dialer'],
                ['REDX', 'Expired, FSBO and pre-foreclosure data'],
                ['BatchDialer', 'Power dialing for investor and agent lists'],
                ['PhoneBurner', 'Dialing sessions and voicemail drops'],
                ['Follow Up Boss', 'Call logging and follow-up tasks'],
                ['kvCORE / BoldTrail', 'Lead notes and appointment tracking'],
                ['Google Calendar', 'Listing appointments booked for you'],
            ],
        ],
    ];
@endphp
@extends('layout.main')

@section('title', 'Real Estate Cold Calling Services for Agents | Zingo Assist')
@section('meta_description', 'Real estate cold calling for agents and brokers: expired, FSBO and circle prospecting calls, appointment setting and CRM updates. Free 2-day trial.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'service',
        'name' => 'Real Estate Cold Calling Services',
        'serviceType' => 'Real estate cold calling',
        'description' => 'Real estate cold calling for agents and brokers: expired, FSBO and circle prospecting calls, appointment setting and CRM updates. Free 2-day trial.',
        'breadcrumbs' => [['Services', route('service')]],
        'faqs' => [
            ['What is real estate cold calling?', 'Real estate cold calling is outbound prospecting where a trained caller contacts homeowners, expired listings, FSBO sellers or geographic farm contacts using an approved script to gauge interest, check timeline and book a listing or buyer appointment for the agent.'],
            ['Is cold calling legal for real estate agents?', 'Yes, when campaigns follow the federal TCPA, the National Do Not Call Registry and state rules. Florida agents must also follow the Florida Telephone Solicitation Act (calling hours 8 a.m. to 8 p.m., no more than three calls on the same subject within 24 hours). Texas unlicensed callers may not call to find out whether someone wants to buy or sell; that activity requires a license under TREC rules.'],
            ['Can an unlicensed real estate assistant make cold calls in Florida?', 'In Florida, an unlicensed assistant may make calls under a licensee\'s supervision but may not solicit listings, discuss price or value, or represent themselves as an agent. Calls must respect the Florida Telephone Solicitation Act calling hours and frequency limits.'],
            ['Can an unlicensed assistant make cold calls in Texas?', 'In Texas, an unlicensed assistant may not call homeowners to find out whether they want to buy or sell, even to set an appointment. That activity requires a license under TREC rules.'],
            ['What lists do you call?', 'We call expired listings, FSBO sellers, circle-prospecting geographic farms, past clients, sphere contacts and investor-focused lists such as pre-foreclosures. All lists are scrubbed against the National Do Not Call Registry and state registries before each session.'],
            ['How quickly can I see results?', 'Most agents see the first appointments set in the first week. Volume and quality build over 30 to 60 days as the caller learns your scripts, handles objections and identifies your best-converting lead types.'],
            ['What dialer and CRM do you work in?', 'We work in Mojo, Vulcan7, REDX, BatchDialer and PhoneBurner for dialing, and log every call in Follow Up Boss, kvCORE, BoldTrail, Lofty and most other real estate CRMs.'],
        ],
    ])
@endpush
@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/service-page.css') }}">
@endpush

@section('content')

<div class="sp-page">

<!-- ===================== HERO ===================== -->
<section class="sp-hero">
    <div class="sp-hero-decor sp-hero-decor--1"></div>
    <div class="sp-hero-decor sp-hero-decor--2"></div>
    <div class="sp-hero-decor sp-hero-decor--3"></div>
    <div class="container">
        <div class="sp-hero-inner">
            <h1 class="sp-hero-title" data-aos="fade-up" data-aos-duration="700">
                Real Estate <span class="sp-hero-title-highlight">Cold Calling Services</span>
            </h1>
            <p class="sp-hero-updated" data-aos="fade-up">Updated: November 2026</p>

            <p class="sp-hero-desc" data-aos="fade-up" data-aos-delay="150" data-aos-duration="700">
                Looking to increase sales and connect with potential clients directly? Our real estate cold calling services at ZingoAssist are designed to help businesses, particularly in the real estate sector, generate high-quality leads and boost conversions. Whether you are a real estate agent, broker, or a B2B company, our expert cold calling team ensures that your outreach is professional, efficient, and results-driven.
            </p>
            <p class="sp-hero-desc" data-aos="fade-up" data-aos-delay="200" data-aos-duration="700">
                With our skilled team, proven strategies, and advanced tools, ZingoAssist delivers cold calling services that maximize ROI, increase your sales pipeline, and drive measurable business growth.
            </p>

            <div class="sp-hero-actions" data-aos="fade-up" data-aos-delay="300" data-aos-duration="700">
                <a href="#lead-final" class="sp-btn sp-btn--white">
                    Get a Free Consultation <i class="fas fa-arrow-right"></i>
                </a>
                <a href="{{ route('contact') }}" class="sp-btn sp-btn--outline">
                    Start Your Cold Calling Campaign <i class="fas fa-rocket"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="sp-section" style="padding-bottom: 0;">
    <div class="container">
        <div class="sp-answer" data-aos="fade-up">
            <span class="sp-answer-label">Quick answer</span>
            <p><strong>Real estate cold calling services</strong> provide trained callers who prospect homeowners for an agent or broker, such as expired listings, FSBO sellers and circle prospecting, check interest and timeline with an approved script, and book listing or buyer appointments on the agent&#39;s calendar. Zingo Assist callers work inside your dialer and CRM, call only lists scrubbed against Do Not Call registries, and start with a free 2-day trial.</p>
        </div>
    </div>
</section>

@include('partials.at-a-glance', ['glance' => 'cold'])

<!-- ===================== ABOUT / OVERVIEW ===================== -->
<section class="sp-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="700">
                <div class="sp-about-icon-placeholder">
                    <i class="fas fa-phone-volume"></i>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-duration="700">
                <span class="sp-about-label">Overview</span>
                <h2 class="sp-about-title">What Are Real Estate Cold Calling Services?</h2>
                <p class="sp-about-text">
                    Cold calling services involve reaching out to potential clients who may not yet be aware of your services or products. At ZingoAssist, we specialize in real estate cold calling services that help agents and businesses generate qualified leads, set appointments, and close deals faster.
                </p>
                <p class="sp-about-text zingo-related"><strong>Want only listing leads? See our <a href="{{ route('service.expired_fsbo_calling') }}">expired &amp; FSBO calling service</a>. Need someone to follow up with inbound leads? See our <a href="{{ route('service.real_estate_isa') }}">real estate ISA services</a>. Calling for investors or wholesalers? See our <a href="{{ route('service.wholesale_cold_calling') }}">wholesale real estate cold calling services</a>. Calling Florida numbers? Read our <a href="{{ route('rules.state', 'florida') . '#cold-calling-laws' }}">Florida cold calling laws guide</a>.</strong></p>
                <p class="sp-about-text">
                    Cold calling remains one of the most direct ways to connect with prospects. It allows your business to engage potential clients personally, answer questions immediately, and create meaningful conversations that can turn into long-term relationships.
                </p>
                <p class="sp-about-text">
                    Our services are tailored for businesses looking to grow their client base by engaging prospects directly through professional and persuasive phone conversations. Using a combination of targeted lists, expertly crafted scripts, and real-time performance tracking, we ensure each call has a higher probability of conversion.
                </p>
                <div class="sp-highlight-box">
                    <p>The goal of our service is simple: to generate high-quality leads, increase appointment rates, and help your business close more deals effectively.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CORE FEATURES ===================== -->
<section class="sp-section sp-section--gray">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">Key Features</span>
            <h2 class="sp-section-title">What Does a Real Estate Cold Caller Do for You?</h2>
            <p class="sp-section-desc">Professional outreach strategies designed to fill your sales pipeline.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-bullseye"></i></div>
                    <h3 class="sp-card-title">Targeted Outreach</h3>
                    <p class="sp-card-text">We identify the ideal audience through demographic research, market analysis, and lead profiling, ensuring every call reaches prospects most likely to convert.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-scroll"></i></div>
                    <h3 class="sp-card-title">Professional Scripts</h3>
                    <p class="sp-card-text">Carefully crafted scripts tailored to your business, goals, and audience. We prioritize a natural, conversational approach that builds trust.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="160">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="far fa-calendar-check"></i></div>
                    <h3 class="sp-card-title">Appointment Setting</h3>
                    <p class="sp-card-text">We set appointments for your sales team with qualified prospects, so your team can focus on closing deals rather than preliminary outreach.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-database"></i></div>
                    <h3 class="sp-card-title">CRM Integration</h3>
                    <p class="sp-card-text">All calls, interactions, and lead information are integrated into your CRM system for seamless lead management and efficient follow-ups.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-chart-line"></i></div>
                    <h3 class="sp-card-title">Performance Reporting</h3>
                    <p class="sp-card-text">Detailed analytics that track call outcomes, lead quality, and campaign performance, enabling continuous refinement for better results.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="160">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-sync-alt"></i></div>
                    <h3 class="sp-card-title">Follow-Up Sequences</h3>
                    <p class="sp-card-text">Structured follow-up sequences using calls, emails, or texts to nurture leads until they are ready to engage or convert.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== WHY CHOOSE US ===================== -->
<section class="sp-section">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">Why Us</span>
            <h2 class="sp-section-title">Why Do Real Estate Agents Outsource Cold Calling?</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-choose-card">
                    <div class="sp-choose-num">01</div>
                    <div>
                        <h4 class="sp-choose-title">Proven Expertise</h4>
                        <p class="sp-choose-text">Our team has years of experience in real estate cold calling services, generating high-quality leads for agents, brokers, and real estate businesses nationwide.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-choose-card">
                    <div class="sp-choose-num">02</div>
                    <div>
                        <h4 class="sp-choose-title">Tailored Campaigns</h4>
                        <p class="sp-choose-text">We design cold calling campaigns that align with your business goals and target audience, ensuring maximum engagement.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="160">
                <div class="sp-choose-card">
                    <div class="sp-choose-num">03</div>
                    <div>
                        <h4 class="sp-choose-title">High-Quality Leads</h4>
                        <p class="sp-choose-text">We focus on delivering leads that are ready to engage, minimizing time spent on unqualified contacts.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-choose-card">
                    <div class="sp-choose-num">04</div>
                    <div>
                        <h4 class="sp-choose-title">Full-Service Management</h4>
                        <p class="sp-choose-text">From scripting to appointment setting, we manage every aspect of your cold calling campaign, allowing you to focus on closing deals.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-choose-card">
                    <div class="sp-choose-num">05</div>
                    <div>
                        <h4 class="sp-choose-title">B2B & B2C Capabilities</h4>
                        <p class="sp-choose-text">We specialize in B2B cold calling services as well as consumer outreach, adapting our approach to your industry and client type.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="160">
                <div class="sp-choose-card">
                    <div class="sp-choose-num">06</div>
                    <div>
                        <h4 class="sp-choose-title">Scalable Solutions</h4>
                        <p class="sp-choose-text">Our campaigns are flexible and scalable, growing alongside your business to meet increasing lead generation needs.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-choose-card">
                    <div class="sp-choose-num">07</div>
                    <div>
                        <h4 class="sp-choose-title">Data-Driven Strategies</h4>
                        <p class="sp-choose-text">By analyzing call metrics and performance data, we continuously optimize campaigns for higher conversion rates.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== PROCESS / WORKFLOW ===================== -->
<section class="sp-section sp-section--gray">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">Workflow</span>
            <h2 class="sp-section-title">How Does Real Estate Cold Calling Work, Step by Step?</h2>
        </div>
        <div class="sp-timeline">
            <div class="sp-timeline-item" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-timeline-dot">1</div>
                <div class="sp-timeline-card">
                    <h4>Consultation & Goal Setting</h4>
                    <p>We start by understanding your business, target market, and sales objectives. This helps us design a cold calling strategy that aligns with your goals and identifies the key performance indicators (KPIs) for success.</p>
                </div>
            </div>
            <div class="sp-timeline-item" data-aos="fade-up" data-aos-delay="100">
                <div class="sp-timeline-dot">2</div>
                <div class="sp-timeline-card">
                    <h4>Prospect Research & List Building</h4>
                    <p>Using advanced tools and market research, we build targeted lists of potential clients most likely to engage with your services. We ensure the leads we contact are relevant, qualified, and aligned with your business goals.</p>
                </div>
            </div>
            <div class="sp-timeline-item" data-aos="fade-up" data-aos-delay="200">
                <div class="sp-timeline-dot">3</div>
                <div class="sp-timeline-card">
                    <h4>Cold Call Execution</h4>
                    <p>Our trained agents execute calls with professionalism, following proven scripts and engaging prospects effectively. They are skilled in objection handling, appointment setting, and creating positive first impressions.</p>
                </div>
            </div>
            <div class="sp-timeline-item" data-aos="fade-up" data-aos-delay="300">
                <div class="sp-timeline-dot">4</div>
                <div class="sp-timeline-card">
                    <h4>Lead Qualification & Follow-Up</h4>
                    <p>We qualify each lead based on your criteria, ensuring that your sales team focuses only on prospects with a high likelihood of conversion. Follow-up sequences nurture leads until they are ready to engage.</p>
                </div>
            </div>
            <div class="sp-timeline-item" data-aos="fade-up" data-aos-delay="400">
                <div class="sp-timeline-dot">5</div>
                <div class="sp-timeline-card">
                    <h4>Performance Reporting & Optimization</h4>
                    <p>Our reports provide actionable insights on campaign performance, call outcomes, and lead quality. This allows continuous optimization to improve results over time.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== IN ACTION ===================== -->
<section class="sp-section">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">In Action</span>
            <h2 class="sp-section-title">Real Estate Cold Calling Services in Action</h2>
        </div>
        <div class="row align-items-center g-5">
            <div class="col-lg-12" data-aos="fade-up" data-aos-delay="100">
                <p class="sp-about-text">
                    Imagine you're a real estate agent struggling to reach potential buyers for new properties. ZingoAssist steps in to:
                </p>
                <ul class="sp-about-list">
                    <li><i class="fas fa-check-circle"></i> Identify your ideal client profile based on location, budget, and property type</li>
                    <li><i class="fas fa-check-circle"></i> Reach out to prospects who may not have considered your listings</li>
                    <li><i class="fas fa-check-circle"></i> Engage in conversations, provide valuable information, and answer questions</li>
                    <li><i class="fas fa-check-circle"></i> Schedule appointments for your sales team to conduct property tours</li>
                </ul>
                <div class="sp-highlight-box mt-4">
                    <p>The result? A consistent pipeline of qualified prospects, reduced lead generation effort, and increased property sales.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== INDUSTRIES ===================== -->
<section class="sp-section sp-section--gray">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">Industries</span>
            <h2 class="sp-section-title">Industries We Serve</h2>
            <p class="sp-section-desc">Our real estate cold calling services cater to a wide range of industries.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-home"></i></div>
                    <h3 class="sp-card-title">Real Estate Agencies & Brokers</h3>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-building"></i></div>
                    <h3 class="sp-card-title">B2B Enterprises</h3>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="160">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-university"></i></div>
                    <h3 class="sp-card-title">Financial Services</h3>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-shopping-cart"></i></div>
                    <h3 class="sp-card-title">E-Commerce Businesses</h3>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-briefcase"></i></div>
                    <h3 class="sp-card-title">Professional Services (Legal, Consulting, etc.)</h3>
                </div>
            </div>
        </div>
        <div class="text-center mt-4" data-aos="fade-up" data-aos-delay="160">
            <p class="sp-about-text">No matter the industry, ZingoAssist crafts strategies that ensure your business generates high-quality leads efficiently.</p>
        </div>
    </div>
</section>

<!-- ===================== STAND OUT ===================== -->
<section class="sp-section">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">What Sets Us Apart</span>
            <h2 class="sp-section-title">Why Our Cold Calling Services Stand Out</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-sliders-h"></i></div>
                    <h3 class="sp-card-title">Customized Solutions</h3>
                    <p class="sp-card-text">We understand every business is unique. Our team develops campaigns tailored to your industry, audience, and objectives.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-microchip"></i></div>
                    <h3 class="sp-card-title">Advanced Technology</h3>
                    <p class="sp-card-text">We leverage advanced analytics, CRM tools, and lead scoring systems to maximize call efficiency and effectiveness.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="160">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-user-tie"></i></div>
                    <h3 class="sp-card-title">Skilled Agents</h3>
                    <p class="sp-card-text">Our cold calling team is trained in persuasive communication, objection handling, and relationship building to ensure maximum results.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-file-alt"></i></div>
                    <h3 class="sp-card-title">Transparent Reporting</h3>
                    <p class="sp-card-text">Receive detailed insights on lead quality, call outcomes, and ROI so you always know your campaign's performance.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-card">
                    <div class="sp-card-icon"><i class="fas fa-trophy"></i></div>
                    <h3 class="sp-card-title">Proven Track Record</h3>
                    <p class="sp-card-text">Our clients consistently see higher appointment rates, improved lead quality, and increased sales after partnering with us.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="sp-section sp-section--gray">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">Success Stories</span>
            <h2 class="sp-section-title">What Our Clients Say</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-testimonial">
                    <p class="sp-testimonial-text">"ZingoAssist helped us fill our pipeline with qualified real estate leads. Their cold calling team is professional, persistent, and highly effective."</p>
                    <p class="sp-testimonial-author">— John D., Realtor</p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-testimonial">
                    <p class="sp-testimonial-text">"The cold calling services from ZingoAssist are exceptional. Our appointment setting has never been easier."</p>
                    <p class="sp-testimonial-author">— Sarah P., Broker</p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-testimonial">
                    <p class="sp-testimonial-text">"Thanks to ZingoAssist, we now have a reliable system for generating B2B leads through cold calls. The results are impressive."</p>
                    <p class="sp-testimonial-author">— Michael R., Business Owner</p>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-testimonial">
                    <p class="sp-testimonial-text">"We increased our property sales by 40% using ZingoAssist's real estate cold calling services. Highly recommended!"</p>
                    <p class="sp-testimonial-author">— Emily T., Realtor</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== BENEFITS ===================== -->
<section class="sp-section sp-section--gray">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">Benefits</span>
            <h2 class="sp-section-title">Benefits of Professional Cold Calling Services</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-benefit">
                    <div class="sp-benefit-icon"><i class="fas fa-stream"></i></div>
                    <div>
                        <h4 class="sp-benefit-title">Consistent Lead Flow</h4>
                        <p class="sp-benefit-text">Keep your sales pipeline full of potential clients ready to engage.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-benefit">
                    <div class="sp-benefit-icon"><i class="fas fa-chart-line"></i></div>
                    <div>
                        <h4 class="sp-benefit-title">Higher Conversion Rates</h4>
                        <p class="sp-benefit-text">Targeted outreach ensures leads are interested and ready to take the next step.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-benefit">
                    <div class="sp-benefit-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <h4 class="sp-benefit-title">Time-Saving</h4>
                        <p class="sp-benefit-text">Your team can focus on closing deals while we handle prospecting and initial outreach.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-benefit">
                    <div class="sp-benefit-icon"><i class="fas fa-expand-arrows-alt"></i></div>
                    <div>
                        <h4 class="sp-benefit-title">Scalable Campaigns</h4>
                        <p class="sp-benefit-text">Increase or reduce campaigns based on your business needs and growth targets.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-benefit">
                    <div class="sp-benefit-icon"><i class="fas fa-chart-bar"></i></div>
                    <div>
                        <h4 class="sp-benefit-title">Data-Driven Decisions</h4>
                        <p class="sp-benefit-text">Analytics guide smarter marketing strategies and campaign improvements.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
                <div class="sp-benefit">
                    <div class="sp-benefit-icon"><i class="fas fa-handshake"></i></div>
                    <div>
                        <h4 class="sp-benefit-title">Enhanced Client Relationships</h4>
                        <p class="sp-benefit-text">Personalized calls build trust, loyalty, and lasting business relationships.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="0">
                <div class="sp-benefit">
                    <div class="sp-benefit-icon"><i class="fas fa-dollar-sign"></i></div>
                    <div>
                        <h4 class="sp-benefit-title">Cost-Effective Marketing</h4>
                        <p class="sp-benefit-text">Cold calling provides measurable ROI compared to other marketing channels.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.role-extras', ['x' => $x])

<!-- ===================== COMPLIANCE ===================== -->
<section class="sp-section">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">Legal &amp; Compliance</span>
            <h2 class="sp-section-title">Is Cold Calling Legal in Florida and Texas?</h2>
        </div>
        <div class="row" data-aos="fade-up" data-aos-delay="80">
            <div class="col-lg-10 offset-lg-1">
                <p>Yes. Cold calling is legal when campaigns comply with the federal Telephone Consumer Protection Act (TCPA) and the National Do Not Call Registry. All lists we call are scrubbed against the DNC Registry before each session. State rules add further requirements that agents and their callers must follow. See our <a href="{{ route('blog.dnc_rules') }}">Do Not Call rules for real estate agents</a>.</p>
                <div class="row mt-4">
                    <div class="col-md-6 mb-4">
                        <div class="sp-benefit" style="height:100%;">
                            <div class="sp-benefit-icon"><i class="fas fa-sun"></i></div>
                            <div>
                                <h4 class="sp-benefit-title">Florida (FTSA)</h4>
                                <p class="sp-benefit-text">The Florida Telephone Solicitation Act limits calls to 8&nbsp;a.m.&ndash;8&nbsp;p.m. in the called party&rsquo;s time zone and no more than three calls on the same subject within 24 hours. An unlicensed assistant may call under a licensee&rsquo;s supervision but may not solicit listings, discuss price or value, or represent themselves as an agent. <a href="{{ route('rules.state', 'florida') }}#cold-calling-laws">Florida cold calling rules &rarr;</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="sp-benefit" style="height:100%;">
                            <div class="sp-benefit-icon"><i class="fas fa-star"></i></div>
                            <div>
                                <h4 class="sp-benefit-title">Texas (TREC)</h4>
                                <p class="sp-benefit-text">Texas TREC rules prohibit an unlicensed assistant from calling homeowners to find out whether they want to buy or sell, even to set an appointment. That activity requires a real estate license. <a href="{{ route('rules.state', 'texas') }}">Texas unlicensed assistant rules &rarr;</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="sp-benefit" style="height:100%;">
                            <div class="sp-benefit-icon"><i class="fas fa-water"></i></div>
                            <div>
                                <h4 class="sp-benefit-title">California (DRE)</h4>
                                <p class="sp-benefit-text">California&rsquo;s DRE lets an unlicensed assistant make limited cold contacts to gauge general interest in the broker&rsquo;s services, with the broker&rsquo;s consent, but not solicit a specific property, try to persuade anyone to use the broker, or discuss price or terms. <a href="{{ route('rules.state', 'california') }}">California unlicensed assistant rules &rarr;</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="sp-benefit" style="height:100%;">
                            <div class="sp-benefit-icon"><i class="fas fa-map"></i></div>
                            <div>
                                <h4 class="sp-benefit-title">Other states</h4>
                                <p class="sp-benefit-text">Georgia, North Carolina, Arizona, New York and Colorado each set their own limits on what unlicensed callers may do. <a href="{{ route('rules.hub') }}">Compare assistant rules by state &rarr;</a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="small text-muted mt-2"><em>This is a general overview, not legal advice. Consult a licensed attorney or your state real estate commission for guidance on your specific situation.</em></p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== FAQ ===================== -->
<section class="sp-section">
    <div class="container">
        <div class="sp-section-header" data-aos="fade-up">
            <span class="sp-label">FAQs</span>
            <h2 class="sp-section-title">Frequently Asked Questions</h2>
        </div>
        <div class="sp-faq-wrap" data-aos="fade-up" data-aos-delay="100">
            <div class="sp-faq">
                <div class="sp-faq-header">
                    <h4 class="sp-faq-q">What is real estate cold calling?</h4>
                    <span class="sp-faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="sp-faq-body">
                    <div class="sp-faq-body-inner">Real estate cold calling is outbound prospecting where a trained caller contacts homeowners, expired listings, FSBO sellers or geographic farm contacts using an approved script to gauge interest, check timeline and book a listing or buyer appointment for the agent.</div>
                </div>
            </div>
            <div class="sp-faq">
                <div class="sp-faq-header">
                    <h4 class="sp-faq-q">Is cold calling legal for real estate agents?</h4>
                    <span class="sp-faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="sp-faq-body">
                    <div class="sp-faq-body-inner">Yes, when campaigns follow the federal TCPA, the National Do Not Call Registry and state rules. Florida agents must also follow the Florida Telephone Solicitation Act (calling hours 8&nbsp;a.m. to 8&nbsp;p.m., no more than three calls on the same subject within 24 hours). Texas unlicensed callers may not call to find out whether someone wants to buy or sell; that activity requires a license under TREC rules.</div>
                </div>
            </div>
            <div class="sp-faq">
                <div class="sp-faq-header">
                    <h4 class="sp-faq-q">Can an unlicensed real estate assistant make cold calls in Florida?</h4>
                    <span class="sp-faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="sp-faq-body">
                    <div class="sp-faq-body-inner">In Florida, an unlicensed assistant may make calls under a licensee's supervision but may not solicit listings, discuss price or value, or represent themselves as an agent. Calls must respect the Florida Telephone Solicitation Act calling hours and frequency limits. <a href="{{ route('rules.state', 'florida') }}#cold-calling-laws">See Florida cold calling rules</a>.</div>
                </div>
            </div>
            <div class="sp-faq">
                <div class="sp-faq-header">
                    <h4 class="sp-faq-q">Can an unlicensed assistant make cold calls in Texas?</h4>
                    <span class="sp-faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="sp-faq-body">
                    <div class="sp-faq-body-inner">In Texas, an unlicensed assistant may not call homeowners to find out whether they want to buy or sell, even to set an appointment. That activity requires a license under TREC rules. <a href="{{ route('rules.state', 'texas') }}">See Texas unlicensed assistant rules</a>.</div>
                </div>
            </div>
            <div class="sp-faq">
                <div class="sp-faq-header">
                    <h4 class="sp-faq-q">What lists do you call?</h4>
                    <span class="sp-faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="sp-faq-body">
                    <div class="sp-faq-body-inner">We call expired listings, FSBO sellers, circle-prospecting geographic farms, past clients, sphere contacts and investor-focused lists such as pre-foreclosures. All lists are scrubbed against the National Do Not Call Registry and state registries before each session.</div>
                </div>
            </div>
            <div class="sp-faq">
                <div class="sp-faq-header">
                    <h4 class="sp-faq-q">How quickly can I see results?</h4>
                    <span class="sp-faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="sp-faq-body">
                    <div class="sp-faq-body-inner">Most agents see the first appointments set in the first week. Volume and quality build over 30 to 60 days as the caller learns your scripts, handles objections and identifies your best-converting lead types.</div>
                </div>
            </div>
            <div class="sp-faq">
                <div class="sp-faq-header">
                    <h4 class="sp-faq-q">What dialer and CRM do you work in?</h4>
                    <span class="sp-faq-toggle"><i class="fas fa-plus"></i></span>
                </div>
                <div class="sp-faq-body">
                    <div class="sp-faq-body-inner">We work in Mojo, Vulcan7, REDX, BatchDialer and PhoneBurner for dialing, and log every call in Follow Up Boss, kvCORE, BoldTrail, Lofty and most other real estate CRMs.</div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.lead-final', ['final' => ['title' => 'Fill Your Calendar With Listing Appointments', 'text' => 'Tell us your market, lists and dialer. We will set up a trained real estate cold caller, starting with a free 2-day trial.', 'list' => ['Daily calling blocks', 'Appointments in your calendar', 'DNC-aware calling', 'Weekly results by list']], 'formService' => 'Real Estate Cold Calling'])

</div><!-- .sp-page -->

<!-- FAQ Accordion Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.sp-faq-header').forEach(function (header) {
        header.addEventListener('click', function () {
            var faq = this.closest('.sp-faq');
            var body = faq.querySelector('.sp-faq-body');
            var isOpen = faq.classList.contains('active');

            document.querySelectorAll('.sp-faq').forEach(function (item) {
                item.classList.remove('active');
                item.querySelector('.sp-faq-body').style.maxHeight = null;
            });

            if (!isOpen) {
                faq.classList.add('active');
                body.style.maxHeight = body.scrollHeight + 'px';
            }
        });
    });
});
</script>

@endsection
