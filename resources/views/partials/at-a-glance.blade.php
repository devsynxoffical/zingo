{{-- Key facts table (AEO / GEO). Usage: @include('partials.at-a-glance', ['glance' => 'hub']) --}}
@php $g = (require resource_path('data/glance.php'))[$glance] ?? null; @endphp
@if ($g)
<section class="sp-section sp-glance-section">
    <div class="container">
        <div class="sp-glance" data-aos="fade-up">
            <h2 class="sp-glance-title">{{ $g['title'] }}</h2>
            <table class="sp-glance-table">
                <tbody>
                    @foreach ($g['rows'] as $r)
                        <tr><th scope="row">{{ $r[0] }}</th><td>{!! $r[1] !!}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endif
