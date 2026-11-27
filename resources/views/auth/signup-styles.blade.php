<style>
[hidden] { display:none!important; }
.signup-dialog { border:0; padding:0; border-radius:16px; max-width:460px; width:calc(100% - 32px); margin:auto; color:#243c52; box-shadow:0 18px 70px rgba(12,35,55,.22); }
.signup-dialog::backdrop { background:rgba(12,31,50,.6); }
.signup-dialog-content { padding:28px; }
.signup-dialog h2 { font-size:23px; margin:0 0 12px; font-weight:700; color:#2e7d32; }
.signup-dialog label { display:block; font-size:13px; font-weight:600; margin-bottom:8px; }
.signup-help,.signup-message { font-size:13px; line-height:1.7; margin:12px 0; overflow-wrap:anywhere; }
.signup-dialog-actions { display:flex; justify-content:space-between; gap:16px; margin-top:16px; }
.signup-text-button { color:#2e7d32; background:transparent; border:0; cursor:pointer; padding:10px 0; font-size:13px; }
.signup-error { font-size:13px; color:#b42318; margin:12px 0; }
.signup-dialog .modern-input { width:100%; border:1px solid #d3dfe9; border-radius:9px; min-height:44px; padding:10px 12px; margin-bottom:14px; }
.signup-dialog .btn-register-submit { width:100%; min-height:44px; padding:11px 14px; border:0; border-radius:9px; background:linear-gradient(100deg,#43a047,#2e7d32); color:#fff; font-size:14px; font-weight:600; cursor:pointer; }
.signup-dialog button:disabled,#propertySignup button:disabled { opacity:.6; cursor:wait; }
@media(max-width:480px) { .signup-dialog-content { padding:22px; } }

.signup-otp-fieldset { border:0; padding:0; margin:16px 0; min-width:0; }
.signup-otp-fieldset legend { font-size:13px; font-weight:600; padding:0; margin-bottom:10px; }
.signup-otp-boxes { display:grid; grid-template-columns:repeat(6,minmax(0,1fr)); gap:9px; }
.signup-dialog .signup-otp-digit { width:100%; min-width:0; height:52px; padding:4px; border:1.5px solid #cfe4cf; border-radius:10px; background:#fcfefb; color:#275f2d; text-align:center; font-family:inherit; font-size:24px; font-weight:700; }
.signup-dialog .signup-otp-digit:focus { outline:0; border-color:#388e3c; box-shadow:0 0 0 3px rgba(56,142,60,.12); }
@media(max-width:380px) { .signup-otp-boxes { gap:6px; }.signup-dialog .signup-otp-digit { height:46px; font-size:21px; } }
</style>
