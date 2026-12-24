@php
    // Grouped FAQs. Prices are labelled 2026 market ranges, not a Zingo Assist price list.
    $faqGroups = [
        'Getting started' => [
            ['What does Zingo Assist do?', 'Zingo Assist provides trained virtual assistants for US real estate professionals: agents, teams, brokers, investors, wholesalers and property managers. Our assistants handle CRM and lead follow-up, scheduling, <a href="' . route('service.listing_coordinator') . '">listing coordination</a>, <a href="' . route('service.real_estate_transaction_coordinator') . '">transaction coordination</a>, <a href="' . route('service.real_estate_isa') . '">inside sales</a>, <a href="' . route('service.cold_calling') . '">cold calling</a> and <a href="' . route('service.virtual_property_management') . '">property management admin</a>.'],
            ['What does a real estate virtual assistant do?', 'A real estate virtual assistant works remotely on the administrative side of your business: updating your CRM, following up with leads, managing your inbox and calendar, scheduling showings and appointments, preparing listing paperwork and marketing drafts for your approval, and keeping transaction files organized. See the full list in our <a href="' . route('blog.re_va_tasks_checklist') . '">real estate virtual assistant tasks checklist</a>.'],
            ['How do I know if a virtual assistant is right for me?', 'If inbox management, scheduling, follow-ups, CRM updates or paperwork are taking hours away from clients and new business, a virtual assistant is usually a good fit. Our <a href="' . route('blog.ten_signs_need_virtual_assistant') . '">10 signs you need a virtual assistant</a> guide walks through the most common triggers, and <a href="' . route('blog.hire_re_va') . '">how to hire a real estate virtual assistant</a> covers the hiring steps.'],
            ['Do you offer a free trial?', 'Yes. You can start with a free 2-day trial to see how a Zingo Assist virtual assistant fits your workflow before you commit. <a href="' . route('blog.free_va_trial') . '">See what to expect from the trial</a>.'],
            ['How quickly can a virtual assistant start?', 'Once we understand your requirements and match you with an assistant, most clients can start within 24 to 48 hours.'],
            ['Are your virtual assistants trained and experienced?', 'Yes. Every Zingo Assist virtual assistant is vetted and trained before being matched with a client, and is assigned based on the tools and real estate work your business needs.'],
        ],
        'Cost and hours' => [
            ['How much does a real estate virtual assistant cost?', 'Typical 2026 market ranges are about $8 to $15 per hour for a managed offshore assistant and $25 to $45 per hour for a US-based assistant. Part-time offshore support usually works out to about $640 to $1,200 a month and full-time to about $1,300 to $2,400 a month. These are market ranges, not a Zingo Assist price list; we quote after a free consultation. Details: <a href="' . route('blog.re_va_cost') . '">how much a real estate virtual assistant costs</a>.'],
            ['How much does a transaction coordinator or ISA cost?', 'Transaction coordinators commonly charge about $300 to $600 per closed file, or you can use an hourly virtual coordinator at the ranges above. For inside sales agents, see our breakdown of <a href="' . route('blog.isa_cost') . '">real estate ISA cost</a> and <a href="' . route('blog.tc_fees') . '">transaction coordinator fees</a>.'],
            ['Can I hire a virtual assistant part-time?', 'Yes. We offer part-time and full-time support, and you can scale hours up or down as your workload changes.'],
            ['Which time zones do your assistants work in?', 'We schedule your assistant around your US business hours, and our support team is available 24/7.'],
        ],
        'Real estate rules' => [
            ['Can a virtual assistant make cold calls for my real estate business?', 'It depends on your state and on whether the caller is licensed. Texas, for example, does not let unlicensed assistants call people to ask whether they want to buy, sell or lease, while California allows limited calls to gauge general interest. Every call must also follow the TCPA, the Do Not Call lists and state calling hours. Check your state in <a href="' . route('rules.hub') . '">real estate assistant rules by state</a> and our <a href="' . route('blog.dnc_rules') . '">Do Not Call rules for real estate agents</a>.'],
            ['Can an unlicensed assistant show property?', 'In most states we cover, no: showing property is licensed activity in Florida, Texas, California, Arizona and New York. North Carolina allows unlicensed assistants to show rentals the broker manages, and Colorado allows showings and open houses if the seller or listing broker authorizes it. A virtual assistant works remotely, so showings stay with you either way. Details by state: <a href="' . route('rules.hub') . '">assistant rules by state</a>.'],
            ['Can my virtual assistant access the MLS?', 'Not with your login: MLS rules typically prohibit sharing your user ID and password, even with your own assistant. Ask your MLS whether it offers a separate assistant or clerical login that you sponsor and supervise. Setup steps: <a href="' . route('blog.va_mls_access') . '">can a virtual assistant access the MLS?</a>'],
            ['Can I pay my assistant a commission or a bonus per closing?', 'Avoid it. Several states, including Florida, Texas, California and New York, do not allow paying unlicensed assistants for licensed activity or sharing commissions with them. Pay hourly or a salary and confirm the setup with your broker.'],
            ['Is real estate cold calling legal?', 'Cold calling is legal in the United States when campaigns follow the federal TCPA, the National Do Not Call Registry and state rules such as Florida&#39;s Telephone Solicitation Act. Our <a href="' . route('rules.state', 'florida') . '#cold-calling-laws' . '">Florida cold calling laws guide</a> explains calling hours, DNC scrubbing and consent requirements.'],
        ],
        'Working together' => [
            ['What is the difference between a virtual assistant, an ISA and a transaction coordinator?', 'A virtual assistant handles general admin such as CRM, inbox, scheduling and marketing support. An inside sales agent (ISA) makes calls to qualify leads and book appointments. A transaction coordinator manages deals from contract to close. Compare them in <a href="' . route('blog.isa_vs_va') . '">ISA vs virtual assistant</a> and <a href="' . route('blog.tc_vs_va') . '">transaction coordinator vs virtual assistant</a>.'],
            ['Which tools do your assistants use?', 'Our real estate assistants work in Follow Up Boss, kvCORE/BoldTrail, Lofty, dotloop, SkySlope, your MLS, dialers such as Mojo, BatchDialer, PhoneBurner and Vulcan7, and Google Workspace. They work inside your accounts, so your data stays in your systems.'],
            ['How do I communicate with my virtual assistant?', 'You can work with your assistant by email, phone, video calls, Slack, WhatsApp or the project-management tool you already use. We set up a communication routine that matches your workflow.'],
            ['How do you keep my business data secure?', 'Assistants work under confidentiality agreements and are trained in privacy best practices. We recommend giving assistants role-based access to tools such as your CRM and password managers instead of sharing personal logins, so you can remove access at any time.'],
        ],
    ];
    $faqs = array_merge(...array_values($faqGroups));
