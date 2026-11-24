<section class="ow-card">
    <div class="ow-card-head"><h2>Current Owner</h2></div>
    <div class="ow-owner-list" role="table" aria-label="Current owners">
        <div class="ow-owner-row ow-owner-row--head" role="row">
            <span role="columnheader">Name</span><span role="columnheader">Father Name</span><span role="columnheader">CNIC</span>
        </div>
        @forelse($owners as $owner)
            @php
                $identity = trim((string) ($owner['cnic'] ?? ''));
                if (in_array($identity, ['', '-', '—', 'N/A'], true)) {
                    $identity = trim((string) ($owner['old_nic'] ?? ''));
                }
            @endphp
            <div class="ow-owner-row" role="row">
                <span role="cell">{{ ($owner['applicant_name'] ?? '') ?: '—' }}</span>
                <span role="cell">{{ $owner['father_husband_name'] ?? '—' }}</span>
                <span role="cell">{{ $identity !== '' ? $identity : '—' }}</span>
            </div>
        @empty
            <p class="ow-empty">No current owner recorded.</p>
        @endforelse
    </div>
</section>
