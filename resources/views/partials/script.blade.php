<script>
    // Lead tracking helper: sends GA4 events when GA4 is configured, otherwise does nothing.
    window.zingoTrack = function (name, params) {
        try { if (typeof window.gtag === 'function') { window.gtag('event', name, params || {}); } } catch (e) {}
    };
    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('a[href^="tel:"], a[href^="mailto:"]') : null;
        if (!a) return;
        var tel = a.getAttribute('href').indexOf('tel:') === 0;
        window.zingoTrack(tel ? 'click_to_call' : 'click_email', { page_path: location.pathname });
    });
</script>
<!-- jquery (all theme scripts are deferred: they download in parallel and run in order after the HTML is parsed) -->
<script defer src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<!-- bootstrap js -->
<script defer src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
<!-- odometer js -->
<script defer src="{{ asset('assets/js/odometer.min.js') }}"></script>
<!-- viewport js -->
<script defer src="{{ asset('assets/js/viewport.jquery.js') }}"></script>
<!-- aos js file -->
<script defer src="{{ asset('assets/js/aos.js') }}"></script>
<!-- nice select js -->
<script defer src="{{ asset('assets/js/jquery.nice-select.js') }}"></script>
<!-- main -->
<script defer src="{{ asset('assets/js/main.js') }}?v={{ @filemtime(public_path('assets/js/main.js')) }}"></script>
<script>
    // Lead forms use a native <select>; undo the theme's global nice-select styling on them.
    // Scripts above are deferred, so wait for DOMContentLoaded (deferred scripts have run by then).
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery && jQuery.fn.niceSelect) { jQuery('.lead-form select').niceSelect('destroy'); }
    });
</script>



<script>
    // Show the popup form
    function showPopup() {
        var w = document.getElementById("popupWrapper");
        if (!w) { window.location.href = @json(route('contact')); return; }
        w.style.display = "flex";
        window.zingoTrack && window.zingoTrack('cta_click', { cta: 'header_free_consultation' });
    }

    // Hide the popup form
    function hidePopup() {
        var w = document.getElementById("popupWrapper");
        if (w) w.style.display = "none";
    }
</script>


<script>
    const sendTrailEmailRoute = @json(route('api.trail_mail'));
</script>

<script defer src="{{ asset('assets/custom/trail.js') }}"></script>

<!-- OmniChat Universal Live Chat & AI Bot Widget -->
<script defer src="https://chat.zingoassist.us/widget/chat-widget.js" data-site="zingo-assist" data-server="https://chat.zingoassist.us"></script>
