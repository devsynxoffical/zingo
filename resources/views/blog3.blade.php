@php
    $faqs = [
        ['What should I outsource to a virtual assistant first?', 'Start with repetitive tasks that follow a clear process and eat your week: inbox triage, calendar and meeting scheduling, data entry and CRM updates. They are easy to document, easy to check, and free up hours right away. Add research, reports, social media and customer support once the assistant knows your business.'],
        ['What tasks should you not outsource to a virtual assistant?', 'Keep strategy, hiring and firing, final pricing and negotiation decisions, and anything that needs your professional license with you. In real estate, an unlicensed assistant cannot show property or negotiate; the rules differ by state, so check the <a href="' . route('rules.hub') . '">assistant rules by state</a>.'],
        ['How do I outsource marketing tasks to a virtual assistant?', 'Give the assistant a monthly content plan, your brand guidelines and access to your scheduling tool. A virtual assistant can draft and schedule social posts, design simple graphics in Canva, build email campaigns, repurpose blog content and report on results, while you approve anything that goes out under your name.'],
        ['How do I outsource lead qualification to a virtual assistant?', 'Write down your qualifying questions (budget, timeline, decision maker, need), give the assistant a call or email script and a CRM with clear lead stages, and agree on what counts as a qualified lead. The assistant follows up with every new lead, records the answers and books qualified prospects into your calendar. For real estate leads, see our <a href="' . route('service.real_estate_isa') . '">ISA services</a>.'],
        ['What types of businesses benefit most from a virtual assistant?', 'Almost any business with recurring admin work. Startups, small business owners, solo professionals and real estate agents and teams usually see the biggest gain, because their own time is the most expensive resource in the business.'],
        ['How can I keep my data private when working with a virtual assistant?', 'Work with a company that uses confidentiality agreements, give the assistant role-based access to your tools instead of your personal logins, and use a password manager to share credentials. Remove access the same day the engagement ends.'],
        ['How soon can a virtual assistant start?', 'Once your requirements are clear and an assistant is matched, most Zingo Assist clients start within 24 to 48 hours. You can also begin with a <a href="' . route('blog.free_va_trial') . '">free 2-day trial</a>.'],
        ['Should I outsource to a freelance virtual assistant or an agency?', 'A freelancer usually costs less and you pick the person yourself, but you handle screening, training and backup cover. A managed agency screens and trains the assistant and replaces them if needed, usually at a higher hourly rate. Typical 2026 market ranges are about $8 to $15 an hour for a managed offshore assistant and $25 to $45 an hour for a US-based one.'],
        ['Which real estate tasks can I outsource to a virtual assistant?', 'Lead follow-up, CRM updates, listing input and seller updates, transaction deadlines and documents, scheduling and property management admin. Licensed work such as negotiating or giving advice stays with the agent. See the <a href="' . route('blog.re_va_tasks_checklist') . '">real estate VA tasks checklist</a>.'],
        ['Can I work with more than one virtual assistant?', 'Yes. Many businesses use separate assistants for specialized work such as social media, research or customer support, or add a second assistant as volume grows.'],
    ];
@endphp
@extends('layout.main')

@section('og_type', 'article')
@section('title', '10 Tasks to Outsource to a Virtual Assistant (+ Checklist)')
@section('meta_description', 'The 10 tasks most worth outsourcing to a virtual assistant, the order to hand them over, a ready-to-delegate checklist and what to keep yourself.')

@push('schema')
    @include('partials.schema-page', [
        'type' => 'article',
        'name' => '10 Tasks to Outsource to a Virtual Assistant',
        'description' => 'The 10 tasks most worth outsourcing to a virtual assistant, what to hand over first, what to keep, and how to delegate marketing and lead follow-up.',
        'breadcrumbs' => [['Blog', route('blog')]],
        'datePublished' => '2025-11-24',
        'dateModified' => '2026-12-28',
        'image' => asset('assets/images/blog/10 Tasks to Outsource to a Virtual Assistant Today.jpg'),
        'faqs' => array_map(fn ($f) => [$f[0], strip_tags($f[1])], $faqs),
    ])
