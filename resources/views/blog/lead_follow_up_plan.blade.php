@php
    $faqs = [
        ['How long should you follow up with a real estate lead?', 'Keep following up until the lead buys, sells, tells you to stop or opts out. Many online leads are months away from moving, so plan for at least 90 days of active follow-up, then move them to monthly nurture instead of deleting them.'],
        ['How many times should you contact a new real estate lead?', 'Front-load it: several calls and texts in the first week, two or three touches a week in weeks two to four, then weekly and finally monthly touches. Spread calls across different times of day and stop immediately when someone opts out.'],
        ['What should you say in a real estate follow-up text?', 'Keep it short, personal and useful: their name, the home or area they asked about, one helpful item such as new listings or a market snapshot, and a simple question they can answer in a word. Only text people who have given consent.'],
        ['Can a virtual assistant follow up with real estate leads?', 'Yes. An ISA or virtual assistant can call and text leads, log every touch in your CRM, send market updates and book appointments for your agents. In some states, such as Texas, calls that ask whether someone wants to buy or sell must be made by a license holder, so check your state rules.'],
        ['What should a lead follow-up checklist include?', 'Who owns each new lead, how fast the first call happens, which action plan the lead goes on, what gets logged after every touch, when a stale lead is reassigned, and which numbers you review each week. Property managers also need written screening criteria applied the same way to every prospect, plus a step for showing confirmations and application follow-up.'],
        ['Which CRM is best for real estate lead follow-up?', 'The best CRM is the one your team actually uses every day. Follow Up Boss, kvCORE / BoldTrail and Lofty all support automated action plans, task reminders and lead stages. The plan matters more than the software.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('og_image', asset('assets/images/blog/Managing Customer Relations.jpg'))
@section('title', 'Real Estate Lead Follow-Up Plan and Checklist: Day 1 to 90')
@section('meta_description', 'Real estate lead follow-up from day 1 to day 90: call and text cadence, follow-up checklists for teams and property managers, CRM setup and KPIs.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => 'Real Estate Lead Follow-Up Plan and Checklists: Day 1 to Day 90',
        'description' => 'A day 1 to day 90 follow-up plan for real estate leads: call and text cadence, follow-up checklists for real estate teams and property management companies, CRM setup, compliance and KPIs.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2026-12-07',
        'dateModified' => '2026-12-25',
        'image' => asset('assets/images/blog/Managing Customer Relations.jpg'),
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
                                        <li class="breadcrumb-item active" aria-current="page">Lead Follow-Up Plan</li>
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
                            <img width="2240" height="1260" src="{{ asset('assets/images/blog/Managing Customer Relations.jpg') }}" alt="Real estate team following up leads in a CRM" fetchpriority="high" decoding="async">
                        </div>
                        <div class="blog-content">
                            <div class="blog-post-meta">
                                <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                <span class="category two">December 7, 2026</span>
                            </div>
                            <h1 class="title">Real Estate Lead Follow-Up Plan and Checklists: Day 1 to Day 90</h1>

                            <div class="guide-summary">
                                <h2>Quick answer</h2>
                                <p>A good <strong>real estate lead follow-up plan</strong> front-loads contact and then tapers: <strong>call within five minutes and touch the lead daily in week one</strong>, two or three times a week in weeks two to four, weekly in months two and three, then <strong>monthly nurture until they buy, sell or opt out</strong>. Every touch should be useful (homes, prices, next steps), logged in your CRM and spread across calls, texts and email.</p>
                            </div>

                            <p>Most leads are not ready to talk the day they register. Some are browsing, some are months from moving, and some already talked to another agent. The agent who still follows up in month three, with something useful each time, is often the one who gets the appointment. This plan gives you a cadence you, your team or an <a href="{{ route('service.real_estate_isa') }}">inside sales agent</a> can run for every new lead.</p>

                            <h2>What is real estate lead follow-up?</h2>
                            <p>Real estate lead follow-up is every contact you make with a buyer or seller lead after their first inquiry, until they book an appointment, buy or sell, or ask you to stop. It covers calls, texts, emails and useful updates such as matching homes or a home value review, all logged in your CRM so nothing slips.</p>

                            <h2>The 90-day follow-up plan at a glance</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Stage</th><th>Cadence</th><th>Channels</th><th>Goal</th></tr></thead>
                                    <tbody>
                                        <tr><td>Day 1</td><td>Call within 5 minutes, text, second call later</td><td>Call, text</td><td>Make contact and qualify</td></tr>
                                        <tr><td>Days 2 to 7</td><td>One touch a day, at different times</td><td>Call, text, email</td><td>Reach the lead who did not answer</td></tr>
                                        <tr><td>Weeks 2 to 4</td><td>Two or three touches a week</td><td>Call, email, text</td><td>Stay useful while they look</td></tr>
                                        <tr><td>Months 2 to 3</td><td>One touch a week</td><td>Email, call</td><td>Keep the conversation going</td></tr>
                                        <tr><td>After day 90</td><td>One or two touches a month</td><td>Email, occasional call</td><td>Be first in mind when they are ready</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <h2>What should you do on day 1?</h2>
                            <p>Call within five minutes. If they answer, find out their timeline, area, price range, financing and whether they are working with an agent, then book an appointment or the next call. If they do not answer, text right away with their name and the home they asked about, and call again later the same day. Our <a href="{{ route('blog.speed_to_lead') }}">speed to lead guide</a> covers the first call and first-week attempts in detail.</p>

                            <h2>What should you send in weeks 2 to 4?</h2>
                            <ul class="guide-list">
                                <li><strong>New listings</strong> that match what they asked about, with one line on why each might fit.</li>
                                <li><strong>A short market snapshot</strong> for their area: recent sales and how long homes are taking to sell.</li>
                                <li><strong>A check-in call</strong> each week, at a different time of day than the last one.</li>
                                <li><strong>A useful next step:</strong> a lender introduction, a home value review for sellers, or a showing tour.</li>
                            </ul>

                            <h2>How do you nurture leads in months 2 and 3?</h2>
                            <p>Move to one touch a week. Alternate an email with something useful (a buyer guide, a neighborhood update, an open house list) and a short personal call or text. Ask one simple question each time, such as "Is your timeline still spring?", so replies are easy. Update the lead's stage in your CRM after every reply.</p>

                            <h2>How should follow-up differ by lead type?</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Lead type</th><th>What they need</th><th>Best follow-up</th></tr></thead>
                                    <tbody>
                                        <tr><td>Online buyer lead</td><td>Homes that match and a reason to talk</td><td>Fast call, matching listings, showing offer</td></tr>
                                        <tr><td>Seller lead</td><td>An idea of value and a plan</td><td>Home value review and a listing consultation</td></tr>
                                        <tr><td>Open house visitor</td><td>Answers about that home and similar ones</td><td>Same-day thank-you, similar homes, next showing</td></tr>
                                        <tr><td>Past client or sphere</td><td>A trusted contact, not a sales pitch</td><td>Personal check-ins, market updates, referral ask</td></tr>
                                        <tr><td>Expired or FSBO seller</td><td>A reason to try again with an agent</td><td>Call scripts, a short plan, a listing appointment</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <h2>How should follow-up differ by lead source?</h2>
                            <div class="guide-table-wrap">
                                <table class="guide-table">
                                    <thead><tr><th>Lead source</th><th>What the lead expects</th><th>First follow-up</th></tr></thead>
                                    <tbody>
                                        <tr><td>Zillow, Realtor.com and other portals</td><td>Information on the home they clicked, often from several agents at once</td><td>Call within minutes about that home, then text; offer a showing</td></tr>
                                        <tr><td>Your website or IDX search</td><td>Listings that match their saved search</td><td>Call and confirm their search; set up listing alerts</td></tr>
                                        <tr><td>Facebook, Instagram or Google ads</td><td>The offer in the ad (home value, guide, list of homes)</td><td>Deliver what the ad promised first, then ask one question</td></tr>
                                        <tr><td>Sign call or text</td><td>Price and details of the home they drove by</td><td>Answer about the home, then ask what they are looking for</td></tr>
                                        <tr><td>Open house sign-in</td><td>Answers about the home they visited</td><td>Same-day thank-you, next-day call</td></tr>
                                        <tr><td>Referral</td><td>A trusted, personal contact</td><td>Personal call the same day; thank the referrer</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <p>For expired and FSBO scripts, see our <a href="{{ route('blog.isa_scripts_expired_fsbo') }}">ISA scripts for expired and FSBO leads</a>. For portal leads, see <a href="{{ route('blog.zillow_follow_up') }}">Zillow lead follow-up scripts and timing</a>, and for sign-ins see <a href="{{ route('blog.open_house_follow_up') }}">open house follow-up scripts</a>.</p>

                            <h2>Lead follow-up checklists</h2>
                            <p>The 90-day plan says when to reach out. A checklist makes sure it happens for every lead, whoever is on shift. Copy the one that fits your business into your CRM as a recurring task list or an action plan.</p>

                            <h3>Checklist for following up with leads at a real estate team</h3>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Routing rule:</strong> every new lead has an owner within minutes (by area, price band or round robin), and a backup agent or ISA takes it if nobody claims it within five minutes.</li>
                                <li style="list-style:decimal;"><strong>First call:</strong> made within five minutes, followed by a text if there is no answer and a second call later the same day.</li>
                                <li style="list-style:decimal;"><strong>Action plan:</strong> the lead is put on the right plan (buyer, seller, portal, open house or past client) the same day.</li>
                                <li style="list-style:decimal;"><strong>Notes after every touch:</strong> timeline, area, price range, financing, motivation and the agreed next step.</li>
                                <li style="list-style:decimal;"><strong>Daily list:</strong> each agent works a smart list of leads due today, top to bottom, before prospecting.</li>
                                <li style="list-style:decimal;"><strong>Stale lead sweep:</strong> once a week, any lead with no touch in seven days is reassigned or moved to nurture.</li>
                                <li style="list-style:decimal;"><strong>Clean hand-off:</strong> when an ISA books an appointment, the agent gets the notes and the lead&#39;s own words before the meeting.</li>
                                <li style="list-style:decimal;"><strong>Opt-outs and consent:</strong> numbers are checked against your do-not-call list and opt-outs are logged the moment someone asks.</li>
                                <li style="list-style:decimal;"><strong>Weekly review:</strong> response time, contact rate and appointments set, by agent and by lead source.</li>
                            </ol>

                            <h3>Checklist for following up with leads at a property management company</h3>
                            <p>A property manager has two kinds of leads: <strong>rental prospects</strong> who want a unit, and <strong>property owners</strong> who want a manager. Each needs its own list.</p>
                            <p><strong>Rental prospects</strong></p>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Same-day reply</strong> to every inquiry from listing sites, your website and calls: answer the listing questions (rent, deposit, available date, pet policy, application fee) and offer a showing time.</li>
                                <li style="list-style:decimal;"><strong>Pre-screen with written criteria</strong> (income, move-in date, occupants, pets) and ask every prospect the same questions, so you stay consistent with Fair Housing rules. Assistance animals are not pets under those rules, so pet fees and limits do not apply to them.</li>
                                <li style="list-style:decimal;"><strong>Confirm showings</strong> by text the day before and again an hour before, and log no-shows.</li>
                                <li style="list-style:decimal;"><strong>Follow up within 24 hours of the showing</strong> with the application link and the next step.</li>
                                <li style="list-style:decimal;"><strong>One more touch</strong> if no application arrives within two days, then close the lead with a reason (rented elsewhere, price, timing).</li>
                                <li style="list-style:decimal;"><strong>Log everything</strong> in your property management software or CRM so anyone on the team can answer the next call.</li>
                            </ol>
                            <p><strong>Owner leads (landlords looking for a manager)</strong></p>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Call the same day</strong> and learn the property, the current situation (vacant, tenant in place, self-managing) and what made them reach out.</li>
                                <li style="list-style:decimal;"><strong>Send what you promised</strong> within one business day: your management agreement summary, fee schedule and a rental price opinion if they asked for one.</li>
                                <li style="list-style:decimal;"><strong>Book a walkthrough or call</strong> to answer questions about the agreement.</li>
                                <li style="list-style:decimal;"><strong>Follow up weekly for a month</strong>, then monthly with something useful, such as a local rent update.</li>
                            </ol>
                            <p>Track lead-to-showing and showing-to-application rates for rentals, and inquiry-to-signed-agreement for owners. A <a href="{{ route('service.virtual_property_management') }}">property management virtual assistant</a> can answer inquiries, book and confirm showings and send application follow-ups, while showings and licensed leasing work stay with your licensed staff. See also <a href="{{ route('blog.leasing_va') }}">what a virtual leasing assistant does</a>.</p>

                            <h2>How do you set this up in your CRM?</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Lead stages:</strong> new, attempted, contacted, nurture, appointment set, active client, closed.</li>
                                <li style="list-style:decimal;"><strong>Action plans:</strong> build the cadence above as an automated plan of tasks and emails in Follow Up Boss, kvCORE / BoldTrail or Lofty.</li>
                                <li style="list-style:decimal;"><strong>Daily call list:</strong> one smart list of leads due today, worked top to bottom.</li>
                                <li style="list-style:decimal;"><strong>Notes on every touch:</strong> what was said and the next step, so anyone on the team can pick up the conversation.</li>
                            </ol>
                            <p>See how teams run this with an assistant in <a href="{{ route('blog.follow_up_boss_va') }}">how top teams use a virtual assistant in Follow Up Boss</a>.</p>

                            <h2>Which compliance rules apply to follow-up?</h2>
                            <p>Text only people who have given consent, include a way to opt out and honor opt-outs right away. Respect the National Do Not Call Registry and calling-hour limits, which some states tighten; Florida, for example, allows calls only from 8 a.m. to 8 p.m. If an unlicensed assistant makes the calls, check what your state allows: in <a href="{{ route('rules.state', 'texas') }}">Texas</a>, calls that ask whether someone wants to buy, sell or lease must be made by a license holder. Compare states on our <a href="{{ route('rules.hub') }}">assistant rules by state</a> page.</p>

                            <h2>Which numbers should you track?</h2>
                            <ul class="guide-list">
                                <li><strong>Response time:</strong> minutes from lead registration to the first call.</li>
                                <li><strong>Contact rate:</strong> share of new leads you actually speak with.</li>
                                <li><strong>Appointments set:</strong> per week, by lead source.</li>
                                <li><strong>Follow-up completion:</strong> share of due tasks done on time.</li>
                                <li><strong>Pipeline by stage:</strong> how many leads sit in nurture versus active.</li>
                            </ul>

                            <div class="guide-cta">
                                <p><strong>No time to run 90 days of follow-up?</strong> A Zingo Assist ISA calls new leads fast, works your nurture plan inside your CRM and books appointments for your agents. Try one free for two days.</p>
                                <a class="btn-guide" href="{{ route('service.real_estate_isa') }}">See real estate ISA services</a>
                            </div>

                            <p>Budgeting for help? See <a href="{{ route('blog.isa_cost') }}">how much a real estate ISA costs</a>. Need every call answered too? See our <a href="{{ route('service.answering_service') }}">real estate answering service</a>.</p>

                            <h2>Frequently asked questions</h2>
                            @foreach ($faqs as $f)
                                <h3>{{ $f[0] }}</h3>
                                <p>{{ $f[1] }}</p>
                            @endforeach

                            <h2>Sources</h2>
                            <ul class="guide-list">
                                <li><a href="https://hbr.org/2011/03/the-short-life-of-online-sales-leads" target="_blank" rel="noopener">Harvard Business Review: The Short Life of Online Sales Leads</a></li>
                                <li><a href="https://www.fcc.gov/consumers/guides/stop-unwanted-robocalls-and-texts" target="_blank" rel="noopener">FCC: Stop unwanted robocalls and texts (TCPA)</a></li>
                                <li><a href="https://www.donotcall.gov/" target="_blank" rel="noopener">National Do Not Call Registry</a></li>
                                <li><a href="https://www.hud.gov/program_offices/fair_housing_equal_opp" target="_blank" rel="noopener">HUD: Fair Housing and Equal Opportunity</a></li>
                            </ul>

                            <p class="guide-note">General guidance for real estate teams, not legal advice. Confirm consent and calling rules with your broker or attorney. Last reviewed December 25, 2026.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('partials.blog-footer')
@endsection
