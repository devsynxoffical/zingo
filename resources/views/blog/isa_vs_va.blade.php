@extends('layout.main')

@section('title', 'Real Estate Virtual ISA vs Virtual Assistant: Which to Hire')
@section('meta_description', 'Virtual ISA vs virtual assistant for real estate: duties, cost, Zillow and PPC lead workflows, live transfers and when to hire each role.')

@push('schema')
    @include('partials.schema-page', [
        'type'          => 'article',
        'name'          => 'Real Estate ISA vs Virtual Assistant: Which Do You Need?',
        'description'   => 'ISA vs virtual assistant for real estate: compare duties, cost, speed-to-lead impact and when to hire each so you stop losing leads to slow follow-up.',
        'breadcrumbs'   => [['Blog', route('blog')]],
        'datePublished' => '2026-11-30',
        'dateModified'  => '2026-12-24',
        'image'         => asset('assets/images/blog/Organizing Meetings and Appointments.jpg'),
        'faqs'          => [
            ['What is the difference between a real estate ISA and a virtual assistant?', 'An ISA (inside sales agent) focuses exclusively on calling leads, qualifying buyers and sellers, and booking appointments. A real estate virtual assistant covers broader admin, CRM, listing and marketing work and may make some calls but is not phone-first.'],
            ['Can a virtual assistant do ISA work?', 'A real estate VA can handle light follow-up calls, database nurture and CRM updates. Teams with high lead volume typically add a dedicated ISA for speed-to-lead calls and consistent appointment setting, while the VA handles admin.'],
            ['Which should I hire first, an ISA or a VA?', 'Hire a virtual assistant first if your bottleneck is admin: paperwork, CRM cleanup, listing prep, inbox management. Hire an ISA first if you are buying online leads but agents cannot respond fast enough or consistently enough to convert them.'],
            ['How much does a real estate ISA cost compared to a VA?', 'Both outsourced ISAs and real estate VAs are typically billed at $8 to $15 per hour through a managed offshore agency (about $1,300 to $2,400 per month full-time) or $25 to $45 per hour for a US-based hire. ISA roles that require strong spoken English and objection handling often sit at the top of the hourly range.'],
            ['Can one person do both ISA and VA work?', 'Yes, but with trade-offs. Many teams use a general real estate VA who also does moderate calling. As lead volume grows, the calling load competes with admin tasks, and a split role becomes less effective than two dedicated people.'],
            ['What is a virtual ISA in real estate?', 'A virtual ISA is an inside sales agent who works remotely instead of in your office. They call and text your leads from your dialer and CRM, qualify buyers and sellers, and book appointments or live-transfer hot leads to your agents. Most virtual ISAs are hired through an agency and billed hourly or monthly.'],
            ['How does a virtual ISA handle Zillow, PPC and Facebook leads?', 'The lead is routed from your CRM to the ISA, who calls within minutes, sends a text if there is no answer, and keeps a follow-up schedule. Zillow and portal leads usually ask about a specific home, so the ISA starts there; PPC and Facebook leads often filled in a form with less intent, so the ISA confirms interest and timeline first.'],
            ['Should a virtual ISA live-transfer leads or book appointments?', 'Both work. A live transfer passes a ready lead straight to the agent on duty while they are on the phone, which needs an agent available to answer. Booking an appointment into the agent\'s calendar works when no one is free. Many teams live-transfer hot leads and book the rest.'],
        ],
    ])
@endpush

@push('css')
<link rel="stylesheet" href="{{ asset('assets/css/blog-page.css') }}">
@endpush

