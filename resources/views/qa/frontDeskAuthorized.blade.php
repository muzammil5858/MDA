{{-- resources/views/desk/authorized-logins.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Authorized Logins') }}
        </h2>
    </x-slot>

    @php
        // Controller se $requests na aaye to fallback
        $requests = $requests ?? \App\Models\AuthorizedLoginRequest::orderByDesc('request_datetime')->get();

        $counts = [
            'all'      => $requests->count(),
            'Pending'  => $requests->where('confirmation_status', 'Pending')->count(),
            'Approved' => $requests->where('confirmation_status', 'Approved')->count(),
            'Rejected' => $requests->where('confirmation_status', 'Rejected')->count(),
        ];

        $stats = [
            ['key' => 'all',      'label' => 'Total Applied',   'class' => 'is-total',    'icon' => 'fa-users'],
            ['key' => 'Pending',  'label' => 'Pending Action',  'class' => 'is-pending',  'icon' => 'fa-hourglass-half'],
            ['key' => 'Approved', 'label' => 'Logins Created',  'class' => 'is-approved', 'icon' => 'fa-check-circle'],
            ['key' => 'Rejected', 'label' => 'Rejected',        'class' => 'is-rejected', 'icon' => 'fa-times-circle'],
        ];

        $tabs = [
            'Pending'  => 'Pending',
            'Approved' => 'Approved / Created',
            'Rejected' => 'Rejected',
            'all'      => 'All Requests',
        ];

        // Apne status route ke mutabiq adjust karo
        $statusUrl = fn ($id) => url('/frontdesk-authorized-logins/' . $id . '/status');
    @endphp

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* ---------- Tokens ---------- */
        .al,
        .al-modal {
            --c-total: #4aa0b8;
            --c-pending: #f7c244;
            --c-approved: #52a350;
            --c-rejected: #cd444a;
            --c-brand: rgb(5, 68, 104);
            --c-border: #dee2e6;
            --c-muted: #777;
            --radius: 6px;
        }

        /* ---------- Layout ---------- */
        .al { background: #fff; border-radius: 10px; margin: 24px auto; padding: clamp(14px, 3vw, 38px); max-width: 1900px; box-shadow: 0 0 12px rgba(0,0,0,.04); }
        .al-alert { padding: 12px 16px; border-radius: var(--radius); margin-bottom: 18px; }
        .al-alert.is-ok  { background: #d1e7dd; color: #0f5132; }
        .al-alert.is-err { background: #f8d7da; color: #842029; }

        /* ---------- Stat cards ---------- */
        .al-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 36px; }
        .al-stat { position: relative; overflow: hidden; min-height: 120px; padding: 20px 22px; border: 0; border-radius: var(--radius); color: #fff; text-align: left; cursor: pointer; box-shadow: 0 3px 8px rgba(0,0,0,.18); }
        .al-stat strong { display: block; font-size: clamp(30px, 4vw, 42px); line-height: 1.1; }
        .al-stat span { font-size: clamp(15px, 1.4vw, 18px); }
        .al-stat i { position: absolute; top: 20px; right: 20px; font-size: 76px; color: #000; opacity: .25; }
        .is-total    { background: var(--c-total); }
        .is-pending  { background: var(--c-pending); }
        .is-approved { background: var(--c-approved); }
        .is-rejected { background: var(--c-rejected); }

        /* ---------- Toolbar: tabs + search ---------- */
        .al-panel { border: 1px solid #e6e8eb; border-radius: 4px; padding: 20px; }
        .al-toolbar { display: flex; flex-wrap: wrap; gap: 14px; align-items: flex-end; justify-content: space-between; }
        .al-tabs { display: flex; flex: 1 1 420px; min-width: 0; overflow-x: auto; border-bottom: 1px solid var(--c-border); }
        .al-tab { flex: none; padding: 12px 20px; border: 1px solid transparent; border-bottom: 0; background: none; color: #1a6ee6; font-size: 16px; white-space: nowrap; cursor: pointer; }
        .al-tab.is-active { margin-bottom: -1px; border-color: var(--c-border); border-top: 3px solid #2f6fe0; background: #fff; color: #333; }
        .al-search { display: flex; flex: 1 1 260px; max-width: 420px; }
        .al-search input { flex: 1; min-width: 0; padding: 10px 14px; border: 1px solid #ced4da; border-radius: 4px 0 0 4px; font-size: 16px; }
        .al-search span { display: grid; place-items: center; padding: 0 14px; border: 1px solid #ced4da; border-left: 0; border-radius: 0 4px 4px 0; background: #e9ecef; }

        /* ---------- Table ---------- */
        .al-table-wrap { margin-top: 20px; }
        .al-table { width: 100%; border-collapse: collapse; text-align: center; font-size: 17px; }
        .al-table th, .al-table td { padding: 16px 12px; border: 1px solid var(--c-border); vertical-align: middle; }
        .al-table th { border-bottom-width: 2px; white-space: nowrap; cursor: pointer; user-select: none; }
        .al-table th.no-sort { cursor: default; }
        .al-table th .sort { margin-left: 6px; font-size: 12px; color: #bbb; }
        .al-table tbody tr:nth-child(odd) { background: #f2f2f2; }
        .al-table small { color: var(--c-muted); font-size: 14px; }
        .al-empty { display: none; padding: 36px; text-align: center; color: #888; }

        .al-badge { display: inline-block; padding: 3px 10px; border-radius: 4px; font-size: 14px; font-weight: 700; }
        .al-badge.Pending  { background: var(--c-pending);  color: #333; }
        .al-badge.Approved { background: var(--c-approved); color: #fff; }
        .al-badge.Rejected { background: var(--c-rejected); color: #fff; }

        .al-actions { white-space: nowrap; }
        .al-icon { padding: 4px 6px; border: 0; background: none; font-size: 24px; cursor: pointer; }
        .al-icon.view    { color: var(--c-total); }
        .al-icon.approve { color: var(--c-approved); }
        .al-icon.reject  { color: var(--c-rejected); }

        /* ---------- Modals ---------- */
        .al-modal { position: fixed; inset: 0; z-index: 1000; display: none; align-items: center; justify-content: center; padding: 16px; background: rgba(0,0,0,.5); }
        .al-modal.is-open { display: flex; }
        .al-dialog { width: 100%; max-width: 520px; max-height: 90vh; overflow: auto; border-radius: 8px; background: #fff; }
        .al-dialog.is-wide { max-width: 860px; }
        .al-dialog-head, .al-dialog-foot { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; }
        .al-dialog-head { background: var(--c-brand); color: #fff; font-size: 18px; font-weight: 600; border-radius: 8px 8px 0 0; }
        .al-dialog-foot { justify-content: flex-end; gap: 10px; border-top: 1px solid #e5e7eb; }
        .al-dialog-body { padding: 20px; }
        .al-dialog-body textarea { width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px; }
        .al-close { border: 0; background: none; color: #fff; font-size: 26px; line-height: 1; cursor: pointer; }
        .al-btn { padding: 8px 18px; border: 0; border-radius: 4px; color: #fff; cursor: pointer; }
        .al-btn.is-light    { background: #e9ecef; color: #333; }
        .al-btn.is-approved { background: var(--c-approved); }
        .al-btn.is-rejected { background: var(--c-rejected); }

        .al-scroll { overflow-x: auto; margin-bottom: 12px; }
        .al-detail { width: 100%; border-collapse: collapse; }
        .al-detail th, .al-detail td { padding: 6px 10px; border: 1px solid var(--c-border); text-align: left; }
        .al-detail th { background: #f8f9fa; white-space: nowrap; }
        .al-subtitle { margin: 10px 0; font-weight: 600; }

        /* Approve / Reject modal */
        .al-dialog.is-status { max-width: 560px; }
        .al-dialog-head.is-approved { background: var(--c-approved); }
        .al-dialog-head.is-rejected { background: var(--c-rejected); }
        .al-head-title { display: flex; align-items: center; gap: 12px; }
        .al-head-title i { font-size: 24px; }
        .al-close { opacity: .7; }
        .al-close:hover { opacity: 1; }
        .al-notice { margin-bottom: 22px; padding: 18px 22px; border: 1px solid #3d8ea5; border-radius: 4px; background: var(--c-total); color: #fff; }
        .al-notice p { margin: 0 0 8px; font-size: 18px; line-height: 1.45; }
        .al-notice small { color: #1f3a44; font-size: 14px; }
        .al-label { display: block; margin-bottom: 8px; font-size: 17px; font-weight: 700; }
        .al-dialog.is-status textarea { padding: 12px 14px; font-size: 16px; resize: vertical; }
        .al-dialog.is-status .al-dialog-foot { padding: 16px 20px; }
        .al-btn.is-grey { background: #6c757d; }

        /* ---------- Responsive ---------- */
        @media (max-width: 992px) {
            .al-table { font-size: 15px; }
            .al-table-wrap { overflow-x: auto; }
        }

        /* Mobile: har row ek card ban jati hai */
        @media (max-width: 768px) {
            .al-search { max-width: none; }
            .al-table, .al-table tbody, .al-table tr, .al-table td { display: block; width: 100%; }
            .al-table thead { display: none; }
            .al-table tr { margin-bottom: 14px; border: 1px solid var(--c-border); border-radius: var(--radius); overflow: hidden; }
            .al-table td { display: flex; justify-content: space-between; gap: 16px; padding: 10px 14px; border: 0; border-bottom: 1px solid #eee; text-align: right; }
            .al-table td:last-child { border-bottom: 0; }
            .al-table td::before { content: attr(data-label); flex: none; font-weight: 700; text-align: left; }
            .al-actions { justify-content: flex-end; }
            .al-actions::before { display: none; }
        }
    </style>

    <div class="al" id="al">

        @if (session('success')) <div class="al-alert is-ok">{{ session('success') }}</div> @endif
        @if (session('error'))   <div class="al-alert is-err">{{ session('error') }}</div> @endif

        {{-- Stat cards --}}
        <div class="al-stats">
            @foreach ($stats as $s)
                <button type="button" class="al-stat {{ $s['class'] }}" data-go="{{ $s['key'] }}">
                    <strong>{{ $counts[$s['key']] }}</strong>
                    <span>{{ $s['label'] }}</span>
                    <i class="fas {{ $s['icon'] }}"></i>
                </button>
            @endforeach
        </div>

        <div class="al-panel">
            <div class="al-toolbar">
                <div class="al-tabs" role="tablist">
                    @foreach ($tabs as $key => $label)
                        <button type="button" role="tab" class="al-tab {{ $key === 'Pending' ? 'is-active' : '' }}" data-tab="{{ $key }}">
                            {{ $label }} ({{ $counts[$key] }})
                        </button>
                    @endforeach
                </div>
                <label class="al-search">
                    <input type="search" id="alSearch" placeholder="Search CNIC, Username...">
                    <span><i class="fas fa-search"></i></span>
                </label>
            </div>

            <div class="al-table-wrap">
                <table class="al-table" id="alTable">
                    <thead>
                        <tr>
                            @foreach (['#', 'Username', 'CNIC', 'Device', 'Applied Date', 'Remarks', 'Status'] as $i => $col)
                                <th data-col="{{ $i }}">{{ $col }}<span class="sort">⇅</span></th>
                            @endforeach
                            <th class="no-sort">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $r)
                            @php
                                $status = $r->confirmation_status ?? 'Pending';
                                $device = trim(($r->device_brand ?? '') . ' ' . ($r->device_model ?: $r->device_name)) ?: '-';
                                $os     = $r->os_version ?: $r->os;
                                $when   = $r->request_datetime ?? $r->created_at;
                            @endphp
                            <tr data-status="{{ $status }}">
                                <td data-label="#" class="idx"></td>
                                <td data-label="Username">{{ $r->user_name }}</td>
                                <td data-label="CNIC">{{ $r->cnic }}</td>
                                <td data-label="Device">
                                    <span>{{ $device }} @if ($os)<br><small>({{ $os }})</small>@endif</span>
                                </td>
                                <td data-label="Applied Date" data-order="{{ optional($when)->timestamp }}">
                                    <span>{{ optional($when)->format('M d, Y') }}<br><small>{{ optional($when)->format('h:i A') }}</small></span>
                                </td>
                                <td data-label="Remarks">{!! $r->remarks ? e($r->remarks) : '<small>No remarks</small>' !!}</td>
                                <td data-label="Status"><span class="al-badge {{ $status }}">{{ $status }}</span></td>
                                <td class="al-actions">
                                    <button type="button" class="al-icon view" title="View property"
                                            data-cnic="{{ $r->cnic }}" data-name="{{ $r->user_name }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if ($status === 'Approved' && $r->registration_source === 'otp_registration' && $r->temporary_password)
                                        <button type="button" class="al-icon approve" title="Resend temporary password"
                                                data-status="Approved" data-url="{{ $statusUrl($r->id) }}" data-name="{{ $r->user_name }}">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    @endif
                                    @if ($status !== 'Approved')
                                        <button type="button" class="al-icon approve" title="Approve"
                                                data-status="Approved" data-url="{{ $statusUrl($r->id) }}" data-name="{{ $r->user_name }}">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    @endif
                                    @if ($status !== 'Rejected')
                                        <button type="button" class="al-icon reject" title="Reject"
                                                data-status="Rejected" data-url="{{ $statusUrl($r->id) }}" data-name="{{ $r->user_name }}">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="al-empty" id="alEmpty">Is tab mein koi request nahi mili.</div>
            </div>
        </div>
    </div>

    {{-- Approve / Reject modal --}}
    <div class="al-modal" id="statusModal">
        <form method="POST" id="statusForm" class="al-dialog is-status">
            @csrf
            <input type="hidden" name="status" id="stStatus">
            <div class="al-dialog-head" id="stHead">
                <span class="al-head-title"><i class="fas" id="stIcon"></i><span id="stTitle"></span></span>
                <button type="button" class="al-close" data-close aria-label="Close">&times;</button>
            </div>
            <div class="al-dialog-body">
                <div class="al-notice">
                    <p id="stText"></p>
                    <small id="stNote"></small>
                </div>
                <label class="al-label" id="stLabel" for="stRemarks"></label>
                <textarea id="stRemarks" name="remarks" rows="5" maxlength="1000"></textarea>
            </div>
            <div class="al-dialog-foot">
                <button type="button" class="al-btn is-grey" data-close>Cancel</button>
                <button type="submit" class="al-btn" id="stBtn"></button>
            </div>
        </form>
    </div>

    {{-- Property & owner detail modal --}}
    <div class="al-modal" id="viewModal">
        <div class="al-dialog is-wide">
            <div class="al-dialog-head">
                <span>Property &amp; Owner Detail</span>
                <button type="button" class="al-close" data-close aria-label="Close">&times;</button>
            </div>
            <div class="al-dialog-body" id="vBody"></div>
        </div>
    </div>

    <script>
    (() => {
        const $  = (sel, root = document) => root.querySelector(sel);
        const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
        const esc = v => String(v ?? '-').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const label = v => (v && typeof v === 'object') ? (v.name ?? v.title ?? '-') : (v ?? '-');

        const rows = $$('#alTable tbody tr');
        const state = { tab: 'Pending', sortCol: null, asc: true };

        /* ---------- Modals ---------- */
        const openModal = id => $('#' + id).classList.add('is-open');
        $$('.al-modal').forEach(modal => modal.addEventListener('click', e => {
            if (e.target === modal || e.target.closest('[data-close]')) modal.classList.remove('is-open');
        }));
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') $$('.al-modal.is-open').forEach(m => m.classList.remove('is-open'));
        });

        /* ---------- Filter (tab + search) ---------- */
        function render() {
            const q = $('#alSearch').value.trim().toLowerCase();
            let n = 0;
            rows.forEach(tr => {
                const show = (state.tab === 'all' || tr.dataset.status === state.tab)
                          && (!q || tr.textContent.toLowerCase().includes(q));
                tr.style.display = show ? '' : 'none';
                if (show) $('.idx', tr).textContent = ++n;
            });
            $('#alEmpty').style.display = n ? 'none' : 'block';
        }

        function setTab(tab) {
            state.tab = tab;
            $$('.al-tab').forEach(b => b.classList.toggle('is-active', b.dataset.tab === tab));
            render();
        }

        $$('.al-tab').forEach(b => b.addEventListener('click', () => setTab(b.dataset.tab)));
        $$('.al-stat').forEach(b => b.addEventListener('click', () => setTab(b.dataset.go)));
        $('#alSearch').addEventListener('input', render);

        /* ---------- Sorting ---------- */
        const cellValue = (tr, col) => {
            const td = tr.children[col];
            return td.dataset.order ? Number(td.dataset.order) : td.textContent.trim().toLowerCase();
        };

        $$('#alTable th[data-col]').forEach(th => th.addEventListener('click', () => {
            const col = Number(th.dataset.col);
            state.asc = state.sortCol === col ? !state.asc : true;
            state.sortCol = col;
            rows.sort((a, b) => {
                const x = cellValue(a, col), y = cellValue(b, col);
                return (x > y ? 1 : x < y ? -1 : 0) * (state.asc ? 1 : -1);
            }).forEach(tr => tr.parentNode.appendChild(tr));
            render();
        }));

        /* ---------- Approve / Reject ---------- */
        const STATUS_UI = {
            Approved: {
                cls: 'is-approved', icon: 'fa-check-circle', title: 'Approve Login Request', verb: 'approve',
                note: 'This will create/activate a user account and send the password to their phone number via SMS.',
                label: 'Remarks / Approval Note (Optional)',
                placeholder: 'Enter remarks or notes for approval...',
                button: 'Approve Request & Create Account',
            },
            Rejected: {
                cls: 'is-rejected', icon: 'fa-times-circle', title: 'Reject Login Request', verb: 'reject',
                note: 'The user will not be able to log in until the request is approved.',
                label: 'Remarks / Rejection Reason (Optional)',
                placeholder: 'Enter the reason for rejection...',
                button: 'Reject Request',
            },
        };

        $$('.al-icon.approve, .al-icon.reject').forEach(btn => btn.addEventListener('click', () => {
            const ui = STATUS_UI[btn.dataset.status];

            $('#statusForm').action = btn.dataset.url;
            $('#stStatus').value = btn.dataset.status;
            $('#stHead').className = 'al-dialog-head ' + ui.cls;
            $('#stIcon').className = 'fas ' + ui.icon;
            $('#stTitle').textContent = ui.title;
            $('#stText').innerHTML = `Are you sure you want to ${ui.verb} the login request for <strong>${esc(btn.dataset.name)}</strong>?`;
            $('#stNote').innerHTML = `<strong>Note:</strong> ${esc(ui.note)}`;
            $('#stLabel').textContent = ui.label;
            $('#stRemarks').placeholder = ui.placeholder;
            $('#stRemarks').value = '';

            const submit = $('#stBtn');
            submit.className = 'al-btn ' + ui.cls;
            submit.textContent = ui.button;

            openModal('statusModal');
        }));

        /* ---------- Property & owner detail ---------- */
        const detailHtml = p => {
            const owners = (p.owners || []).map(o => `
                <tr><td>${esc(o.name)}</td><td>${esc(o.father_name)}</td><td>${esc(o.cnic)}</td><td>${esc(o.address)}</td></tr>`).join('');
            return `
                <div class="al-scroll">
                    <table class="al-detail">
                        <tr><th>Code</th><td>${esc(p.code)}</td><th>Plot No</th><td>${esc(p.plot_no)}</td></tr>
                        <tr><th>Category</th><td>${esc(p.category)}</td><th>Size</th><td>${esc(p.size)}</td></tr>
                        <tr><th>Sector</th><td>${esc(label(p.sector))}</td><th>Block</th><td>${esc(label(p.block))}</td></tr>
                        <tr><th>Sub Block</th><td colspan="3">${esc(label(p.subBlock))}</td></tr>
                    </table>
                </div>
                <h6 class="al-subtitle">Current Owners</h6>
                <div class="al-scroll">
                    <table class="al-detail">
                        <thead><tr><th>Name</th><th>Father/Husband</th><th>CNIC</th><th>Address</th></tr></thead>
                        <tbody>${owners || '<tr><td colspan="4">No owners</td></tr>'}</tbody>
                    </table>
                </div>`;
        };

        $$('.al-icon.view').forEach(btn => btn.addEventListener('click', async () => {
            const body = $('#vBody');
            body.textContent = 'Loading...';
            openModal('viewModal');
            try {
                const url = `{{ route('fd.getPropertyDetails') }}?cnic=${encodeURIComponent(btn.dataset.cnic)}`;
                const res = await fetch(url, { headers: { Accept: 'application/json' } });
                const data = await res.json();
                body.innerHTML = data.success
                    ? detailHtml(data.property)
                    : '<p style="color:#888">Is CNIC ka koi property record nahi mila.</p>';
            } catch {
                body.innerHTML = '<p style="color:#cd444a">Details load nahi ho sakin.</p>';
            }
        }));

        render();
    })();
    </script>
</x-app-layout>
