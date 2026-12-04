<?php

/*
 * "At a glance" key facts for each landing page (AEO / GEO).
 * One short, factual row per item so search and answer engines can quote it.
 * Prices are typical US market ranges already stated on each page, not a Zingo price list.
 * Keep in sync with the pricing and tools sections of the pages.
 */

$cost = '$8 to $15 per hour with a managed offshore assistant (about $1,300 to $2,400 a month full-time); $25 to $45 per hour for a US-based assistant. Typical 2026 market ranges, not a Zingo price list.';
$coverage = 'US-managed from St. Petersburg, FL. Assistants are scheduled around your US business hours.';
$trial = 'Free 2-day trial before you commit.';

return [
    'hub' => [
        'title' => 'Real estate virtual assistant at a glance',
        'rows' => [
            ['What it is', 'A remote assistant who handles the admin, marketing and lead-management work behind a real estate business while the licensed agent sells.'],
            ['Best for', 'Solo agents, teams, brokers, investors and property managers.'],
            ['Typical tasks', 'CRM updates, lead follow-up, listing input, showing scheduling, transaction paperwork, email and social media.'],
            ['Roles', 'General real estate VA, ISA, transaction coordinator, listing coordinator, cold caller, property management VA.'],
            ['Typical cost', $cost],
            ['Tools', 'Follow Up Boss, kvCORE / BoldTrail, Lofty, dotloop, SkySlope, your MLS, dialers, Google Workspace, Canva, Mailchimp.'],
            ['Coverage', $coverage],
            ['Licensing', 'Unlicensed assistants support the agent; what they may do varies by state. See <a href="' . route('rules.hub') . '">assistant rules by state</a>.'],
            ['Trial', $trial],
        ],
    ],
    'isa' => [
        'title' => 'Real estate ISA services at a glance',
        'rows' => [
            ['What it is', 'An inside sales agent who calls and texts new and old leads, qualifies them and books appointments for your agents.'],
            ['Best for', 'Agents and teams with online, Zillow, sphere or open-house leads they cannot follow up fast enough.'],
            ['Typical tasks', 'Speed-to-lead calls, qualification (timeline, motivation, financing), long-term nurture, appointment setting, CRM notes.'],
            ['Typical cost', $cost],
            ['Tools', 'Follow Up Boss, kvCORE / BoldTrail, Lofty, Mojo / BatchDialer, PhoneBurner, Zillow Premier Agent.'],
            ['Compliance', 'Calls follow the TCPA and Do Not Call rules; some states limit unlicensed prospecting. See <a href="' . route('rules.hub') . '">rules by state</a>.'],
            ['Coverage', $coverage],
            ['Trial', $trial],
        ],
    ],
    'tc' => [
        'title' => 'Virtual transaction coordinator at a glance',
        'rows' => [
            ['What it is', 'A coordinator who manages each deal from accepted contract to closing under the licensed agent.'],
            ['Best for', 'Agents and teams closing several deals a month who want deadlines and paperwork off their plate.'],
            ['Typical tasks', 'Deadline calendar, documents and signatures, inspections and appraisal scheduling, lender and title updates, weekly client updates, compliance file.'],
            ['Typical cost', 'Per-file coordinators commonly charge $300 to $600 per closed file; an hourly virtual coordinator costs $8 to $15 per hour offshore or $25 to $45 per hour US-based. See <a href="' . route('blog.tc_fees') . '">transaction coordinator fees</a>.'],
            ['Tools', 'dotloop, SkySlope, DocuSign, Lone Wolf Transactions, Brokermint, Open to Close, Follow Up Boss.'],
            ['Free template', '<a href="' . route('blog.tc_checklist') . '">Contract-to-close checklist</a> (online and PDF).'],
            ['Coverage', $coverage],
            ['Trial', $trial],
        ],
    ],
    'listing' => [
        'title' => 'Virtual listing coordinator at a glance',
        'rows' => [
            ['What it is', 'A coordinator who gets each listing on the market and keeps it moving until it goes under contract.'],
            ['Best for', 'Listing agents and teams with several active listings.'],
            ['Typical tasks', 'Seller documents and disclosures, MLS input, photos and signage, listing copy for approval, showings and feedback, weekly seller updates.'],
            ['Typical cost', $cost],
            ['Tools', 'Your MLS, ShowingTime, dotloop, SkySlope, Follow Up Boss, Canva, Mailchimp.'],
            ['Related role', 'A transaction coordinator takes over at accepted contract. See <a href="' . route('service.real_estate_transaction_coordinator') . '">transaction coordinator services</a>.'],
            ['Coverage', $coverage],
            ['Trial', $trial],
        ],
    ],
    'cold' => [
        'title' => 'Real estate cold calling at a glance',
        'rows' => [
            ['What it is', 'Trained callers who prospect homeowners for you and book listing or buyer appointments.'],
            ['Best for', 'Agents and brokers who want a steady flow of appointments without dialing themselves.'],
            ['Lead types', 'Expired listings, FSBO, circle prospecting, old leads and sphere.'],
            ['Typical cost', $cost],
            ['Tools', 'Mojo, Vulcan7, REDX, BatchDialer, PhoneBurner, Follow Up Boss, kvCORE / BoldTrail.'],
            ['Compliance', 'Every list is scrubbed against Do Not Call registries and calls follow the TCPA. Texas does not allow unlicensed prospecting calls; see <a href="' . route('rules.hub') . '">rules by state</a>.'],
            ['Coverage', $coverage],
            ['Trial', $trial],
        ],
    ],
    'expired' => [
        'title' => 'Expired and FSBO cold calling at a glance',
        'rows' => [
            ['What it is', 'Outbound calling to owners of expired, withdrawn and for-sale-by-owner listings to book listing appointments.'],
            ['Best for', 'Listing agents who want more listing appointments from data they already buy.'],
            ['Typical tasks', 'Calling and follow-up from your lists, objection handling with approved scripts, appointment booking, CRM notes.'],
            ['Typical cost', $cost],
            ['Scripts', 'Free <a href="' . route('blog.isa_scripts_expired_fsbo') . '">ISA scripts for expired and FSBO leads</a>.'],
            ['Compliance', 'Do Not Call scrubbing and TCPA rules on every campaign; state licensing limits apply. See <a href="' . route('rules.hub') . '">rules by state</a>.'],
            ['Trial', $trial],
        ],
    ],
    'wholesale' => [
        'title' => 'Wholesale cold calling at a glance',
        'rows' => [
            ['What it is', 'Calling property owners from targeted lists to find sellers motivated to sell off-market.'],
            ['Best for', 'Wholesalers and investors who need a full pipeline of qualified seller leads.'],
            ['Lead types', 'Absentee owners, tired landlords, pre-foreclosures, probate and vacant properties.'],
            ['Typical tasks', 'Dialing, qualifying condition, motivation, timeline and price, logging leads and handing hot sellers to you.'],
            ['Typical cost', $cost],
            ['Related role', '<a href="' . route('service.investor_va') . '">Virtual assistant for real estate investors</a> for list building, skip tracing and CRM work.'],
            ['Trial', $trial],
        ],
    ],
    'pm' => [
        'title' => 'Property management virtual assistant at a glance',
        'rows' => [
            ['What it is', 'A remote assistant who handles tenant communication, maintenance coordination and back-office work for landlords and property managers.'],
            ['Best for', 'Landlords and property management companies growing their door count.'],
            ['Typical tasks', 'Tenant calls and email, work orders and vendor dispatch, rent reminders, leasing inquiries and showing scheduling, data entry, owner reports.'],
            ['Typical cost', $cost . ' See the <a href="' . route('blog.pm_va_cost') . '">property management VA cost guide</a>.'],
            ['Tools', 'AppFolio, Buildium, Rent Manager, Yardi, Google Workspace, your phone system.'],
            ['Compliance', 'Fair Housing rules apply to every tenant and applicant conversation; leasing limits depend on your state.'],
            ['Coverage', $coverage],
            ['Trial', $trial],
        ],
    ],
    'investor' => [
        'title' => 'Virtual assistant for real estate investors at a glance',
        'rows' => [
            ['What it is', 'An assistant who runs the repeatable work behind every deal so you can focus on offers and closings.'],
            ['Best for', 'Wholesalers, flippers and buy-and-hold investors.'],
            ['Typical tasks', 'List building and cleaning, skip tracing coordination, CRM logging and follow-up, comps for your review, dispositions marketing, deal tracking.'],
            ['Typical cost', $cost],
            ['Tools', 'REsimpli, Podio, InvestorFuse, PropStream, BatchLeads / BatchDialer, Google Workspace.'],
            ['Related role', '<a href="' . route('service.wholesale_cold_calling') . '">Wholesale cold calling</a> for seller prospecting.'],
            ['Trial', $trial],
        ],
    ],
    'tampa' => [
        'title' => 'Tampa Bay real estate virtual assistant at a glance',
        'rows' => [
            ['What it is', 'Real estate virtual assistants for agents, investors and property managers in Tampa, St. Petersburg and the Tampa Bay area.'],
            ['Based in', 'St. Petersburg, FL (Eastern Time).'],
            ['Typical tasks', 'CRM and lead follow-up, listing input, showing scheduling, transaction paperwork and marketing.'],
            ['Typical cost', $cost],
            ['Florida rules', 'What an unlicensed assistant may do in Florida: <a href="' . route('rules.state', 'florida') . '">Florida assistant rules</a>.'],
            ['Trial', $trial],
        ],
    ],
    'home' => [
        'title' => 'Zingo Assist at a glance',
        'rows' => [
            ['What we do', 'Trained remote assistants for US real estate agents, teams, investors and property managers.'],
            ['Roles', 'Real estate VA, ISA, transaction coordinator, listing coordinator, cold caller, property management VA, investor VA.'],
            ['Typical cost', $cost],
            ['Where', $coverage],
            ['Free resources', '<a href="' . route('rules.hub') . '">Assistant rules by state</a>, <a href="' . route('blog.tc_checklist') . '">TC checklist</a>, <a href="' . route('tool.va_roi_calculator') . '">VA ROI calculator</a>.'],
            ['Trial', $trial],
        ],
    ],
    'leadgen' => [
        'title' => 'Real estate lead generation at a glance',
        'rows' => [
            ['What it is', 'A done-for-you service that finds, researches, contacts and qualifies prospects, then delivers sales-ready leads and booked appointments into your CRM.'],
            ['Best for', 'Real estate agents, teams, brokerages and investors who need a steady flow of appointments without hiring in-house callers. B2B campaigns are also available.'],
            ['Lead sources', 'Expired and FSBO listings, absentee owners, pre-foreclosure and probate lists, past clients and sphere, and online leads from your website or portals.'],
            ['What is included', 'List building and research, outbound calls and texts, lead qualification, appointment setting, nurture follow-up and CRM logging.'],
            ['Real estate options', '<a href="' . route('service.real_estate_isa') . '">ISA services</a>, <a href="' . route('service.cold_calling') . '">real estate cold calling</a>, <a href="' . route('service.expired_fsbo_calling') . '">expired and FSBO calling</a>, <a href="' . route('service.wholesale_cold_calling') . '">wholesale cold calling</a>.'],
            ['Tools', 'Your CRM (Follow Up Boss, kvCORE / BoldTrail, Lofty and others), dialers such as Mojo, BatchDialer and PhoneBurner, and list tools such as PropStream.'],
            ['Compliance', 'Outbound calls follow the TCPA and Do Not Call rules; some states limit what unlicensed callers may do. See <a href="' . route('rules.hub') . '">rules by state</a>.'],
            ['Coverage', $coverage],
            ['Trial', $trial],
        ],
    ],
    'crm' => [
        'title' => 'CRM management services at a glance',
        'rows' => [
            ['What it is', 'A virtual CRM administrator who keeps your contacts, pipeline stages, tags and follow-up tasks clean and current.'],
            ['Typical tasks', 'Data entry and cleanup, deduplication, lead routing, pipeline and tag maintenance, follow-up reminders, simple automations and weekly reports.'],
            ['CRMs supported', 'Follow Up Boss, kvCORE / BoldTrail, Lofty, HubSpot, Salesforce, Zoho and similar platforms.'],
            ['Best for', 'Real estate teams and small businesses whose CRM is full of stale or duplicate records and missed follow-ups.'],
            ['Coverage', $coverage],
            ['Trial', $trial],
        ],
    ],
    'services' => [
        'title' => 'Zingo Assist services at a glance',
        'rows' => [
            ['Core focus', 'Remote virtual assistants for US real estate agents, teams, investors and property managers.'],
            ['Real estate roles', '<a href="' . route('service.real_estate_virtual_assistant') . '">Real estate VA</a>, <a href="' . route('service.real_estate_isa') . '">ISA</a>, <a href="' . route('service.real_estate_transaction_coordinator') . '">transaction coordinator</a>, <a href="' . route('service.listing_coordinator') . '">listing coordinator</a>, <a href="' . route('service.answering_service') . '">answering service</a>, <a href="' . route('service.virtual_property_management') . '">property management VA</a>, <a href="' . route('service.investor_va') . '">investor VA</a>.'],
            ['Calling and leads', '<a href="' . route('service.cold_calling') . '">Cold calling</a>, <a href="' . route('service.expired_fsbo_calling') . '">expired and FSBO calling</a>, <a href="' . route('service.wholesale_cold_calling') . '">wholesale calling</a>, <a href="' . route('service.lead_generation') . '">lead generation</a>.'],
            ['Business support', '<a href="' . route('service.crm_management') . '">Real estate CRM management</a> and administrative support for agents and teams.'],
            ['Typical cost', $cost],
            ['Coverage', $coverage],
            ['Trial', $trial],
        ],
    ],
    'about' => [
        'title' => 'Zingo Assist company facts',
        'rows' => [
            ['Company', 'Zingo Assist, a real estate virtual assistant company for US agents, teams, investors and property managers.'],
            ['Based in', 'St. Petersburg, Florida (Eastern Time).'],
            ['Serves', 'Real estate agents, teams, brokers, investors and property managers across the United States.'],
            ['Services', 'Real estate virtual assistants, ISAs, transaction and listing coordinators, cold calling, property management VAs, lead generation and CRM management.'],
            ['Contact', '<a href="mailto:sales@zingoassist.us">sales@zingoassist.us</a> or the <a href="' . route('contact') . '">contact page</a>.'],
            ['Editorial standards', 'Guides are researched against primary sources and reviewed under our <a href="' . route('editorial') . '">editorial policy</a>.'],
            ['Trial', $trial],
        ],
    ],
    'roi' => [
        'title' => 'VA ROI calculator at a glance',
        'rows' => [
            ['What it does', 'Estimates what a real estate virtual assistant costs each month, the hours it frees for you and whether the extra closings from that time pay for the assistant.'],
            ['Inputs', 'Assistant hours per week and hourly rate, hours of your time freed, share of that time reinvested in prospecting, average commission per closing, and your hours per closing.'],
            ['Results', 'Assistant cost per month, your hours freed per month, break-even closings per year, extra closings per year and estimated net return per year.'],
            ['Pricing benchmarks', 'For typical hourly and monthly rates, see the <a href="' . route('blog.re_va_cost') . '">real estate virtual assistant cost guide</a>.'],
            ['Cost', 'Free, no sign-up.'],
        ],
    ],
    'answering' => [
        'title' => 'Real estate answering service at a glance',
        'rows' => [
            ['What it is', 'A dedicated virtual receptionist who answers your business line in your name, logs every caller in your CRM and books showings and consultations.'],
            ['Best for', 'Agents and teams who miss calls during showings and appointments, and property managers with busy tenant and owner lines.'],
            ['Typical tasks', 'Answering sign and listing calls, capturing buyer and seller details, booking showings, forwarding hot leads, logging maintenance requests, daily call summaries.'],
            ['Billing', 'By the hour on a part-time or full-time plan, not per minute.'],
            ['Typical cost', $cost],
            ['Tools', 'Follow Up Boss, kvCORE / BoldTrail, Lofty, RingCentral, Google Voice, ShowingTime, Calendly.'],
            ['Licensing', 'Questions about value, negotiation or contract terms go to the licensed agent. See <a href="' . route('rules.hub') . '">assistant rules by state</a>.'],
            ['Coverage', $coverage],
            ['Trial', $trial],
        ],
    ],
];