@section('content')
<article class="blog-section ptb-120">
    <div class="container">
        <div class="row justify-content-center mb-60-none">
            <div class="col-xl-8 col-lg-10 mb-60">

                <div class="blog-item details">
                    <div class="blog-thumb mb-4">
                        <img width="2240" height="1260" src="{{ asset('assets/images/blog/Organizing Meetings and Appointments.jpg') }}"
                             alt="Real estate ISA on a call setting an appointment while a virtual assistant manages CRM tasks"
                             loading="eager" decoding="async" class="w-100 rounded-3">
                    </div>

                    <div class="blog-content">
                        <div class="blog-post-meta mb-3">
                            <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                            <span class="category two">Last reviewed: December 24, 2026</span>
                        </div>

                        <h1 class="title">Real Estate ISA vs Virtual Assistant: Which Do You Need?</h1>

                        <div class="sp-answer my-4">
                            <span class="sp-answer-label">Quick answer</span>
                            <p>A <strong>real estate ISA (inside sales agent)</strong> calls and texts leads, qualifies buyers and sellers, and books appointments. A <strong>real estate virtual assistant</strong> handles the broader admin, CRM, listing and marketing work behind a real estate business. Most teams hire a VA first to clear the admin backlog, then add an ISA when lead volume makes consistent phone follow-up the main bottleneck.</p>
                        </div>

                        <h2>What Does a Real Estate ISA Do?</h2>
                        <p>An ISA is a phone-first role. The inside sales agent&rsquo;s single job is to convert leads into booked appointments for agents. Every hour of an ISA&rsquo;s day is built around dials, conversations and calendar bookings.</p>

                        <p>Typical ISA tasks:</p>
                        <ul>
                            <li><strong>Speed-to-lead calls:</strong> respond to new Zillow, Realtor.com, website and social leads within minutes while interest is highest.</li>
                            <li><strong>Buyer and seller qualification:</strong> ask about timeline, motivation, price range and financing using your approved script.</li>
                            <li><strong>Appointment setting:</strong> book buyer consultations and listing appointments directly into the right agent&rsquo;s calendar.</li>
                            <li><strong>Database nurture:</strong> call 30, 60 and 90-day leads on a schedule so long-term prospects come back to you.</li>
                            <li><strong>CRM call logging:</strong> record every outcome, note and next contact date in your CRM after each call.</li>
                        </ul>

                        <p>An ISA is <em>not</em> expected to write listing descriptions, manage your inbox, build social media graphics, or prepare transaction paperwork. That is a virtual assistant&rsquo;s work.</p>

                        <h2 id="virtual-isa">What Is a Virtual ISA in Real Estate?</h2>
                        <p>A <strong>virtual ISA</strong> does the same job as an in-house inside sales agent, but remotely. They log in to your dialer, CRM and calendars, work your leads during the hours you set, and hand qualified buyers and sellers to your agents. Most teams hire a virtual ISA through an agency, which handles recruiting, training and cover, and pay by the hour or month instead of salary plus commission.</p>

                        <h3>How a virtual ISA works leads by source</h3>
                        <ul>
                            <li><strong>Zillow and portal leads:</strong> the lead usually asked about a specific home, so the ISA calls within minutes, starts with that property and qualifies timeline and financing. See our <a href="{{ route('blog.zillow_follow_up') }}">Zillow lead follow-up scripts</a>.</li>
                            <li><strong>PPC and Facebook leads:</strong> these often came from a form with less intent, so the ISA confirms interest first, then timeline, and moves cold leads into a nurture plan instead of pushing for an appointment.</li>
                            <li><strong>Website and IDX leads:</strong> the ISA checks which homes they viewed in the CRM before calling.</li>
                            <li><strong>Aged database leads:</strong> scheduled call blocks with a reason to call, such as a market update or new listings.</li>
                        </ul>

                        <h3>Live transfer or booked appointment?</h3>
                        <p>A <strong>live transfer</strong> passes a ready lead to the agent on duty while they are still on the phone; it converts well but needs an agent who answers. A <strong>booked appointment</strong> goes into the agent&rsquo;s calendar with notes and a confirmation. Most teams live-transfer hot leads during business hours and book everything else.</p>

                        <h3>Calls, texts and email follow-up</h3>
                        <p>A virtual ISA does more than dial. When a lead does not answer, the ISA sends a short text and, where the lead gave consent, an email, then follows the cadence in your <a href="{{ route('blog.lead_follow_up_plan') }}">lead follow-up plan</a>. Every attempt is logged in the CRM so the agent sees the full history before the appointment.</p>

                        <h3>How to set up a virtual ISA</h3>
                        <ol>
                            <li>Route every new lead source into one CRM and give the ISA their own user and phone number.</li>
                            <li>Write the qualification script: timeline, motivation, price range, financing and whether they already have an agent.</li>
                            <li>Agree the hand-off: which leads are live-transferred, which are booked, and to which agent.</li>
                            <li>Set calling hours in the lead&rsquo;s time zone and scrub outbound lists against Do Not Call rules (see <a href="{{ route('blog.dnc_rules') }}">Do Not Call rules for real estate</a>).</li>
                            <li>Review recorded calls and the weekly scorecard: speed to lead, contacts, appointments set and kept.</li>
                        </ol>

                        <h2>What Does a Real Estate Virtual Assistant Do?</h2>
                        <p>A real estate virtual assistant covers the administrative, marketing and transaction support work that does not require a license and does not need to happen in person. The role is wider than an ISA&rsquo;s but less specialized.</p>

                        <p>Typical real estate VA tasks:</p>
                        <ul>
                            <li>CRM data entry, cleanup, tagging and pipeline updates</li>
                            <li>Listing coordination: MLS input, photo ordering, signage, seller updates</li>
                            <li>Transaction support: document collection, deadline tracking, lender and title follow-up</li>
                            <li>Inbox and calendar management, meeting scheduling and confirmations</li>
                            <li>Social media content, just-listed and just-sold graphics, email newsletters</li>
                            <li>Market research, CMA prep and comparable sales reports</li>
                            <li>Light follow-up calls and database nurture (not speed-to-lead)</li>
                        </ul>

                        <p>A VA can make calls, but calling is one of many responsibilities, not the entire job. See our full guide on <a href="{{ route('blog.re_va_tasks_checklist') }}">real estate virtual assistant tasks</a> for a complete checklist.</p>

                        <h2>ISA vs Virtual Assistant: Side-by-Side Comparison</h2>

                        <div class="table-responsive my-4">
                            <table class="table table-bordered sp-glance-table">
                                <thead class="table-light">
                                    <tr>
                                        <th></th>
                                        <th>Real Estate ISA</th>
                                        <th>Real Estate Virtual Assistant</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th scope="row">Primary job</th>
                                        <td>Calling, qualifying and booking appointments</td>
                                        <td>Admin, CRM, listings, marketing, some calling</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Best metric</th>
                                        <td>Appointments booked per week</td>
                                        <td>Hours saved per week</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Lead follow-up speed</th>
                                        <td>Calls new leads in minutes (speed-to-lead)</td>
                                        <td>Handles follow-up tasks; not built for instant response</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Admin tasks</th>
                                        <td>CRM call notes only</td>
                                        <td>CRM, listings, inbox, transactions, social media</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Needs a license?</th>
                                        <td>Usually no, if limited to setting appointments and sharing approved info</td>
                                        <td>Usually no, for admin and marketing tasks</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Typical offshore cost (2026)</th>
                                        <td>$8&ndash;$15 / hr (top of range for strong spoken English)</td>
                                        <td>$8&ndash;$15 / hr</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">Hire first if&hellip;</th>
                                        <td>Lead response speed is the bottleneck</td>
                                        <td>Admin overload is the bottleneck</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h2>When Do You Need an ISA?</h2>
                        <p>An ISA solves one problem: leads are not being contacted fast enough or consistently enough to convert into appointments. The clearest signs you need an ISA:</p>
                        <ul>
                            <li>You buy online leads from Zillow, Realtor.com or Google ads but agents respond hours later instead of minutes.</li>
                            <li>Your CRM has hundreds of leads that nobody has called in 60 or more days.</li>
                            <li>Agents spend their mornings on prospecting calls instead of on appointments and showings.</li>
                            <li>Your appointment-set rate from new leads is below 10 to 15 percent.</li>
                        </ul>

                        <p>Research on <a href="{{ route('blog.speed_to_lead') }}">speed to lead in real estate</a> consistently shows that calling within 5 minutes of a lead arriving increases contact rates by 100 times compared to calling an hour later. An ISA makes that speed-to-lead response possible at scale.</p>

                        <h2>When Do You Need a Virtual Assistant?</h2>
                        <p>A VA solves a different problem: agents and coordinators are spending hours on tasks that do not require a license or their personal involvement. Clear signs you need a VA first:</p>
                        <ul>
                            <li>Listing paperwork, MLS input and photo ordering take agents two or more hours per listing.</li>
                            <li>Your inbox has hundreds of unread emails and nobody is managing follow-ups.</li>
                            <li>CRM is out of date and nobody owns database hygiene.</li>
                            <li>Social media posts are inconsistent because nobody has time to prepare them.</li>
                            <li>Transaction files are disorganized and deadlines are tracked in spreadsheets or email threads.</li>
                        </ul>

                        <p>If you are unsure where your time goes, download our free <a href="{{ route('blog.re_va_tasks_checklist') }}">real estate virtual assistant tasks checklist</a> and mark every item that is not currently being handled consistently.</p>

                        <h2>Can One Person Do Both Roles?</h2>
                        <p>Yes, with trade-offs. Many teams start with a general real estate VA who handles admin, CRM and moderate calling. This works well until lead volume grows to the point where the calling load competes with admin tasks.</p>

                        <p>When a VA is on a CRM data-entry task and a hot lead comes in, one job suffers. Teams that have reached 20 or more new online leads per month usually benefit from separating the calling role from the admin role.</p>

                        <p>A common growth path:</p>
                        <ol>
                            <li>Start with a part-time real estate VA to clear the admin backlog (20&ndash;40 hours / month).</li>
                            <li>Move to a full-time VA as transaction and listing volume grows.</li>
                            <li>Add a dedicated ISA when online lead spend reaches $1,000 or more per month and response speed becomes the main conversion lever.</li>
                        </ol>

                        <h2>ISA vs VA vs Transaction Coordinator</h2>
                        <p>Some agents confuse all three roles. The simplest way to separate them:</p>
                        <ul>
                            <li><strong>ISA:</strong> converts leads into appointments (pre-contract).</li>
                            <li><strong>Transaction coordinator:</strong> manages the contract to close (post-contract). See our guide on <a href="{{ route('blog.tc_vs_va') }}">transaction coordinator vs virtual assistant</a>.</li>
                            <li><strong>VA:</strong> handles everything else: admin, CRM, listings, marketing.</li>
                        </ul>

                        <p>A team doing 50+ transactions a year often needs all three: a VA or listing coordinator managing the front end, a TC managing the back end, and an ISA keeping new leads moving in.</p>

                        <h2>Compliance: What Can an ISA or VA Do Without a License?</h2>
                        <p>Both ISAs and VAs are typically unlicensed. What they may do depends on the state:</p>
                        <ul>
                            <li>Setting appointments and sharing pre-approved information usually does not require a license in most states.</li>
                            <li>Discussing price, terms or value, showing property, or negotiating always requires a license.</li>
                            <li>Cold calling must follow the federal TCPA, the National Do Not Call Registry and state rules (Florida and Texas have additional requirements).</li>
                        </ul>
                        <p>Read the full state-by-state breakdown on our <a href="{{ route('rules.hub') }}">real estate assistant rules hub</a>, or see the pages for <a href="{{ route('rules.state', 'florida') }}">Florida</a> and <a href="{{ route('rules.state', 'texas') }}">Texas</a> specifically.</p>

                        <h2>How Much Does Each Role Cost?</h2>
                        <p>Both roles draw from similar labor pools and use similar pricing structures. The cost difference between an ISA and a general VA is usually driven by spoken-English quality rather than the role label itself.</p>

                        <div class="table-responsive my-4">
                            <table class="table table-bordered sp-glance-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>Hire type</th>
                                        <th>Hourly range (2026)</th>
                                        <th>Full-time monthly estimate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Offshore ISA or VA (managed agency)</td>
                                        <td>$8&ndash;$15 / hr</td>
                                        <td>$1,300&ndash;$2,400 / month</td>
                                    </tr>
                                    <tr>
                                        <td>US-based ISA or VA</td>
                                        <td>$25&ndash;$45 / hr</td>
                                        <td>$4,000&ndash;$7,200 / month</td>
                                    </tr>
                                    <tr>
                                        <td>In-house ISA (salary + commission)</td>
                                        <td>Varies widely</td>
                                        <td>$3,000&ndash;$6,000+ / month plus payroll costs</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p>These are typical US market ranges in 2026, not a Zingo Assist price list. For detailed benchmarks including role-by-role breakdowns, read our <a href="{{ route('blog.re_va_cost') }}">real estate virtual assistant cost guide</a>.</p>

                        <h2>Frequently Asked Questions</h2>
                        <div class="sp-faq-list mt-4">

                            <div class="sp-faq-item">
                                <h3>What is the difference between a real estate ISA and a virtual assistant?</h3>
                                <p>An ISA (inside sales agent) focuses exclusively on calling leads, qualifying buyers and sellers, and booking appointments. A real estate virtual assistant covers broader admin, CRM, listing and marketing work and may make some calls but is not phone-first.</p>
                            </div>

                            <div class="sp-faq-item">
                                <h3>Can a virtual assistant do ISA work?</h3>
                                <p>A real estate VA can handle light follow-up calls, database nurture and CRM updates. Teams with high lead volume typically add a dedicated ISA for speed-to-lead calls and consistent appointment setting, while the VA handles admin.</p>
                            </div>

                            <div class="sp-faq-item">
                                <h3>Which should I hire first, an ISA or a VA?</h3>
                                <p>Hire a virtual assistant first if your bottleneck is admin: paperwork, CRM cleanup, listing prep, inbox management. Hire an ISA first if you are buying online leads but agents cannot respond fast enough or consistently enough to convert them.</p>
                            </div>

                            <div class="sp-faq-item">
                                <h3>How much does a real estate ISA cost compared to a VA?</h3>
                                <p>Both outsourced ISAs and real estate VAs are typically billed at $8 to $15 per hour through a managed offshore agency (about $1,300 to $2,400 per month full-time) or $25 to $45 per hour for a US-based hire. ISA roles that require strong spoken English and objection handling often sit at the top of the hourly range.</p>
                            </div>

                            <div class="sp-faq-item">
                                <h3>Can one person do both ISA and VA work?</h3>
                                <p>Yes, but with trade-offs. Many teams use a general real estate VA who also does moderate calling. As lead volume grows, the calling load competes with admin tasks, and a split role becomes less effective than two dedicated people.</p>
                            </div>

                            <div class="sp-faq-item">
                                <h3>What is a virtual ISA in real estate?</h3>
                                <p>A virtual ISA is an inside sales agent who works remotely instead of in your office. They call and text your leads from your dialer and CRM, qualify buyers and sellers, and book appointments or live-transfer hot leads to your agents. Most virtual ISAs are hired through an agency and billed hourly or monthly.</p>
                            </div>

                            <div class="sp-faq-item">
                                <h3>How does a virtual ISA handle Zillow, PPC and Facebook leads?</h3>
                                <p>The lead is routed from your CRM to the ISA, who calls within minutes, sends a text if there is no answer, and keeps a follow-up schedule. Zillow and portal leads usually ask about a specific home, so the ISA starts there; PPC and Facebook leads often filled in a form with less intent, so the ISA confirms interest and timeline first.</p>
                            </div>

                            <div class="sp-faq-item">
                                <h3>Should a virtual ISA live-transfer leads or book appointments?</h3>
                                <p>Both work. A live transfer passes a ready lead straight to the agent on duty while they are on the phone, which needs an agent available to answer. Booking an appointment into the agent&rsquo;s calendar works when no one is free. Many teams live-transfer hot leads and book the rest.</p>
                            </div>

                        </div>

                        <div class="blog-sources mt-5">
                            <h2>Sources</h2>
                            <ul>
                                <li>Zingo Assist editorial research, November 2026.</li>
                                <li>Speed-to-lead data: <a href="{{ route('blog.speed_to_lead') }}">Speed to Lead in Real Estate</a> (Zingo Assist, 2026).</li>
                                <li>Cost ranges: <a href="{{ route('blog.re_va_cost') }}">Real Estate Virtual Assistant Cost Guide</a> (Zingo Assist, 2026).</li>
                                <li>State licensing rules: <a href="{{ route('rules.hub') }}">Real Estate Assistant Rules by State</a> (Zingo Assist, reviewed November 2026).</li>
                            </ul>
                            <p><em>This guide is for informational purposes only and is not legal advice. Licensing rules differ by state. Consult your brokerage or a licensed attorney for guidance specific to your situation.</em></p>
                        </div>

                    </div>{{-- /.blog-content --}}
                </div>{{-- /.blog-item --}}

                @include('partials.blog-footer')

            </div>
        </div>
    </div>
</article>
@endsection
