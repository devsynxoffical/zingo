@php
    $page = [
        'updated' => 'December 2026',
        'form_service' => 'Real Estate Answering Service',
        'eyebrow' => 'For agents, teams & property managers',
        'h1' => ['Real Estate', 'Answering Service'],
        'hero' => [
            'A dedicated virtual receptionist who answers your business line, captures every caller in your CRM, books showings and consultations on your calendar and forwards hot leads to you right away. Every call is answered by a trained person who knows your listings and your scripts.',
        ],
        'hero_points' => ['Free 2-day trial', 'Leads logged in your CRM', 'Start in 24 to 48 hours'],
        'cta' => 'Get Your Calls Answered',
        'form_title' => 'Get a real estate answering service',
        'glance' => 'answering',
        'answer' => 'A <strong>real estate answering service</strong> answers calls for an agent, team or property manager when they cannot pick up: it greets callers in your business name, captures their contact details and needs, books showings or consultations, answers basic questions from your listing information and forwards urgent or high-intent calls. Zingo Assist provides this with a <strong>dedicated virtual receptionist</strong> who works in your CRM and calendar during your business hours, billed by the hour instead of per minute.',
        'overview' => [
            'image' => 'assets/images/services/virtual_assistant.jpg',
            'image_alt' => 'Virtual receptionist answering calls for a real estate team',
            'badge' => 'Every call answered',
            'label' => 'Why it matters',
            'title' => 'Missed Calls Are Missed Listings',
            'paragraphs' => [
                'Buyers and sellers who reach voicemail rarely leave a message; they call the next agent. Sign calls, portal leads and past clients all ring while you are at a showing, a listing appointment or a closing.',
                'A dedicated answering assistant picks up in your name, finds out what the caller needs and gets it into your CRM and calendar, so the call turns into an appointment instead of a lost lead.',
            ],
            'list' => [
                'Calls answered in your business name',
                'Every caller logged in your CRM with notes',
                'Showings and consultations booked on your calendar',
                'Hot leads and urgent calls forwarded to you',
            ],
        ],
        'tabs' => [
            'label' => 'How it works',
            'title' => 'What Your Answering Assistant Handles',
            'desc' => 'Click a call type to see how your assistant handles it.',
            'items' => [
                ['fa-sign', 'Sign & listing calls', '<h3>Buyer calls about a listing</h3><ul><li>Answer in your business name and confirm which property the caller is asking about</li><li>Share approved, advertised listing information</li><li>Collect name, phone, email, timeline and financing status</li><li>Book a showing for the agent who will show the property</li><li>Log the call and next step in your CRM</li></ul>', 'assets/images/services/tooba.png'],
                ['fa-home', 'Seller calls', '<h3>Homeowners thinking about selling</h3><ul><li>Collect the property address, timeline and reason for moving</li><li>Book a listing consultation on your calendar</li><li>Forward the call to you right away if you want hot seller leads live</li><li>Questions about price, value or terms go to the licensed agent</li></ul>', 'assets/images/services/arooba.png'],
                ['fa-users', 'Past clients & sphere', '<h3>Your database calling back</h3><ul><li>Recognize past clients and referral partners from your CRM</li><li>Take detailed messages or transfer calls to you</li><li>Schedule calls and meetings</li><li>Update contact records so nothing goes stale</li></ul>', 'assets/images/services/shaheer.png'],
                ['fa-key', 'Tenant & owner calls', '<h3>Property management lines</h3><ul><li>Log maintenance requests and create work orders in your software</li><li>Flag emergencies to your on-call contact by your rules</li><li>Answer routine questions about rent dates and showings</li><li>See our <a href="' . route('service.virtual_property_management') . '">property management virtual assistants</a></li></ul>', 'assets/images/services/Osama.png'],
            ],
        ],
        'cards' => [
            'label' => 'Benefits',
            'title' => 'Why Agents Choose a Dedicated Answering Assistant',
            'items' => [
                ['fa-phone-alt', 'No more voicemail', 'Callers reach a real person who can book the next step instead of a voicemail box.'],
                ['fa-user-check', 'Someone who knows your business', 'The same assistant learns your listings, scripts and calendar, unlike a shared call center.'],
                ['fa-database', 'Every lead in your CRM', 'Calls are logged with notes and tags, so follow-up starts the same day.'],
                ['fa-calendar-check', 'Appointments, not messages', 'Showings and consultations go straight onto your calendar.'],
                ['fa-tasks', 'More than phones', 'Between calls, the assistant can handle CRM updates, scheduling and other admin.'],
                ['fa-dollar-sign', 'Predictable cost', 'Billed by the hour on a part-time or full-time plan, not per minute. See the <a href="' . route('blog.re_va_cost') . '">real estate VA pricing guide</a>.'],
            ],
        ],
        'table' => [
            'label' => 'Compare options',
            'title' => 'Answering Service vs Virtual Receptionist vs ISA',
            'head' => ['', 'Traditional answering service', 'Dedicated virtual receptionist', 'Inside sales agent (ISA)'],
            'rows' => [
                ['Who answers', 'A shared call-center agent', 'The same trained assistant every day', 'A trained sales caller'],
                ['Typical billing', 'Per minute or per call', 'Per hour or monthly plan', 'Per hour or monthly plan'],
                ['What they do', 'Take messages', 'Answer, qualify basics, book appointments, update the CRM', 'Call leads out, qualify and set appointments'],
                ['Inbound or outbound', 'Inbound', 'Inbound, plus admin between calls', 'Mostly outbound'],
                ['Best for', 'Overflow and after-hours messages', 'Agents who want every call turned into an appointment', 'Teams with more leads than time'],
            ],
            'note' => 'Many clients start with a virtual receptionist and add outbound follow-up later. See our <a href="' . route('service.real_estate_isa') . '">real estate ISA services</a>. Property managers can compare a <a href="' . route('blog.pm_answering_service') . '">property management answering service vs a virtual assistant</a>.',
        ],
        'extras' => [
            'pricing' => [
                'label' => 'Pricing',
                'title' => 'Real Estate Answering Service Pricing',
                'desc' => 'What a dedicated answering assistant typically costs per hour and per month in 2026.',
                'plans' => [
                    ['Part-time receptionist', '$8 – $15 / hr', '≈ $640 – $1,200 / month (80 hrs)', 'Covers your busiest hours, for example afternoons and Saturdays.'],
                    ['Full-time receptionist', '$8 – $15 / hr', '≈ $1,300 – $2,400 / month (160 hrs)', 'Every call answered during your business hours, plus admin between calls.', 'Most common'],
                    ['US-based receptionist', '$25 – $45 / hr', '≈ $4,000 – $7,200 / month (160 hrs)', 'Native US receptionist for high-touch client calls.'],
                ],
                'note' => 'Typical US market ranges in 2026, not a Zingo Assist price list. Per-minute answering services can look cheaper at low call volume but rarely book appointments or update your CRM. We quote after a free consultation; see the <a href="' . route('blog.re_va_cost') . '">real estate VA pricing guide</a>.',
            ],
            'day' => [
                'label' => 'A typical day',
                'title' => 'A Day With Your Answering Assistant',
                'desc' => 'A sample schedule for an assistant answering a team&#39;s main line.',
                'items' => [
                    ['9:00', '<strong>Line open:</strong> review overnight voicemails and web leads, call back and log each one.'],
                    ['10:00', '<strong>Sign calls:</strong> answer listing questions from approved information and book showings.'],
                    ['12:00', '<strong>Seller inquiry:</strong> collect details, book a listing consultation and text the agent.'],
                    ['1:30', '<strong>Between calls:</strong> CRM cleanup, showing confirmations and calendar updates.'],
                    ['3:00', '<strong>Past client call:</strong> transfer to the agent, log a referral in the CRM.'],
                    ['5:00', '<strong>End of day:</strong> send the team a summary of calls, new leads and booked appointments.'],
                ],
            ],
            'tools' => [
                'label' => 'Tools',
                'title' => 'Phone and CRM Tools We Work In',
                'items' => [
                    ['Follow Up Boss', 'Lead logging, notes and tasks'],
                    ['kvCORE / BoldTrail', 'Contacts and lead routing'],
                    ['Lofty', 'Lead records and follow-up'],
                    ['RingCentral', 'Business phone lines and call forwarding'],
                    ['Google Voice', 'Shared lines and call forwarding'],
                    ['ShowingTime', 'Showing requests and confirmations'],
                    ['Calendly', 'Consultation booking'],
                    ['Google Workspace', 'Calendars, email and daily call summaries'],
                ],
            ],
        ],
        'faqs' => [
            ['What does a real estate answering service do?', 'It answers calls for an agent, team or property manager in their business name, captures the caller&#39;s details and needs, books showings or consultations, answers basic questions from approved listing information and forwards urgent or high-intent calls. A dedicated virtual receptionist also logs every call in your CRM.'],
            ['How much does a real estate answering service cost?', 'Traditional answering services usually bill per minute or per call. A dedicated virtual receptionist is billed by the hour: typical 2026 market ranges are about $8 to $15 an hour offshore (roughly $640 to $1,200 a month part-time or $1,300 to $2,400 full-time) and $25 to $45 an hour for a US-based receptionist.'],
            ['Is a virtual receptionist better than an answering service for realtors?', 'For most agents, yes, because the same person learns your listings, books appointments and updates your CRM instead of just taking messages. A per-minute answering service can still make sense for occasional overflow or after-hours messages.'],
            ['Can an unlicensed receptionist answer questions about my listings?', 'Usually within limits. Most states let unlicensed assistants answer and forward calls and schedule appointments for the licensee, and Texas lets them confirm a listing&#39;s advertised size, price and terms if they say they are unlicensed. Questions about value, negotiation or contract terms go to the licensed agent. See <a href="' . route('rules.hub') . '">assistant rules by state</a>.'],
            ['Can the answering assistant forward hot leads to me?', 'Yes. You set the rules during onboarding, for example forwarding seller calls and past clients live, texting you about new buyer leads and booking everyone else onto your calendar.'],
            ['How quickly can a real estate answering service start?', 'Most clients start within 24 to 48 hours once call scripts, forwarding rules and CRM access are set up, and you can begin with a free 2-day trial.'],
        ],
        'links' => [
            'title' => 'Related Services',
            'items' => [
                ['Real Estate Virtual Assistant', route('service.real_estate_virtual_assistant')],
                ['Real Estate ISA Services', route('service.real_estate_isa')],
                ['Property Management VA', route('service.virtual_property_management')],
                ['Speed to Lead Guide', route('blog.speed_to_lead')],
                ['Assistant Rules by State', route('rules.hub')],
            ],
        ],
        'final' => [
            'title' => 'Never Miss Another Buyer or Seller Call',
            'text' => 'Tell us your call volume, your busiest hours and the CRM you use. We will set up a trained answering assistant, starting with a free 2-day trial.',
            'list' => ['Calls answered in your name', 'Leads logged in your CRM', 'Appointments booked', 'Free 2-day trial'],
        ],
    ];
@endphp
@extends('layout.main')

@section('title', 'Real Estate Answering Service | Zingo Assist')
@section('meta_description', 'Real estate answering service with a dedicated virtual receptionist: calls answered in your name, leads logged in your CRM, showings booked. Free trial.')

@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/service-page.css') }}">
@endpush

@push('schema')
    @include('partials.schema-page', [
        'type' => 'service',
        'name' => 'Real Estate Answering Service',
        'serviceType' => 'Real estate answering service',
        'description' => 'A dedicated virtual receptionist for real estate agents, teams and property managers: calls answered in your name, leads logged in your CRM, showings and consultations booked.',
        'breadcrumbs' => [['Services', route('service')], ['Real Estate Virtual Assistant', route('service.real_estate_virtual_assistant')]],
        'faqs' => array_map(fn ($f) => [$f[0], html_entity_decode(strip_tags($f[1]), ENT_QUOTES)], $page['faqs']),
    ])
@endpush

@section('content')
    @include('partials.landing', ['page' => $page])
@endsection