@endphp
@extends('layout.main')

@section('title', 'Real Estate Virtual Assistant FAQ: Cost, Trial and Rules')
@section('meta_description', 'Answers about hiring a real estate virtual assistant: what they do, 2026 cost ranges, the free 2-day trial, state license rules, MLS access and security.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'page',
        'name' => 'Frequently Asked Questions',
        'description' => 'Answers to common questions about hiring a Zingo Assist real estate virtual assistant.',
        'faqs' => array_map(fn ($f) => [$f[0], html_entity_decode(strip_tags($f[1]), ENT_QUOTES)], $faqs),
    ])
@endpush


@push('css')
    <style>
        .header-section {
            background: #A52673;
        }
        
        /* FAQ Page Improvements */
        .faq-group-title { font-size: 24px; margin: 36px 0 14px; color: #1f1235; }
        .faq-group-title:first-child { margin-top: 0; }
        .faq-section {
            background: #f8f9fa;
        }
        
        .faq-wrapper {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
            overflow: hidden;
            padding: 10px 0;
        }
        
        .faq-item {
            border-bottom: 2px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .faq-item:last-child {
            border-bottom: none;
        }
        
        .faq-item:hover {
            background: #fafafa;
        }
        
        .faq-item.active {
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .faq-title {
            padding: 30px 35px;
            margin: 0;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            background: #fff;
            border: none;
            width: 100%;
            text-align: left;
        }
        
        .faq-title:hover {
            background: #f8f9fa;
        }
        
        .faq-item.active .faq-title {
            background: #fafafa;
        }
        
        .faq-title .title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
            flex: 1;
            letter-spacing: -0.3px;
        }
        
        .faq-item.active .faq-title .title {
            color: #A52673;
        }
        
        .faq-title .right-icon {
            width: 35px;
            height: 35px;
            background: #A52673;
            border-radius: 50%;
            position: relative;
            transition: all 0.3s ease;
            flex-shrink: 0;
            margin-left: 20px;
            box-shadow: 0 2px 8px rgba(165, 38, 115, 0.3);
        }
        
        .faq-title .right-icon::before,
        .faq-title .right-icon::after {
            content: '';
            position: absolute;
            background: #fff;
            transition: all 0.3s ease;
        }
        
        .faq-title .right-icon::before {
            width: 14px;
            height: 2.5px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .faq-title .right-icon::after {
            width: 2.5px;
            height: 14px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        
        .faq-item.active .faq-title .right-icon::after {
            transform: translate(-50%, -50%) rotate(90deg);
        }
        
        .faq-item.active .faq-title .right-icon {
            background: #8B1E5A;
            transform: scale(1.05);
        }
        
        .faq-content {
            padding: 25px 30px 30px;
            background: #ffffff;
            border-top: 2px solid #f0f0f0;
            display: none;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }
        
        .faq-item.open .faq-content,
        .faq-item.active .faq-content {
            display: block !important;
            max-height: 2000px;
            padding: 25px 30px 30px;
            visibility: visible !important;
            opacity: 1 !important;
        }
        
        .faq-content p {
            font-size: 1.15rem !important;
            line-height: 1.9 !important;
            color: #000000 !important;
            margin-bottom: 25px !important;
            font-weight: 500 !important;
            letter-spacing: 0.1px;
            opacity: 1 !important;
            text-shadow: none !important;
            visibility: visible !important;
            display: block !important;
        }
        
        .faq-content {
            color: #000000 !important;
        }
        
        .faq-content * {
            color: inherit;
        }
        
        .faq-inner-thumb-area {
            text-align: center;
            margin-top: 20px;
        }
        
        .faq-inner-thumb img {
            max-width: 200px;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .banner-section.two {
            background: linear-gradient(135deg, #A52673 0%, #8B1E5A 100%);
        }
        
        .banner-content .title {
            color: #fff;
            font-size: 3rem;
            font-weight: 700;
        }
        
        @media (max-width: 768px) {
            .banner-content .title {
                font-size: 2.2rem;
            }
            
            .faq-title {
                padding: 25px 20px;
            }
            
            .faq-content {
                padding: 0 20px 25px;
            }
            
            .faq-title .title {
                font-size: 1.25rem;
                font-weight: 700;
            }
            
            .faq-content p {
                font-size: 1.1rem;
                line-height: 1.8;
                color: #000000;
                font-weight: 500;
            }
            
            .faq-title .right-icon {
                width: 32px;
                height: 32px;
                margin-left: 15px;
            }
        }
    </style>
@endpush


@section('content')
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
        Start Banner
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <section class="banner-section two inner">
        <div class="banner-element-four two">
            <img width="44" height="54" src="{{ asset('assets/images/element/element-5.png') }}" alt="" loading="lazy" decoding="async">
        </div>
        <div class="banner-element-five two">
            <img width="29" height="28" src="{{ asset('assets/images/element/element-7.png') }}" alt="" loading="lazy" decoding="async">
        </div>
        <div class="banner-element-nineteen two">
            <img width="48" height="44" src="{{ asset('assets/images/element/element-6.png') }}" alt="" loading="lazy" decoding="async">
        </div>
        <div class="banner-element-twenty-two two">
            <img width="334" height="296" src="{{ asset('assets/images/element/element-69.png') }}" alt="" loading="lazy" decoding="async">
        </div>
        <div class="banner-element-twenty-three two">
            <img width="436" height="455" src="{{ asset('assets/images/element/element-70.png') }}" alt="" loading="lazy" decoding="async">
        </div>
        <div class="container">
            <div class="row justify-content-center align-items-center mb-30-none">
                <div class="col-xl-12 mb-30">
                    <div class="banner-content two">
                        <div class="banner-content-header">
                            <h1 class="title">Frequently Asked Questions About Hiring a Virtual Assistant</h1>
                            <div class="breadcrumb-area">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">FAQ</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Banner
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Scroll-To-Top
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <a href="#" class="scrollToTop" aria-label="Scroll to top"><i class="fas fa-angle-double-up"></i></a>
    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    End Scroll-To-Top
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->


    <!--~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
    Start Faq
    ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~-->
    <section class="faq-section ptb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-lg-12">
                    @php $n = 0; @endphp
                    @foreach ($faqGroups as $group => $items)
                    <h2 class="faq-group-title">{{ $group }}</h2>
                    <div class="faq-wrapper">
                        @foreach ($items as $faq)
                        <div class="faq-item{{ $n++ === 0 ? ' active open' : '' }}">
                            <h3 class="faq-title"><span class="title">{{ $faq[0] }}</span><span class="right-icon"></span></h3>
                            <div class="faq-content">
                                <p>{!! $faq[1] !!}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-item');
            
            // Initialize - hide all FAQ content except the one with 'active open'
            faqItems.forEach(item => {
                const content = item.querySelector('.faq-content');
                if (!item.classList.contains('open') && !item.classList.contains('active')) {
                    content.style.display = 'none';
                    content.style.maxHeight = '0';
                } else {
                    content.style.display = 'block';
                    content.style.maxHeight = '2000px';
                }
            });
            
            // Add click event to each FAQ title
            faqItems.forEach(item => {
                const title = item.querySelector('.faq-title');
                const content = item.querySelector('.faq-content');
                
                title.addEventListener('click', function() {
                    const isActive = item.classList.contains('active');
                    
                    // Close all FAQ items
                    faqItems.forEach(otherItem => {
                        if (otherItem !== item) {
                            otherItem.classList.remove('active', 'open');
                            const otherContent = otherItem.querySelector('.faq-content');
                            otherContent.style.display = 'none';
                            otherContent.style.maxHeight = '0';
                        }
                    });
                    
                    // Toggle current item
                    if (isActive) {
                        item.classList.remove('active', 'open');
                        content.style.display = 'none';
                        content.style.maxHeight = '0';
                    } else {
                        item.classList.add('active', 'open');
                        content.style.display = 'block';
                        content.style.maxHeight = '2000px';
                        // Force visibility
                        content.style.opacity = '1';
                        content.style.color = '#000000';
                    }
                });
            });
        });
    </script>

@endsection
