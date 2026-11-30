{{-- Direct answer block (AEO). Usage: @include('partials.quick-answer', ['answer' => 'HTML paragraph']) --}}
<section class="sp-section" style="padding-bottom: 0;">
    <div class="container">
        <div class="sp-answer" data-aos="fade-up">
            <span class="sp-answer-label">Quick answer</span>
            <p>{!! $answer !!}</p>
        </div>
    </div>
</section>
