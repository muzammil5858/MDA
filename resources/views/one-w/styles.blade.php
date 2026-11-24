<style>
.one-window-page { background:#f3f6fa; color:#23364b; }
.one-window-page *, .one-window-page *::before, .one-window-page *::after { box-sizing:border-box; }


.one-window-page .content-wrapper { min-width:0; background:#f3f6fa; }
.one-window-page .content { padding:0!important; }
.one-window-page .wrapper { overflow-x:clip; }
.one-window-page .container { width:100%; max-width:1260px; padding:24px; margin:0 auto; }
.ow-shell { width:100%; max-width:1260px; padding:28px 24px 40px; margin:0 auto; }
.ow-shell h1,.ow-shell h2,.ow-shell h3,.ow-shell p { margin-top:0; }
.ow-shell h1 { font-size:clamp(22px,3vw,30px); font-weight:700; margin-bottom:8px; color:#17314d; }
.one-window-page .ow-card h2 { font-size:18px; font-weight:700; margin-bottom:0; }
.ow-muted { color:#64768b; font-size:13px; line-height:1.6; }
.ow-toolbar { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:22px; }
.ow-actions { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
.ow-button { display:inline-flex; align-items:center; justify-content:center; min-height:38px; padding:8px 15px; border:1px solid #d5dfeb; border-radius:9px; background:#fff; color:#224362; font-size:13px; font-weight:600; text-decoration:none; line-height:1.3; cursor:pointer; white-space:nowrap; }
.ow-button:hover { background:#edf3f9; color:#17314d; text-decoration:none; }
.ow-button:focus-visible { outline:3px solid #7ab2d1; outline-offset:3px; }
.ow-button--primary { background:#054468; color:#fff; border-color:#054468; }
.ow-button--primary:hover { background:#03334f; color:#fff; }
.one-window-page .btn-primary { background-color:#054468; border-color:#054468; color:#fff; }
.one-window-page .btn-primary:hover,.one-window-page .btn-primary:focus,.one-window-page .btn-primary:active { background-color:#03334f; border-color:#03334f; color:#fff; }
.one-window-page .btn-primary:focus { box-shadow:0 0 0 3px rgba(5,68,104,.2); }

.ow-card { background:#fff; border:1px solid #e0e7ef; border-radius:14px; box-shadow:0 3px 14px rgba(28,49,75,.035); margin-bottom:20px; min-width:0; overflow:hidden; }
.ow-card-head { padding:18px 22px; border-bottom:1px solid #e8edf3; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; }
.ow-card-body { padding:22px; min-width:0; }
.ow-property-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)) minmax(0,1.5fr); gap:18px; padding:22px; margin:0; }
.ow-property-grid dt,.ow-meta dt { color:#718196; font-size:12px; font-weight:500; margin:0 0 6px; }
.ow-property-grid dd,.ow-meta dd { color:#213b55; font-size:14px; font-weight:600; margin:0; overflow-wrap:anywhere; }
.ow-status { display:inline-flex; align-items:center; gap:6px; background:#e9f2f9; color:#054468; padding:5px 10px; border-radius:30px; font-size:12px; font-weight:600; line-height:1.5; overflow-wrap:anywhere; }
.ow-status[data-status="rejected"],.ow-status[data-status="cancelled"] { color:#a43d3d; background:#fceeee; }
.ow-status[data-status="on hold"],.ow-status[data-status="returned"] { color:#925e16; background:#fff4df; }
.ow-status::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; flex:none; }
.ow-request-type { font-size:18px; line-height:1.5; font-weight:600; color:#1c3650; overflow-wrap:anywhere; }
.ow-urdu { display:block; font-size:16px; font-weight:400; color:#64768b; margin-top:6px; text-align:start; }
.ow-detail-grid { display:grid; grid-template-columns:minmax(0,1.65fr) minmax(260px,1fr); gap:20px; align-items:start; }
.ow-meta { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:20px; margin:20px 0 0; }
.ow-remarks { white-space:pre-wrap; overflow-wrap:anywhere; line-height:1.8; color:#3d5269; margin:0; font-size:14px; }
.ow-owner-row { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:16px; padding:16px 22px; border-bottom:1px solid #e8edf3; font-size:14px; }
.ow-owner-row:last-child { border-bottom:0; }
.ow-owner-row > span { overflow-wrap:anywhere; min-width:0; }
.ow-owner-row--head { color:#6c7e91; background:#f8fafc; font-size:12px; font-weight:600; }
.ow-search-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)) auto; gap:14px; align-items:end; }
.ow-search-grid label { display:block; color:#5c7187; font-size:12px; margin-bottom:7px; }
.one-window-page .form-control { border:1px solid #d5dfeb; border-radius:8px; min-height:40px; font-size:14px; color:#233e58; }
.one-window-page .form-control:focus { border-color:#054468; box-shadow:0 0 0 3px rgba(5,68,104,.1); }
.ow-request-option { display:grid; grid-template-columns:18px minmax(0,1fr) minmax(0,1fr); gap:14px; align-items:center; border:1px solid #e1e8f0; border-radius:10px; padding:16px; margin-bottom:10px; cursor:pointer; font-size:14px; color:#28435d; }
.ow-request-option:has(input:checked) { background:#eef5fa; border-color:#054468; }
.ow-request-option input { accent-color:#054468; margin:0!important; }
.ow-option-urdu { text-align:right; font-size:16px; }
.ow-table { width:100%; border-collapse:collapse; table-layout:fixed; font-size:13px; }
.ow-table th { background:#f8fafc; color:#687b90; font-weight:600; font-size:11px; text-align:left; padding:15px 14px; border-bottom:1px solid #e5ecf3; }
.ow-table td { padding:18px 14px; border-bottom:1px solid #eaf0f5; vertical-align:middle; overflow-wrap:anywhere; color:#344c65; }
.ow-table tr:last-child td { border-bottom:0; }
.ow-table td strong { color:#213c57; }
.ow-table .ow-cell-muted { display:block; font-size:11px; color:#748499; margin-top:5px; }
.ow-table .ow-type-urdu { display:block; text-align:left; color:#65788e; margin-top:5px; }
.ow-table .ow-actions { gap:6px; }
.ow-table .ow-button { padding:7px 10px; min-height:34px; font-size:12px; }
.ow-table th:nth-child(1) { width:7%; }.ow-table th:nth-child(2){width:17%;}.ow-table th:nth-child(3){width:10%;}.ow-table th:nth-child(4){width:23%;}.ow-table th:nth-child(5){width:13%;}.ow-table th:nth-child(6){width:15%;}.ow-table th:nth-child(7){width:15%;}
.ow-empty { text-align:center; padding:30px!important; color:#6a7b8e; }
.ow-pagination { margin:18px 0; max-width:100%; overflow-x:auto; }
.ow-timeline { list-style:none; padding:0; margin:0; }
.ow-step { position:relative; padding:0 0 28px 48px; }
.ow-step:last-child { padding-bottom:0; }
.ow-step:not(:last-child)::after { content:""; position:absolute; left:15px; top:34px; bottom:5px; width:2px; background:#e4eaf1; }
.ow-step-marker { position:absolute; top:0; left:0; width:32px; height:32px; border:2px solid #dce5ef; background:#fff; border-radius:50%; display:flex; justify-content:center; align-items:center; font-size:12px; font-weight:700; color:#8090a2; }
.ow-step.is-previous .ow-step-marker { color:#054468; background:#e9f2f9; border-color:#c8dfee; }
.ow-step.is-current .ow-step-marker { color:#fff; background:#054468; border-color:#054468; box-shadow:0 0 0 5px #edf4fa; }
.ow-step h3 { font-size:15px; font-weight:700; color:#263f58; margin:0 0 5px; }
.ow-step.is-current h3 { color:#054468; }
.ow-step p { color:#718196; font-size:13px; line-height:1.7; margin:7px 0 0; }
.ow-step-heading { display:flex; flex-wrap:wrap; gap:8px 12px; justify-content:space-between; align-items:start; }
.ow-step-label { color:#7a8c9f; font-size:11px; white-space:nowrap; }
.ow-step.is-current .ow-step-label { color:#054468; font-weight:700; }
.ow-branches { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:10px; margin-top:14px; }
.ow-branch { padding:12px; background:#f7f9fc; border:1px solid #e6edf4; border-radius:9px; min-width:0; }
.ow-branch strong { font-size:12px; color:#3d5670; }.ow-branch p { font-size:12px; margin-top:5px; }
.ow-current-stage { background:#054468; color:#fff; border:0; }
.one-window-page .ow-current-stage h2 { color:#fff; font-size:22px; margin:12px 0 8px; overflow-wrap:anywhere; }
.ow-current-stage .ow-muted { color:#b9cedd; }
.ow-current-stage .ow-status { background:rgba(255,255,255,.13); color:#e4f1fa; }
.ow-page-note { padding:0 2px; font-size:12px; color:#7d8b9c; line-height:1.6; }
.ow-results-table th:nth-child(n) { width:18%; }
.ow-results-table th:last-child { width:28%; }
@media(max-width:1024px) {
 .ow-search-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
 .ow-search-grid > div:nth-child(3) { grid-column:1/-1; }
 .ow-search-grid > div:nth-child(4) { grid-column:1; grid-row:3; }
 .ow-search-grid > button { grid-column:2; grid-row:3; align-self:end; }

 .ow-table,.ow-table tbody,.ow-table tr,.ow-table td { display:block; width:100%; }
 .ow-table thead { display:none; }
 .ow-table tbody { padding:14px; }
 .ow-table tr { border:1px solid #e2e9f1; border-radius:10px; margin-bottom:14px; display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); padding:8px; }
 .ow-table tr:last-child { border-bottom:1px solid #e2e9f1; margin-bottom:0; }
 .ow-table td { padding:10px; border:0; min-width:0; }
 .ow-table td::before { content:attr(data-label); display:block; color:#7b8a9b; font-size:11px; font-weight:500; margin-bottom:6px; }
 .ow-table td.ow-cell-type,.ow-table td.ow-cell-actions { grid-column:1/-1; }
 .ow-table .ow-empty { grid-column:1/-1; }
 .ow-detail-grid { grid-template-columns:minmax(0,1fr); }
 .ow-detail-grid > aside { order:-1; }
 .ow-property-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
}
@media(max-width:600px) {
 .ow-shell,.one-window-page .container { padding:18px 12px 28px; }
 .ow-card-head,.ow-card-body { padding:16px; }
 .ow-property-grid { grid-template-columns:repeat(2,minmax(0,1fr)); padding:16px; gap:18px 12px; }
 .ow-property-grid > div:last-child { grid-column:1/-1; }
 .ow-owner-row { padding:14px 16px; gap:10px; font-size:12px; }
 .ow-meta { gap:16px 12px; }
 .ow-branches { grid-template-columns:minmax(0,1fr); }
 .ow-step { padding-left:43px; }
 .ow-toolbar { align-items:flex-start; margin-bottom:18px; }
 .ow-table tbody { padding:10px; }
 .one-window-page .main-header { max-width:100%; }
}
</style>
