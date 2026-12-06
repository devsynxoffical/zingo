{{-- Offer box for the rules pages: turns rules readers (agents, brokers) into service leads. Usage: @include('rules.partials.offer', ['stateName' => 'Texas']) or without stateName on the hub. --}}
@php $where = !empty($stateName) ? ' in ' . $stateName : ''; @endphp
<div class="rl-offer">
    <p class="rl-offer-title">Need a compliant real estate assistant{{ $where }}?</p>
    <p class="rl-offer-text">Zingo Assist assistants handle the work unlicensed staff may do{{ $where }}: CRM updates, scheduling, listing and transaction paperwork, under your supervision. Anything that needs a license stays with you.</p>
    <ul class="rl-offer-links">
        <li><a href="{{ route('service.real_estate_virtual_assistant') }}">Real estate virtual assistant</a></li>
        <li><a href="{{ route('service.real_estate_transaction_coordinator') }}">Transaction coordinator</a></li>
        <li><a href="{{ route('service.listing_coordinator') }}">Listing coordinator</a></li>
    </ul>
    <a class="rl-offer-btn" href="{{ route('contact') }}">Book a free consultation <i class="fas fa-arrow-right"></i></a>
    <span class="rl-offer-note">Free 2-day trial before you commit.</span>
</div>
