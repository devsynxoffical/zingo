@php
    // Everything below is calculated from the sourced verdicts in resources/data/assistant-rules.php.
    // Task index: 0 scheduling, 1 prospecting calls, 2 property questions, 3 showing, 4 open houses,
    // 5 MLS data entry, 6 contract paperwork, 7 commission or closing pay.
    $vc = ['Yes' => 'rl-yes', 'Limited' => 'rl-lim', 'No' => 'rl-no', 'Not addressed' => 'rl-na'];
    $remoteIdx = [0, 5, 6, 2, 1];
    $groups = ['Yes' => [], 'Limited' => [], 'Other' => []];
    foreach ($remoteIdx as $i) {
        $v = $st['tasks'][$i][0];
        $groups[in_array($v, ['Yes', 'Limited'], true) ? $v : 'Other'][] = [$tasks[$i], $v, $st['tasks'][$i][1]];
    }
    $count = array_count_values(array_map(fn ($t) => $t[0], $st['tasks']));
    $cols = [1 => 'Cold calls', 2 => 'Property questions', 3 => 'Showing', 4 => 'Open houses', 7 => 'Commission pay'];
    $num = ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight'];
    $parts = [];
    foreach (['Yes' => 'as allowed', 'Limited' => 'as allowed with limits', 'No' => 'as not allowed', 'Not addressed' => 'as not addressed'] as $k => $label) {
        if (!empty($count[$k])) { $parts[] = $num[$count[$k]] . ' ' . $label; }
    }
    $countText = count($parts) > 1 ? implode(', ', array_slice($parts, 0, -1)) . ' and ' . end($parts) : ($parts[0] ?? '');
@endphp
                            <h2 id="remote-va">Which {{ $st['name'] }} tasks can a remote virtual assistant handle?</h2>
                            <p>Showings and open houses happen on site, so a remote assistant&#39;s work in {{ $st['name'] }} comes down to five desk tasks. Here is how {{ $st['short'] }} guidance treats each one, taken from the table above. Of the eight tasks we track, {{ $st['name'] }} guidance rates {{ $countText }}.</p>
                            @if ($groups['Yes'])
                                <p><strong>Delegate:</strong></p>
                                <ul class="guide-list">
                                    @foreach ($groups['Yes'] as $g)<li><strong>{{ $g[0] }}.</strong> {!! $g[2] !!}</li>@endforeach
                                </ul>
                            @endif
                            @if ($groups['Limited'])
                                <p><strong>Delegate within limits:</strong></p>
                                <ul class="guide-list">
                                    @foreach ($groups['Limited'] as $g)<li><strong>{{ $g[0] }}.</strong> {!! $g[2] !!}</li>@endforeach
                                </ul>
                            @endif
                            @if ($groups['Other'])
                                <p><strong>Keep with a licensee, or confirm with your broker first:</strong></p>
                                <ul class="guide-list">
                                    @foreach ($groups['Other'] as $g)<li><strong>{{ $g[0] }}</strong> ({{ $g[1] === 'No' ? 'not allowed' : 'not addressed' }}). {!! $g[2] !!}</li>@endforeach
                                </ul>
                            @endif
                            <p>Clerical and administrative support, such as CRM updates, inbox and calendar management and preparing drafts for your approval, is the kind of work {{ $st['short'] }} guidance leaves to unlicensed staff, as long as it stays administrative and under your supervision.</p>

                            <h2 id="compare">How do {{ $st['name'] }}&#39;s rules compare with other states?</h2>
                            <p>The same tasks get different answers in different states. This table uses the verdicts on each state&#39;s page, which link to the regulator&#39;s own guidance.</p>
                            <div class="guide-table-wrap">
                                <table class="guide-table rl-table rl-compare">
                                    <thead><tr><th>State</th>@foreach ($cols as $label)<th>{{ $label }}</th>@endforeach</tr></thead>
                                    <tbody>
                                        @foreach ($all as $slug => $o)
                                            <tr @if ($o['name'] === $st['name']) style="background:#FBF4F8;" @endif>
                                                <td>@if ($o['name'] === $st['name'])<strong>{{ $o['name'] }}</strong>@else<a href="{{ route('rules.state', $slug) }}">{{ $o['name'] }}</a>@endif</td>
                                                @foreach (array_keys($cols) as $i)<td><span class="rl-badge {{ $vc[$o['tasks'][$i][0]] }}">{{ $o['tasks'][$i][0] }}</span></td>@endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <p style="font-size:14px;">"Commission pay" means paying the assistant a share of a commission or a per-closing bonus. Open each state for the details and sources, or see all states side by side in <a href="{{ route('rules.hub') }}">what can an unlicensed real estate assistant do?</a></p>

                            <h2 id="setup">How to set up an assistant in {{ $st['name'] }}, step by step</h2>
                            <ol class="guide-list" style="padding-left:20px;">
                                <li style="list-style:decimal;"><strong>Start from the task table.</strong> Copy the Yes and Limited rows above into a one-page job description and add the limits word for word.</li>
                                <li style="list-style:decimal;"><strong>Get your broker&#39;s sign-off.</strong> The broker answers for unlicensed staff, so agree the list in writing before day one.</li>
                                <li style="list-style:decimal;"><strong>Write the phone rules.</strong> List what the assistant may say, what goes to a licensee and the {{ $st['name'] }} calling hours and Do Not Call rules above.</li>
                                <li style="list-style:decimal;"><strong>Set up access, not shared logins.</strong> Give the assistant their own CRM, email and transaction platform accounts with the right permissions.</li>
                                <li style="list-style:decimal;"><strong>Agree the pay.</strong> Hourly or salary, not tied to closings.</li>
                                <li style="list-style:decimal;"><strong>Review the work.</strong> Check calls, messages and documents weekly for the first month, then spot-check.</li>
                            </ol>