@endpush

@section('content')
    <!--~~~~~~~~~~~~ Start Banner ~~~~~~~~-->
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
                            <h2 class="title">Blog</h2>
                            <div class="breadcrumb-area">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Blog Detail</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--~~~~~~~~ End Banner~~~~~~~~~-->


    <!--~~~~~~~ Start Scroll-To-Top~~~~~~-->
    <a href="#" class="scrollToTop" aria-label="Scroll to top"><i class="fas fa-angle-double-up"></i></a>
    <!--~~~~~ End Scroll-To-Top~~~~~~-->

    <section class="blog-section ptb-120">
        <div class="container">
            <div class="row justify-content-center mb-60-none">
                <div class="col-xl-8 col-lg-8 mb-60">
                    <div class="row justify-content-center mb-60-none">
                        <div class="col-xl-12 mb-60">
                            <div class="blog-item details">
                                <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/10 Tasks to Outsource to a Virtual Assistant Today.jpg') }}" alt="Business owner handing everyday tasks to a virtual assistant" fetchpriority="high" decoding="async">
                                </div>
                                <div class="blog-content">
                                    <div class="blog-post-meta">
                                        <span class="user">By : <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a></span>
                                        <span class="category two">Updated December 28, 2026</span>
                                    </div>
                                    <h1 class="title">10 Tasks to Outsource to a Virtual Assistant</h1>

                                    <div class="guide-summary">
                                        <h2>Quick answer</h2>
                                        <p>The tasks most worth outsourcing to a virtual assistant are the repetitive ones that follow a clear process: <strong>email management, calendar and meeting scheduling, data entry and CRM updates, reports and presentations, research, social media, customer support, travel planning, content support and general admin</strong>. Start with inbox and scheduling, document each task once, and keep strategy, pricing and licensed work for yourself.</p>
                                    </div>
                                    <p>Most business owners do not run out of ideas; they run out of hours. Email, scheduling, data entry and reports fill the week and push selling and strategy to the evenings. A virtual assistant takes the repeatable part of that work off your desk, so you spend your time on the decisions only you can make.</p>
                                    <p>Below are the ten tasks owners outsource most often, the order to hand them over in, a checklist to tell whether a task is ready to delegate, and what to keep for yourself.</p>
                                    <div class="guide-summary">
                                        <p style="margin:0;"><strong>Real estate agent or team?</strong> Use our <a href="{{ route('blog.re_va_tasks_checklist') }}">real estate virtual assistant tasks checklist</a>: 38 daily, weekly, listing and transaction tasks you can outsource, what stays with the licensed agent, and a free printable PDF.</p>
                                    </div>
                                    <h2>Which tasks should you outsource to a virtual assistant?</h2>
                                    <p>These are the ten tasks business owners hand to virtual assistants most often, with what the assistant does and what stays with you.</p>
                                    <div class="guide-table-wrap">
                                        <table class="guide-table">
                                            <thead><tr><th>Task</th><th>What the virtual assistant does</th><th>What you keep</th></tr></thead>
                                            <tbody>
                                                <tr><td>Email management</td><td>Sorts the inbox, drafts replies, flags what needs you</td><td>Sensitive and final replies</td></tr>
                                                <tr><td>Meetings and appointments</td><td>Books, reschedules and confirms meetings</td><td>Which meetings to take</td></tr>
                                                <tr><td>Reports and presentations</td><td>Turns your data into formatted reports and slides</td><td>The conclusions</td></tr>
                                                <tr><td>Customer relations (CRM)</td><td>Updates records, logs calls, sends follow-ups</td><td>Key accounts</td></tr>
                                                <tr><td>Administrative tasks</td><td>Records, data entry, invoices, calls</td><td>Approvals and payments</td></tr>
                                                <tr><td>Research</td><td>Market, competitor, lead and vendor research</td><td>Decisions based on it</td></tr>
                                                <tr><td>Social media</td><td>Schedules posts, replies to comments and DMs</td><td>Brand voice and approvals</td></tr>
                                                <tr><td>Content creation</td><td>Drafts, formats and repurposes blog and email content</td><td>Expert input and sign-off</td></tr>
                                                <tr><td>Industry news</td><td>Monitors news and sends a short weekly digest</td><td>What to act on</td></tr>
                                                <tr><td>Travel itineraries</td><td>Compares and books travel, builds itineraries</td><td>Budget limits</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p>Each task is explained below.</p>
                                   <h3>Report Preparations and Presentations</h3>
                                    <p>You must segregate core tasks and secondary tasks.</p>
                                     <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/Report Preparations and Presentations.jpg') }}" alt="Report Preparations and Presentations" loading="lazy" decoding="async">
                                </div>
                                    <p>Usually, the secondary functions are time-consuming and tend to be delegated for better productivity and peace of mind.</p>
                                    <p>One of the most commonly delegated tasks for virtual assistants by CEOs is preparing presentations and reports. It is usually a tedious task and requires a lot of modifications depending on the projects at hand and their requirements. This task may take anywhere from three to five hours. Still, it does not require the direct attention of an executive as data can be shared. It only has to be formatted into a presentation or a report saved in time for more critical decision-making.</p>
                                    <h3>Managing Travel Itineraries</h3>
                                     <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/Managing Travel Itineraries.jpg') }}" alt="Managing Travel Itineraries" loading="lazy" decoding="async">
                                </div>
                                    <p>An excellent virtual assistant can bring a lot to the table by managing tasks. This might seem like a minor task for virtual assistants, but it adds a lot of valuable time back for optimal time management.</p>
                                    <p>VA can handle tasks anywhere from building and managing itineraries to organizing travel, helping businesses focus more on centralized tasks and spend more time with decision-making.</p>
                                    <h3>Organizing Meetings and Appointments</h3>
                                     <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/Organizing Meetings and Appointments.jpg') }}" alt="Organizing Meetings and Appointments" loading="lazy" decoding="async">
                                </div>
                                    <p>What can be delegated as a task for virtual assistants is scheduling meetings and appointments on behalf of CEOs. Vetting and setting up appointments and meetings out of the way helps executives prepare better for such meetings. This can reduce the back-and-forth between CEOs, making communication more efficient.</p>
                                      <h3>Handling Email Communication</h3>
                                       <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/Handling Email Communication.jpg') }}" alt="Handling Email Communication" loading="lazy" decoding="async">
                                </div>
                                    <p>Another commonly outsourced task for virtual assistants is managing emails on behalf of an executive or the business. This helps executives free up time, frees them from the tedious email screening process, and saves them from unnecessary conversations. This can enhance the overall productivity of a business and its executives.</p>
                                       <h3>Observing Industry News</h3>
                                    <p>Delegating industry news observation is another common task for virtual assistants.</p>
                                     <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/Observing Industry News.jpg') }}" alt="Observing Industry News" loading="lazy" decoding="async">
                                </div>
                                    <p>It is crucial to keep an eye on what has been going on in the respective industry you are in. However, you do not always have the time. So, it can prove to be advantageous to delegate this task to a credible VA company.</p>
                                    <p>These VAs can help provide carefully gathered information tailored to an executive’s requirements.  You can also take advantage of the research skills that a VA might bring. The information these VAs bring can help you strategize to sustain your position in the industry.</p>
                                    <h3>Social Media Management</h3>
                                     <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/Media management.jpg') }}" alt="Media management" loading="lazy" decoding="async">
                                </div>
                                    <p>In today’s day and age, having a prominent social media presence is essential, but an executive might not be able to take enough time to manage social media. In this case, delegating social media management as a task for virtual assistants is viable.</p>
                                    <p>A VA can handle anything related to social media, from replying to DMs to returning to online mentions. Having a VA can help you maintain a social media presence without cutting your time, adding to the business's productivity. VAs can also be trained to handle commenting and messaging on social media, maintaining constant contact with your target audience.</p>
                                     <h3>Handling Administrative Tasks</h3>
                                       <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/Handling Administrative Tasks.jpg') }}" alt="Handling Administrative Tasks" loading="lazy" decoding="async">
                                </div>
                                    <p>Administrative tasks are usually tedious and repetitive and can easily be delegated to VAs with little training. These administrative tasks for virtual assistants are some of the most commonly delegated ones. These tasks typically include managing records, answering calls, managing payrolls, and organizing appointments, which are relatively mundane tasks; hence, they can easily be delegated to VAs, freeing up time and enhancing productivity.</p>
                                  <h3>Managing Customer Relations</h3>
                                     <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/Managing Customer Relations.jpg') }}" alt="Managing Customer Relations" loading="lazy" decoding="async">
                                </div>
                                    <p>Several tasks come under the umbrella of customer relationship management. It includes tasks such as collecting and sorting customer data, managing interactions, and handling databases. With some training, these can become easy-to-handle tasks for virtual assistants, saving time for more crucial executive decision-making and enhancing the overall business’s productivity.</p>
                                    <p>This can help manage contacts and timely engagements with necessary, priority clients, which in turn helps with customer retention and acquisition. The VAs help provide organized data to the executives, which helps them make informed and educated decisions. Outsourcing these tasks for Virtual Assistants can help streamline workflows and save time.</p>
                                    <h3>Content Creation</h3>
                                    <div class="blog-thumb">
                                    <img width="2240" height="1260" src="{{ asset('assets/images/blog/Content Creation.jpg') }}" alt="Content Creation" loading="lazy" decoding="async">
                                </div>
                                    <p>Many businesses have websites online to gain traction for their brand and bring traffic to it. One of the most commonly used ways to promote engagement is publishing content on this website through blogs and guest postings on relevant websites. This task is tedious as it requires research and writing time, which a CEO might have yet to. Hence, it becomes a task for virtual assistants.</p>
                                    <p>VAs can be hired as dedicated content writers, providing relevant content and gaining traction for your business online. VAs can also respond to any queries regarding the blogs, or create new content and reuse old content in specific cases, saving time and adding to the business’s productivity.</p>
                                    <h3>Research</h3>
                                     <div class="blog-thumb">
                                    <img width="1600" height="900" src="{{ asset('assets/images/blog/Research.jpg') }}" alt="Research" loading="lazy" decoding="async">
                                </div>
                                    <p>A business needs to adapt to industry trends to sustain a competitive advantage. Conducting thorough research to keep up with these market trends is very important to maintaining a strong position in the industry.</p>
                                    <p>But not all executives have time to conduct such research, making it a task for virtual assistants. These VAs can then conduct research to stay up to date and help you save time, which you can use to optimise productivity.</p>
                                    <h2 id="order">Which tasks should you outsource first?</h2>
                                    <p>Hand work over in stages, so each task is working before you add the next one.</p>
                                    <div class="guide-table-wrap">
                                    <table class="guide-table">
                                    <thead><tr><th>When</th><th>Tasks</th><th>Why this order</th></tr></thead>
                                    <tbody>
                                    <tr><td>Week 1</td><td>Inbox triage, calendar and meeting scheduling</td><td>Daily, easy to check, and frees time at once</td></tr>
                                    <tr><td>Weeks 2 to 3</td><td>Data entry, CRM updates, customer follow-up emails</td><td>Needs your tool access and simple written rules</td></tr>
                                    <tr><td>Month 2</td><td>Reports, research, social media scheduling</td><td>Needs examples of what good looks like</td></tr>
                                    <tr><td>Later</td><td>Content drafts, travel planning, industry news digests</td><td>Depends on your voice and preferences, so it takes longer to train</td></tr>
                                    </tbody>
                                    </table>
                                    </div>

                                    <h2 id="checklist">Checklist: is this task ready to outsource?</h2>
                                    <p>Run each task through these questions before you hand it over. If you can tick all of them, delegate it this week.</p>
                                    <ul class="ck-list ck-static">
                                    <li>It repeats every day or every week.</li>
                                    <li>It follows the same steps most of the time.</li>
                                    <li>You can explain it in a one-page checklist or a five-minute screen recording.</li>
                                    <li>It does not need your professional license, signature or final decision.</li>
                                    <li>The assistant can do it with their own login, without your personal passwords.</li>
                                    <li>You know what "done" looks like and how you will check it.</li>
                                    <li>A mistake can be caught and fixed before it reaches a client.</li>
                                    </ul>

                                    <h2 id="keep">What should you not outsource?</h2>
                                    <ul class="guide-list">
                                    <li><strong>Strategy and priorities:</strong> what the business focuses on next.</li>
                                    <li><strong>Hiring, firing and pay decisions.</strong></li>
                                    <li><strong>Final pricing, negotiation and contract decisions.</strong></li>
                                    <li><strong>Payments and approvals:</strong> an assistant can prepare them; you approve them.</li>
                                    <li><strong>Licensed work:</strong> anything your license covers. In real estate, unlicensed assistants cannot negotiate or give advice, and the rules differ by state. See <a href="{{ route('rules.hub') }}">real estate assistant rules by state</a>.</li>
                                    </ul>

                                    <h2 id="real-estate">Which real estate tasks can you outsource?</h2>
                                    <p>Real estate agents and teams use the same ten tasks, plus work tied to leads, listings and transactions:</p>
                                    <ul class="guide-list">
                                    <li><strong>Lead follow-up</strong> by call, text and email on a written schedule. See the <a href="{{ route('blog.lead_follow_up_plan') }}">real estate lead follow-up plan</a>.</li>
                                    <li><strong>CRM management:</strong> clean records, tags and next tasks. See the <a href="{{ route('blog.crm_cleanup') }}">CRM cleanup checklist</a>.</li>
                                    <li><strong>Listing coordination:</strong> MLS input, photos, showings and <a href="{{ route('blog.seller_update') }}">weekly seller updates</a>.</li>
                                    <li><strong>Transaction coordination:</strong> deadlines and documents from contract to close. See the <a href="{{ route('blog.tc_checklist') }}">transaction coordinator checklist</a>.</li>
                                    <li><strong>Property management support:</strong> tenant calls, work orders and rent reminders. See <a href="{{ route('blog.pm_va_tasks') }}">25 property management VA tasks</a>.</li>
                                    </ul>
                                    <p>The full list is in the <a href="{{ route('blog.re_va_tasks_checklist') }}">real estate virtual assistant tasks checklist</a>.</p>

                                    <h2 id="freelance-or-agency">Should you use a freelance VA or an agency?</h2>
                                    <p>A <strong>freelancer</strong> you find on a marketplace can cost less and you choose the person directly, but you do the screening, training and backup cover yourself. A <strong>managed agency</strong> screens and trains the assistant, covers sick days and replaces someone who is not a fit, usually for a higher hourly rate. Typical 2026 US market ranges are about $8 to $15 an hour for a managed offshore assistant and $25 to $45 an hour for a US-based one. Our <a href="{{ route('blog.hire_re_va') }}">guide to hiring a real estate virtual assistant</a> compares the hiring models in more detail.</p>

                                    <h2>How do you choose the right virtual assistant?</h2>
                                    <p>The key to successful outsourcing is finding a professional who fits your business. Before hiring, define the scope of work, the outcomes you expect and how you prefer to communicate.</p>
                                    <p>When evaluating candidates, look for:</p>
                                    <ul class="guide-list">
                                        <li>Proven experience in your industry or niche</li>
                                        <li>Strong communication and organizational skills</li>
                                        <li>The ability to work with minimal supervision</li>
                                        <li>Familiarity with tools such as CRMs, Google Workspace or project-management software</li>
                                    </ul>
                                    <p>Start with a few essential tasks and expand responsibilities as trust builds. Zingo Assist lets you test this with a <a href="{{ route('blog.free_va_trial') }}">free 2-day trial</a>, and our <a href="{{ route('blog.re_va_cost') }}">virtual assistant cost guide</a> shows typical rates.</p>
                                    <h2>When should you start outsourcing?</h2>
                                    <p>If you are constantly busy but not productive, it is time to look at what is filling your schedule. Outsource when you notice that:</p>
                                    <ul class="guide-list">
                                        <li>Day-to-day work keeps you from strategy and selling.</li>
                                        <li>Administrative tasks take more than half of your week.</li>
                                        <li>Slow replies are affecting customer satisfaction.</li>
                                        <li>Social media and email campaigns keep slipping.</li>
                                    </ul>
                                    <p>See the <a href="{{ route('blog.ten_signs_need_virtual_assistant') }}">10 signs you need a virtual assistant</a> for a fuller checklist. Real estate professionals can see the tasks our <a href="{{ route('service.real_estate_virtual_assistant') }}">real estate virtual assistants</a> handle.</p>
                                    <h2>How do you hand a task over to a virtual assistant?</h2>
                                    <ol class="guide-list">
                                        <li><strong>List a week of work.</strong> Write down everything you did and mark what only you can do.</li>
                                        <li><strong>Pick two or three repetitive tasks</strong> from the rest, such as inbox and scheduling.</li>
                                        <li><strong>Document each one once</strong>: a short checklist or screen recording, the tools involved and what "done" looks like. Our <a href="{{ route('blog.re_va_sop') }}">SOP template</a> shows the format.</li>
                                        <li><strong>Give role-based access</strong> to the tools, not your personal logins.</li>
                                        <li><strong>Review daily in week one, weekly after that</strong>, then add the next tasks.</li>
                                    </ol>

                                    <h2>Conclusion</h2>
                                    <p>Outsourcing works when you separate the work only you can do from the work that simply has to get done. Hand the second group to a virtual assistant, starting with email and scheduling, and use the hours you get back for selling, strategy and clients.</p>

                                    <h2>Frequently asked questions</h2>
                                    @foreach ($faqs as $f)
                                        <h3>{{ $f[0] }}</h3>
                                        <p>{!! $f[1] !!}</p>
                                    @endforeach

                                    <p class="guide-note">Last reviewed December 28, 2026 by the <a href="{{ route('editorial') }}">Zingo Assist Editorial Team</a>.</p>


                                   
                                    <!--<div class="blog-widget-thumb-area">-->
                                    <!--    <div class="row justify-content-center mb-20-none">-->
                                    <!--        <div class="col-xl-6 col-lg-6 col-md-6 mb-20">-->
                                    <!--            <div class="blog-widget-thumb">-->
                                    <!--                <img width="370" height="267" src="{{ asset('assets/images/blog/blog-6.png') }}" alt="blog" loading="lazy" decoding="async">-->
                                    <!--            </div>-->
                                    <!--        </div>-->
                                    <!--        <div class="col-xl-6 col-lg-6 col-md-6 mb-20">-->
                                    <!--            <div class="blog-widget-thumb">-->
                                    <!--                <img width="370" height="267" src="{{ asset('assets/images/blog/blog-5.png') }}" alt="blog" loading="lazy" decoding="async">-->
                                    <!--                <div class="blog-widget-video">-->
                                    <!--                    <div class="video-main">-->
                                    <!--                        <div class="promo-video">-->
                                    <!--                            <div class="waves-block">-->
                                    <!--                                <div class="waves wave-1"></div>-->
                                    <!--                                <div class="waves wave-2"></div>-->
                                    <!--                                <div class="waves wave-3"></div>-->
                                    <!--                            </div>-->
                                    <!--                        </div>-->
                                    <!--                        <a class="video-icon video" data-rel="lightcase:myCollection"-->
                                    <!--                            href="https://www.youtube.com/embed/6zsr22OeF2I">-->
                                    <!--                            <i class="fas fa-play"></i>-->
                                    <!--                        </a>-->
                                    <!--                    </div>-->
                                    <!--                </div>-->
                                    <!--            </div>-->
                                    <!--        </div>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    <!--<nav>-->
                                    <!--    <ul class="pagination two">-->
                                    <!--        <li class="page-item prev">-->
                                    <!--            <a class="page-link" href="#" rel="prev"-->
                                    <!--                aria-label="Prev &raquo;"><i class="fas fa-chevron-left"></i></a>-->
                                    <!--        </li>-->
                                    <!--        <li class="page-item tags"><a class="page-link" href="blog.html"><i-->
                                    <!--                    class="icon-Tags_menu"></i></a></li>-->
                                    <!--        <li class="page-item next">-->
                                    <!--            <a class="page-link" href="#" rel="next"-->
                                    <!--                aria-label="Next &raquo;"><i class="fas fa-chevron-right"></i></a>-->
                                    <!--        </li>-->
                                    <!--    </ul>-->
                                    <!--</nav>-->
                                    <!--<div class="blog-related-area">-->
                                    <!--    <div class="row">-->
                                    <!--        <div class="col-xl-12">-->
                                    <!--            <div class="blog-section-header">-->
                                    <!--                <div class="section-header">-->
                                    <!--                    <h3 class="section-title">Top Related Post</h3>-->
                                    <!--                </div>-->
                                    <!--                <div class="slider-nav-area">-->
                                    <!--                    <div class="slider-prev">-->
                                    <!--                        <i class="fas fa-chevron-left"></i>-->
                                    <!--                    </div>-->
                                    <!--                    <div class="slider-next">-->
                                    <!--                        <i class="fas fa-chevron-right"></i>-->
                                    <!--                    </div>-->
                                    <!--                </div>-->
                                    <!--            </div>-->
                                    <!--        </div>-->
                                    <!--    </div>-->
                                    <!--    {{-- <div class="row justify-content-center">-->
                                    <!--        <div class="col-xl-12">-->
                                    <!--            <div class="blog-slider-area">-->
                                    <!--                <div class="blog-slider">-->
                                    <!--                    <div class="swiper-wrapper">-->
                                    <!--                        <div class="swiper-slide">-->
                                    <!--                            <div class="blog-item">-->
                                    <!--                                <div class="blog-thumb">-->
                                    <!--                                    <img width="370" height="267" src="{{ asset('assets/images/blog/blog-8.png') }}"-- loading="lazy" decoding="async">
                                    <!--                                        alt="blog">-->
                                    <!--                                </div>-->
                                    <!--                                <div class="blog-content">-->
                                    <!--                                    <div class="blog-post-meta">-->
                                    <!--                                        <span class="user">By :Zingo Assist</span>-->
                                    <!--                                        <span class="category two"> 24th March,-->
                                    <!--                                            2021</span>-->
                                    <!--                                    </div>-->
                                    <!--                                    <h3 class="title"><a-->
                                    <!--                                            href="blog-details.html">Many important-->
                                    <!--                                            brands have-->
                                    <!--                                            given us their trust</a></h3>-->
                                    <!--                                </div>-->
                                    <!--                            </div>-->
                                    <!--                        </div>-->
                                    <!--                        <div class="swiper-slide">-->
                                    <!--                            <div class="blog-item">-->
                                    <!--                                <div class="blog-thumb">-->
                                    <!--                                    <img width="370" height="267" src="{{ asset('assets/images/blog/blog-11.png') }}"-- loading="lazy" decoding="async">
                                    <!--                                        alt="blog">-->
                                    <!--                                </div>-->
                                    <!--                                <div class="blog-content">-->
                                    <!--                                    <div class="blog-post-meta">-->
                                    <!--                                        <span class="user">By : Smith Roy</span>-->
                                    <!--                                        <span class="category two"> 24th March,-->
                                    <!--                                            2021</span>-->
                                    <!--                                    </div>-->
                                    <!--                                    <h3 class="title"><a-->
                                    <!--                                            href="blog-details.html">Many important-->
                                    <!--                                            brands have-->
                                    <!--                                            given us their trust</a></h3>-->
                                    <!--                                </div>-->
                                    <!--                            </div>-->
                                    <!--                        </div>-->
                                    <!--                    </div>-->
                                    <!--                </div>-->
                                    <!--            </div>-->
                                    <!--        </div>-->
                                    <!--    </div> --}}-->
                                    <!--</div>-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.blog-footer')
@endsection
