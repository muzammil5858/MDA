<link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
<style>
.auth-portal { --auth-green:#2e7d32; --auth-dark:#205d27; --auth-muted:#6fa774; min-height:100svh; background:#f4f9f3; color:#275c2e; display:flex; flex-direction:column; align-items:center; padding:48px 20px 30px; font-family:inherit; }
.auth-portal *, .auth-portal *::before,.auth-portal *::after { box-sizing:border-box; }
.auth-brand { text-align:center; margin-bottom:28px; }
.auth-brand-logo { width:112px; height:112px; padding:9px; border-radius:50%; background:#fff; box-shadow:0 3px 12px rgba(36,100,42,.12); display:block; margin:0 auto 17px; }
.auth-brand-logo img { width:100%; height:100%; object-fit:contain; }
.auth-brand-name { font-size:36px; line-height:1.2; font-weight:800; letter-spacing:-.8px; margin:0 0 7px; color:#205c24; }
.auth-brand-subtitle { font-size:16px; line-height:1.5; font-weight:600; color:#58a25b; margin:0; }
.auth-card { width:100%; max-width:460px; background:#fff; border:1px solid #edf2ec; border-radius:24px; padding:28px; box-shadow:0 7px 13px rgba(38,100,43,.10),0 2px 4px rgba(38,100,43,.04); }
.auth-card h1 { color:#265f2c; font-size:24px; line-height:1.35; font-weight:750; margin:0 0 5px; }
.auth-description { color:#78a77b; font-size:15px; line-height:1.6; margin:0 0 25px; }
.auth-authorized { border:1px solid #cde4ce; border-radius:12px; padding:12px 13px; background:#e9f5e8; margin-bottom:17px; }
.auth-authorized strong { display:flex; align-items:center; gap:9px; color:#35783b; font-size:13px; font-weight:700; }
.auth-authorized i { color:#327c37; font-size:18px; }
.auth-authorized p { color:#7ba67b; font-size:10px; line-height:1.6; margin:6px 0 0; }
.auth-signin-intro { border-top:1px solid #eef1ed; padding-top:16px; font-size:12px; color:#81ad83; line-height:1.6; margin:0 0 22px; }
.auth-card .field-group { margin-bottom:18px; }
.auth-card .modern-label { display:flex; align-items:center; gap:8px; font-size:14px; color:#387a40; font-weight:600; margin:0 0 9px; }
.auth-card .modern-label i { font-size:17px; font-weight:400; }
.auth-input { position:relative; }
.auth-input > i { position:absolute; left:15px; top:50%; transform:translateY(-50%); color:#64aa6b; pointer-events:none; font-size:19px; }
.auth-card .modern-input { display:block; width:100%; min-width:0; height:58px; border:1.5px solid #cfe4cf; border-radius:13px; background:#fcfefb; color:#2f6636; padding:14px 15px; outline:0; font-size:16px; font-family:inherit; transition:border-color .15s,box-shadow .15s; }
.auth-card .auth-input .modern-input { padding-left:45px; }
.auth-card .modern-input::placeholder { color:#a1a7a0; opacity:1; }
.auth-card .modern-input:focus { border-color:#67a86d; box-shadow:0 0 0 3px rgba(65,145,71,.1); }
.auth-card .modern-input[readonly] { background:#f1f7ef; }
.auth-password-input { padding-right:47px!important; }
.auth-password-toggle { position:absolute; right:10px; top:50%; transform:translateY(-50%); display:flex; align-items:center; justify-content:center; width:36px; height:36px; border:0; background:transparent; color:#8c978b; cursor:pointer; border-radius:8px; }
.auth-password-toggle:focus-visible,.auth-link:focus-visible { outline:2px solid #3d8d45; outline-offset:3px; }
.auth-password-toggle i { font-size:18px; }
.auth-options { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin:18px 0 22px; font-size:13px; color:#7b817a; }
.auth-remember { display:flex; gap:8px; align-items:center; cursor:pointer; }
.auth-remember input { accent-color:#38883f; width:18px; height:18px; border-radius:4px; }
.auth-link { color:#398841; text-decoration:none; font-weight:600; }
.auth-link:hover { color:#235f2b; text-decoration:underline; }
.auth-primary,.auth-card .btn-register-submit { border:0; background:linear-gradient(100deg,#43a047,#2e7d32); color:white; border-radius:13px; width:100%; min-height:56px; display:flex; align-items:center; justify-content:center; gap:13px; font-size:17px; font-weight:700; padding:13px 18px; cursor:pointer; font-family:inherit; }
.auth-primary:hover,.auth-card .btn-register-submit:hover { background:linear-gradient(100deg,#388e3c,#256a2a); }
.auth-primary:focus-visible,.auth-card .btn-register-submit:focus-visible { outline:3px solid #a1cba4; outline-offset:3px; }
.auth-primary:disabled { opacity:.6; cursor:wait; }
.auth-divider { display:flex; align-items:center; gap:12px; color:#a1c5a2; font-size:12px; margin:25px 0 13px; }
.auth-divider::before,.auth-divider::after { content:""; flex:1; height:1px; background:#edf2eb; }
.auth-register-copy { font-size:12px; line-height:1.7; text-align:center; color:#8a9187; margin:0 0 3px; }
.auth-register-link { display:block; text-align:center; color:#2d7034; font-size:14px; font-weight:700; text-decoration:underline; }
.auth-footer { text-align:center; margin-top:25px; color:#accdaf; font-size:12px; line-height:1.8; }
.auth-footer p { margin:0; }
.auth-footer small { color:#c4dcc5; font-size:11px; }
.auth-feedback { padding:11px 13px; border-radius:10px; font-size:13px; line-height:1.6; margin-bottom:18px; background:#edf6eb; color:#39783e; overflow-wrap:anywhere; }
.auth-feedback--error { color:#a42f2f; background:#fff2ef; border:1px solid #f2d5cf; }
.auth-feedback ul { margin:0; padding-left:17px; }
.auth-captcha { display:grid; grid-template-columns:minmax(0,1fr) 110px 30px; gap:8px; align-items:center; }
.auth-captcha .modern-input { height:44px; font-size:14px; padding:10px 12px; }
.auth-captcha img { display:block; width:110px; max-width:100%; height:40px; object-fit:contain; border-radius:6px; background:#f3f7f0; }
.auth-captcha-refresh { border:0; color:#62a169; background:transparent; padding:6px; cursor:pointer; }
.auth-security-label { color:#87a889!important; font-size:12px!important; font-weight:500!important; }
.auth-signup-links { margin-top:20px; text-align:center; font-size:13px; color:#87a086; }
.auth-card .signup-message:empty { display:none; }
.auth-card .signup-message { color:#528b57; margin:15px 0 0; }
@media(max-width:520px) {
 .auth-portal { padding:34px 18px 27px; }
 .auth-brand { margin-bottom:25px; }
 .auth-brand-logo { width:106px; height:106px; margin-bottom:16px; }
 .auth-brand-name { font-size:34px; }
 .auth-brand-subtitle { font-size:15px; }
 .auth-card { padding:25px 23px; border-radius:22px; }
 .auth-card h1 { font-size:23px; }
 .auth-captcha { grid-template-columns:minmax(0,1fr) 94px 26px; gap:6px; }
 .auth-captcha img { width:94px; }
}
@media(max-width:350px) { .auth-portal { padding-left:12px; padding-right:12px; }.auth-card { padding:21px 17px; }.auth-brand-subtitle{font-size:13px;}.auth-options{font-size:12px;} }

.auth-portal--signin { padding-top:24px; padding-bottom:18px; }
.auth-portal--signin .auth-brand { margin-bottom:16px; }
.auth-portal--signin .auth-brand-logo { margin-bottom:10px; }
.auth-portal--signin .auth-brand-name { margin-bottom:4px; }
.auth-portal--signin .auth-card { padding:20px 25px; }
.auth-portal--signin .auth-authorized { padding:8px 12px; margin-bottom:10px; }
.auth-portal--signin .auth-authorized p { margin-top:4px; }
.auth-portal--signin .auth-signin-intro { padding-top:10px; margin-bottom:14px; }
.auth-portal--signin .field-group { margin-bottom:12px; }
.auth-portal--signin .modern-label { margin-bottom:6px; }
.auth-portal--signin .modern-input { height:46px; padding-top:9px; padding-bottom:9px; }
.auth-portal--signin .auth-captcha .modern-input { height:40px; padding-top:7px; padding-bottom:7px; }
.auth-portal--signin .auth-options { margin:12px 0 14px; }
.auth-portal--signin .auth-primary { min-height:46px; padding-top:9px; padding-bottom:9px; }
.auth-portal--signin .auth-divider { margin:16px 0 8px; }
.auth-portal--signin .auth-footer { margin-top:14px; }
@media(max-width:520px) {
 .auth-portal--signin { padding-top:18px; padding-bottom:16px; }
 .auth-portal--signin .auth-card { padding:18px 22px; }
}

.auth-access-status { border-top:1px solid #edf2eb; padding-top:22px; margin-top:24px; }
.auth-access-status h2 { font-size:19px; color:#275e2b; font-weight:700; margin:0; }
.auth-access-icon { width:74px; height:74px; border-radius:50%; display:flex; justify-content:center; align-items:center; font-size:36px; color:#f58b00; background:#fff3df; margin:26px auto 16px; }
.auth-access-status h3 { color:#d76b08; font-size:21px; text-align:center; font-weight:700; margin:0 0 10px; }
.auth-access-status p { font-size:15px; color:#7d8179; line-height:1.6; text-align:center; margin:0 0 20px; }
.auth-access-button { display:flex; justify-content:center; align-items:center; gap:10px; border:0; border-radius:12px; padding:15px 12px; min-height:54px; width:100%; background:linear-gradient(100deg,#ff9800,#f28500); color:white; font-size:17px; font-weight:700; cursor:pointer; }
.auth-access-button:hover { background:#ec8200; }
.auth-admin-note,.auth-review-note { display:flex; gap:10px; align-items:center; border-radius:10px; line-height:1.5; padding:12px; font-size:13px; }
.auth-admin-note { color:#81857e; background:#f5f6f4; margin-top:12px; }
.auth-review-note { color:#cb6915; background:#fff3df; margin:8px 0 16px; }
.auth-admin-note i,.auth-review-note i { flex:none; }
.auth-access-modal-header { display:flex; align-items:center; justify-content:space-between; gap:12px; border-bottom:1px solid #edf2eb; padding-bottom:12px; margin-bottom:14px; }
.auth-access-modal-header h2 { font-size:23px; margin:0; display:flex; align-items:center; gap:10px; }
.auth-modal-close { border:0; background:transparent; color:#646b60; font-size:29px; cursor:pointer; line-height:1; padding:4px; }
.auth-cnic-banner { display:flex; align-items:center; gap:12px; padding:14px 15px; border:1px solid #cfe3ce; border-radius:12px; background:#eaf5e8; color:#3c7e40; font-size:15px; margin:17px 0; }
.auth-access-dialog .field-group { margin-bottom:17px; }
.auth-access-dialog .auth-input .modern-input { padding-left:43px; margin:0; height:53px; border-color:#dbe3d8; background:#fcfefb; font-family:inherit; }
.auth-access-dialog .auth-input > i { color:#8c9988; font-size:17px; }
.auth-access-dialog .btn-register-submit { display:flex; justify-content:center; align-items:center; gap:10px; min-height:54px; font-size:17px; border-radius:12px; }
#signupAccessStatus[data-state="pending"] .auth-access-icon { color:#438a49; background:#edf6ea; }
#signupAccessStatus[data-state="pending"] h3 { color:#37783e; }
@media(max-width:520px) {
 .auth-access-dialog { width:100%; max-width:100%; max-height:94svh; margin:auto 0 0; border-radius:24px 24px 0 0; }
 .auth-access-modal-header h2 { font-size:22px; }
 .auth-cnic-banner { font-size:14px; }
}
</style>
