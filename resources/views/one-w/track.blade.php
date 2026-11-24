<x-app-layout>
<div class="ow-shell">
    <div class="ow-toolbar">
        <div><h1>Track Request #{{ $submission->id }}</h1><span class="ow-muted">{{ $submission->type->name }}</span></div>
        <div class="ow-actions"><a class="ow-button" href="{{ route('one-w.requests') }}">Back</a><a class="ow-button ow-button--primary" href="{{ route('one-w.show', $submission) }}">Request detail</a></div>
    </div>
    @include('one-w.property-summary', ['summary' => $submission->property_snapshot])
    <div class="ow-detail-grid">
        <section class="ow-card">
            <div class="ow-card-head"><h2>Application progress</h2><span class="ow-muted">MDA procedure</span></div>
            <div class="ow-card-body">
                <ol class="ow-timeline">
                    @foreach($progress['stages'] as $index => $stage)
                        @php
                            $isCurrent = !$progress['finished'] && $index === $progress['currentIndex'];
                            $isPrevious = $progress['finished'] || ($progress['currentIndex'] !== null && $index < $progress['currentIndex']);
                        @endphp
                        <li class="ow-step {{ $isCurrent ? 'is-current' : ($isPrevious ? 'is-previous' : '') }}" @if($isCurrent) aria-current="step" @endif>
                            <span class="ow-step-marker" aria-hidden="true">{{ $index + 1 }}</span>
                            <div class="ow-step-heading">
                                <div><h3>{{ $stage['title'] }}</h3><span class="ow-muted">{{ $stage['owner'] }}</span></div>
                                <span class="ow-step-label">{{ $isCurrent ? 'Current stage' : ($isPrevious ? 'Earlier stage' : 'Upcoming') }}</span>
                            </div>
                            <p>{{ $stage['description'] }}</p>
                            @if(isset($stage['sections']))
                                <div class="ow-branches">
                                    @foreach($stage['sections'] as $section)
                                        <div class="ow-branch"><strong>{{ $section['name'] }}</strong><p>{{ $section['description'] }}</p></div>
                                    @endforeach
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
        <aside>
            <section class="ow-card ow-current-stage">
                <div class="ow-card-body">
                    <span class="ow-muted">CURRENT RECORDED STAGE</span>
                    <h2>{{ $submission->current_stage }}</h2>
                    <span class="ow-status" data-status="{{ strtolower($submission->status) }}">{{ $submission->status }}</span>
                </div>
            </section>
            <section class="ow-card">
                <div class="ow-card-head"><h2>Request activity</h2></div>
                <div class="ow-card-body">
                    <dl class="ow-meta" style="margin-top:0;">
                        <div><dt>Submitted</dt><dd>{{ $submission->created_at->format('d M Y') }}</dd></div>
                        <div><dt>Last updated</dt><dd>{{ $submission->updated_at->format('d M Y') }}<br>{{ $submission->updated_at->format('h:i A') }}</dd></div>
                    </dl>
                </div>
            </section>
            @if($submission->remarks)
                <section class="ow-card">
                    <div class="ow-card-head"><h2>Request Remarks</h2></div>
                    <div class="ow-card-body"><p class="ow-remarks">{{ $submission->remarks }}</p></div>
                </section>
            @endif
            <p class="ow-page-note">The sequence follows the MDA procedure. The highlighted stage reflects the saved request record. Separate section completion dates have not been recorded.</p>
        </aside>
    </div>
</div>
</x-app-layout>
