<style>
body:has(.user-portal-nav) { background:#f3f9f4; }
body:has(.user-portal-nav) .ow-button--primary,body:has(.user-portal-nav) .ow-application-title { background:linear-gradient(110deg,#19672b,#489d48);color:white;border-color:#28823a; }
.portal-welcome { background:linear-gradient(110deg,#075d1c,#29903c);color:#fff;padding:30px;border-radius:0 0 28px 28px; }.portal-welcome img{width:76px;float:right}.portal-welcome h1{font-size:32px;font-weight:800}.portal-welcome h2{font-size:19px;color:white}
.portal-stats,.portal-services{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:20px 0}.portal-stats>div,.portal-services>a{background:white;padding:20px 8px;border-radius:20px;text-align:center;box-shadow:0 3px 9px #1c66251a;color:#226b30}.portal-stats strong,.portal-stats span,.portal-services i{display:block}.portal-stats strong{font-size:26px}.portal-services i{font-size:26px;margin-bottom:14px}.user-portal-nav{display:none}
@media(min-width:0px){
body:has(.user-portal-nav) .main-sidebar,body:has(.user-portal-nav) .main-header,body:has(.user-portal-nav) .main-footer{display:none!important}
body:has(.user-portal-nav) .content-wrapper{margin-left:0!important;padding:0 0 85px!important;background:#f3f9f4}
body:has(.user-portal-nav) .ow-shell{padding:16px 10px;margin:0;max-width:100%}
body:has(.user-portal-nav) .ow-card{border-radius:22px;border-color:#e0eee2;box-shadow:0 4px 10px #235b2010}
body:has(.user-portal-nav) .ow-card-head{padding:18px;color:#226b30}body:has(.user-portal-nav) .ow-toolbar{flex-wrap:wrap}body:has(.user-portal-nav) .ow-toolbar h1{font-size:25px;color:#18612a}
body:has(.user-portal-nav) .ow-form-grid,body:has(.user-portal-nav) .ow-property-grid,body:has(.user-portal-nav) .ow-person-fields,body:has(.user-portal-nav) .ow-owned-grid{grid-template-columns:1fr}
body:has(.user-portal-nav) .form-control{min-height:48px;border-radius:12px;background:#f6faf6;border-color:#d4e8d6}
.user-portal-nav{display:flex;position:fixed;bottom:0;left:0;right:0;z-index:1035;justify-content:space-around;background:white;border-top:1px solid #d8e9d9;padding:12px 0 calc(12px + env(safe-area-inset-bottom))}.user-portal-nav a{text-align:center;color:#28753a;font-size:12px}.user-portal-nav i{display:block;font-size:23px;margin-bottom:5px}
}
</style><nav class="user-portal-nav" aria-label="User navigation"><a href="{{ route('one-w.home') }}"><i class="fas fa-home"></i>Home</a><a href="{{ route('one-w.requests') }}"><i class="fas fa-th-large"></i>Services</a><a href="{{ route('one-w.requests') }}"><i class="far fa-bell"></i>Alerts</a><a href="{{ route('one-w.profile') }}"><i class="far fa-user"></i>Profile</a></nav>

<style>
body:has(.user-portal-nav){background:#e5eefb!important; min-height:100vh;padding:24px 12px;}
body:has(.user-portal-nav)>.wrapper{position:relative;width:390px;max-width:100%;height:calc(100dvh - 48px);min-height:560px;margin:0 auto;background:#f3f9f4;border:10px solid #10151f;border-radius:48px;box-shadow:0 24px 65px #14213d40,0 0 0 2px #364152;overflow:hidden;display:flex;flex-direction:column;}
body:has(.user-portal-nav) .content-wrapper{flex:1;min-height:0!important;overflow:auto;width:100%;padding:0 0 16px!important;}
body:has(.user-portal-nav) .content{padding:0!important;}
body:has(.user-portal-nav) .ow-shell{width:100%;padding:16px 12px;margin:0;}
body:has(.user-portal-nav) .ow-detail-grid,body:has(.user-portal-nav) .ow-person-layout,body:has(.user-portal-nav) .ow-form-grid,body:has(.user-portal-nav) .ow-property-grid,body:has(.user-portal-nav) .ow-owned-grid{display:grid;grid-template-columns:1fr!important;}
body:has(.user-portal-nav) .ow-toolbar{display:flex;gap:12px;flex-wrap:wrap;}
body:has(.user-portal-nav) .ow-table,body:has(.user-portal-nav) .ow-table tbody,body:has(.user-portal-nav) .ow-table tr,body:has(.user-portal-nav) .ow-table td{display:block;width:100%;}
body:has(.user-portal-nav) .ow-table thead{display:none;}
body:has(.user-portal-nav) .ow-table td{padding:9px 16px;white-space:normal;overflow-wrap:anywhere;}
body:has(.user-portal-nav) .ow-table td[data-label]::before{content:attr(data-label);display:block;font-size:12px;color:#73967a;}
body:has(.user-portal-nav) .ow-table tr{border-bottom:8px solid #f3f9f4;padding:12px 0;}
body:has(.user-portal-nav) .user-portal-nav{position:static;flex-shrink:0; width:100%;padding:12px 0 20px;}
.device-status{display:flex;align-items:center;justify-content:space-between;padding:14px 20px 10px;color:#153e22;font-size:12px;font-weight:700;flex-shrink:0;position:relative;}
.device-status::after{content:'';position:absolute;width:110px;height:24px;left:50%;transform:translateX(-50%);top:8px;background:#10151f;border-radius:20px;}
.device-home-indicator{height:4px;width:110px;background:#9aa6a0;border-radius:6px;position:absolute;bottom:5px;left:50%;transform:translateX(-50%);}
body:has(.user-portal-nav) .ow-application-title h1{font-size:21px;}
body:has(.user-portal-nav) .ow-application-title h2{font-size:19px;}
body:has(.user-portal-nav) .ow-owned-record dd{overflow-wrap:anywhere;}
@media(max-width:430px){body:has(.user-portal-nav){padding:0;}body:has(.user-portal-nav)>.wrapper{height:100dvh;min-height:0;border:0;border-radius:0;box-shadow:none;width:100%;}.device-status::after{display:none;}}
</style>
<script>
document.addEventListener('DOMContentLoaded',()=>{
const wrapper=document.querySelector('body > .wrapper');
if(!wrapper)return;
const status=document.createElement('div');status.className='device-status';status.innerHTML='<span id="deviceClock"></span><span>▮▮▮ Wi-Fi ▰</span>';wrapper.prepend(status);
const update=()=>{document.getElementById('deviceClock').textContent=new Date().toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});};update();setInterval(update,60000);
wrapper.append(document.querySelector('.user-portal-nav'));
const indicator=document.createElement('div');indicator.className='device-home-indicator';wrapper.append(indicator);
});
</script>

<style>
.mda-reference-home{background:#f3f9f4;color:#005b17;font-family:'Source Sans Pro',Arial,sans-serif;padding-bottom:32px;}
.mda-home-banner{height:198px;position:relative;overflow:hidden;background:#164c25;}.mda-home-banner>img{width:100%;height:100%;object-fit:cover;object-position:center 52%;filter:brightness(.73)}.mda-home-banner>div{position:absolute;left:20px;bottom:27px;color:white}.mda-home-banner h2{font-size:25px;font-weight:700;margin:0 0 4px}.mda-home-banner p{font-size:16px;color:#9dd5a7;margin:0}.mda-banner-dot{position:absolute;width:24px;height:8px;bottom:15px;left:calc(50% - 12px);border-radius:10px;background:#00c643}
.mda-home-welcome{background:#005f13;position:relative;padding:75px 20px 20px;color:white;min-height:247px}.mda-home-welcome h1{font-size:44px;line-height:1;margin:0 0 7px;font-weight:800;letter-spacing:2px;color:white}.mda-home-welcome h2{font-size:29px;letter-spacing:3px;font-weight:700;color:white;margin:0}.mda-authority{font-size:14px;letter-spacing:2px;color:#97cf9f;margin:0}.mda-brand-line{display:block;width:60px;height:2px;background:#1dba4b;margin:10px 0}.mda-home-welcome h3{font-size:17px;letter-spacing:1.5px;font-weight:700;color:white;margin:0 0 3px}.mda-home-cnic{color:#9ccea4;font-size:13px;letter-spacing:1px;margin:0}
.mda-logo-rings{position:absolute;right:15px;top:14px;width:85px;height:85px;border:1px solid #53a76b;border-radius:50%;padding:6px;box-shadow:0 0 0 5px #ffffff0a,0 0 0 10px #ffffff05}.mda-logo-rings img{width:100%;height:100%;object-fit:contain;background:white;border-radius:50%;padding:3px;border:2px solid #bfe5c9}
.mda-home-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin:-20px 20px 25px;position:relative}.mda-home-stats>div{background:white;border-radius:13px;text-align:center;padding:14px 4px 12px;box-shadow:0 2px 4px #235b2024}.mda-home-stats strong{font-size:23px;display:block;line-height:1.35}.mda-home-stats span{display:block;font-size:12px;color:#78b887;margin-top:4px}
.mda-home-tiles{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;padding:0 16px}.mda-home-tile{display:flex;align-items:center;flex-direction:column;justify-content:flex-start;text-align:center;gap:8px;min-height:100px;padding:16px 5px 13px;border:1px solid #e5f1e7;border-radius:14px;background:#fff;box-shadow:0 3px 5px #1b6a2520;color:#005b17;font-size:12px;font-weight:600;line-height:1.4;cursor:pointer}.mda-home-tile:hover{color:#005b17;text-decoration:none;background:#fbfffb}.mda-tile-icon{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;background:#e5f6e9;color:#45ae62;font-size:22px}.mda-home-tile:nth-child(1) .mda-tile-icon,.mda-home-tile:nth-child(3) .mda-tile-icon{color:#008c2c}.mda-home-tile:nth-child(6) .mda-tile-icon,.mda-home-tile:nth-child(9) .mda-tile-icon,.mda-home-tile:nth-child(10) .mda-tile-icon{color:#84cd96}
body:has(.mda-reference-home) .content-wrapper{padding-bottom:0!important}body:has(.mda-reference-home) .device-status{background:#005f13;color:white}body:has(.mda-reference-home) .device-status::after{background:#005f13}
body:has(.mda-reference-home) .user-portal-nav a{color:#98d0a5}body:has(.mda-reference-home) .user-portal-nav a:first-child{color:#005b17;font-weight:700}
</style>
<style>
/* Shared normal-user theme; staff screens keep their existing layout. */
body:has(.user-portal-nav){--user-ink:#234438;--user-accent:#155840;--user-line:#e3e9e5;--user-muted:#87998e;}
body:has(.user-portal-nav) :is(.content-wrapper,.sr-page,.mp-page,.mh-home){background:#fcfdfc!important;color:var(--user-ink);}
body:has(.user-portal-nav) :is(.ow-card,.mp-card,.sr-card,.order-card,.mh-welcome,.mh-actions>a,.mh-announcements,.sr-counts>div){background:#fff;border-color:var(--user-line);box-shadow:0 3px 9px #203d2a08;}
body:has(.user-portal-nav) :is(.sr-header,.mp-header,.sr-greeting,.orders-banner,.ow-application-title,.sr-modal-head,.mp-dialog-head,.order-paper header,.order-card-ribbon){background:#f4f8f5!important;color:var(--user-accent)!important;border-bottom:1px solid var(--user-line);}
body:has(.user-portal-nav) :is(.sr-header,.mp-header,.sr-greeting,.orders-banner,.ow-application-title,.sr-modal-head,.mp-dialog-head,.order-paper header) :is(h1,h2,h3,strong,a){color:var(--user-accent)!important;}
body:has(.user-portal-nav) :is(.sr-header,.sr-greeting,.orders-banner,.sr-modal-head) p{color:var(--user-muted)!important;}
body:has(.user-portal-nav) :is(.sr-round,.application-back-arrow,.mp-dialog-head button){background:transparent!important;color:var(--user-accent)!important;border:1px solid var(--user-line);}
body:has(.user-portal-nav) :is(.ow-button--primary,.sr-tabs .selected,.order-card-footer button,.order-pdf-disabled){background:#155840!important;border-color:#155840!important;color:#fff!important;box-shadow:none;}
body:has(.user-portal-nav) :is(.mh-avatar-mini,.mh-avatar,.mh-stats i,.mh-actions i,.mh-extra-services i,.sr-counts i,.mp-category i,.orders-banner>i,.order-paper header i){background:transparent!important;color:#386c55!important;box-shadow:none;}
body:has(.user-portal-nav) .mh-avatar-mini{border:1px solid #c9d8ce!important;}
body:has(.user-portal-nav) :is(.mp-cnic,.mp-category,.sr-badge,.sr-card.approved .sr-badge,.mh-verified,.sr-progress-caption strong,.order-card-footer>span){background:#f1f6f2!important;color:#45735a!important;border-color:#dde7df;}
body:has(.user-portal-nav) .sr-card{border-left:2px solid #b0c6b7;}
body:has(.user-portal-nav) .sr-card.approved{border-left-color:#467e5e;}
body:has(.user-portal-nav) :is(.sr-progress-bar>span,.sr-card.approved .sr-progress-bar>span){background:#609675;}
body:has(.user-portal-nav) :is(.sr-type,.mp-more,.mp-found,.mp-summary dt,.mp-all-fields dt,.sr-property dt,.orders-subtitle){color:#819f8c;}
body:has(.user-portal-nav) :is(.form-control,.modern-input){background:#fafcfb;border-color:#dce7df;border-radius:10px;color:#294b38;}
body:has(.user-portal-nav) :is(.sr-tabs,.sr-track>span){background:#f3f7f4;color:#45735a;}
body:has(.user-portal-nav) .sr-tabs{border:1px solid #e7ede9;}
body:has(.user-portal-nav) .sr-step.done .sr-dot{background:#5d9170;}
/* Orange remains a status indicator for an active review, not an icon theme. */
body:has(.user-portal-nav) .sr-step.active .sr-dot{background:#e5a044;}
body:has(.user-portal-nav) .user-portal-nav{background:#fff;border-top:1px solid #e4ebe6;border-radius:18px 18px 0 0;}
body:has(.user-portal-nav) .user-portal-nav a{background:transparent!important;color:#84948a!important;border-radius:0!important;padding:0!important;margin:0!important;}
body:has(.user-portal-nav) .user-portal-nav a[aria-current=page]{color:#155840!important;}
body:has(.user-portal-nav) .device-status{background:#fcfdfc!important;color:#20362a!important;}
body:has(.user-portal-nav) .device-status::after{background:#10151f!important;}
</style>
<script>
document.addEventListener('DOMContentLoaded',()=>{
 const nav=document.querySelector('.user-portal-nav');
 if(nav){const current=location.pathname;nav.querySelectorAll('a').forEach(link=>{if(new URL(link.href).pathname===current)link.setAttribute('aria-current','page');});}

});
</script>

<style>
body:has(.user-portal-nav) .mh-actions>a:first-child i{color:#25894c!important;}
body:has(.user-portal-nav) .mh-actions>a:nth-child(2) i{color:#3478c5!important;}
body:has(.user-portal-nav) .mh-stats>div:nth-child(1) i{color:#4283cf!important;}
body:has(.user-portal-nav) .mh-stats>div:nth-child(2) i{color:#33a369!important;}
body:has(.user-portal-nav) .mh-stats>div:nth-child(3) i{color:#dc9b31!important;}
body:has(.user-portal-nav) .mh-avatar i,body:has(.user-portal-nav) .mh-avatar-mini i{color:#558bc4!important;}
body:has(.user-portal-nav) .mh-extra-services button:nth-child(1) i{color:#d59929!important;}
body:has(.user-portal-nav) .mh-extra-services button:nth-child(2) i{color:#a168c4!important;}
body:has(.user-portal-nav) .mh-extra-services button:nth-child(3) i{color:#368acb!important;}
body:has(.user-portal-nav) .mh-extra-services button:nth-child(4) i{color:#38a77a!important;}
body:has(.user-portal-nav) .mh-extra-services button:nth-child(5) i{color:#539b67!important;}
body:has(.user-portal-nav) .mh-extra-services button:nth-child(6) i{color:#e08b45!important;}
body:has(.user-portal-nav) .sr-counts>div:nth-child(1) i{color:#498bca!important;}
body:has(.user-portal-nav) .sr-counts>div:nth-child(2) i{color:#e4a02c!important;}
body:has(.user-portal-nav) .sr-counts>div:nth-child(3) i{color:#4ca76b!important;}
</style>
<style>
/* Compact spacing throughout the normal-user phone interface. */
body:has(.user-portal-nav) .ow-shell{padding:10px!important;}
body:has(.user-portal-nav) .mh-home{padding:10px 14px;}
body:has(.user-portal-nav) .mh-brand{margin-bottom:12px;}
body:has(.user-portal-nav) .mh-welcome{padding:10px 12px;margin-bottom:10px;}
body:has(.user-portal-nav) .mh-welcome h1{margin:5px 0 3px;}
body:has(.user-portal-nav) .mh-stats{margin-bottom:10px;}
body:has(.user-portal-nav) .mh-stats>div{padding:8px 6px;min-height:62px;}
body:has(.user-portal-nav) .mh-actions{gap:8px;margin-bottom:10px;}
body:has(.user-portal-nav) .mh-actions>a{min-height:100px;padding:12px 7px 10px;gap:10px;}
body:has(.user-portal-nav) .mh-announcements{padding:10px;margin-bottom:10px;}
body:has(.user-portal-nav) .mh-no-announcements{padding-top:10px;}
body:has(.user-portal-nav) .ow-card{margin-bottom:10px!important;}
body:has(.user-portal-nav) .ow-card-head,body:has(.user-portal-nav) .ow-card-body{padding:10px 12px!important;}
body:has(.user-portal-nav) .ow-toolbar{gap:8px;margin-bottom:10px;}
body:has(.user-portal-nav) .ow-toolbar h1{font-size:22px;}
body:has(.user-portal-nav) .ow-application-title{padding:44px 12px 10px!important;}
body:has(.user-portal-nav) .ow-application-title :is(h1,h2,p){margin-bottom:5px;}
body:has(.user-portal-nav) .ow-property-grid{padding:8px 12px!important;margin:0!important;gap:0!important;}
body:has(.user-portal-nav) .ow-property-grid>div,body:has(.user-portal-nav) .ow-owned-grid>div,body:has(.user-portal-nav) .ow-meta>div{display:flex!important;align-items:baseline;justify-content:space-between;gap:12px;padding:7px 0!important;border-bottom:1px solid #edf2ee;}
body:has(.user-portal-nav) :is(.ow-property-grid,.ow-owned-grid,.ow-meta) dt{margin:0;font-size:13px;flex:0 0 40%;}
body:has(.user-portal-nav) :is(.ow-property-grid,.ow-owned-grid,.ow-meta) dd{margin:0;text-align:right;font-size:13px;overflow-wrap:anywhere;min-width:0;}
body:has(.user-portal-nav) .ow-owned-grid,body:has(.user-portal-nav) .ow-meta{gap:0!important;margin-top:5px;}
body:has(.user-portal-nav) .ow-party{padding:10px;margin-bottom:10px;}
body:has(.user-portal-nav) .ow-party legend{font-size:15px;margin-bottom:6px;}
body:has(.user-portal-nav) .ow-form-grid{gap:9px!important;}
body:has(.user-portal-nav) .ow-form-grid label{margin-bottom:3px;font-size:13px;}
body:has(.user-portal-nav) .form-control{min-height:40px!important;padding:8px 10px;}
body:has(.user-portal-nav) .ow-person-layout{gap:12px!important;}
body:has(.user-portal-nav) .ow-person-fields{gap:8px!important;}
body:has(.user-portal-nav) .ow-person-fields dt{margin-bottom:4px;font-size:13px;}
body:has(.user-portal-nav) .ow-person-fields dd{padding:8px 10px;min-height:36px;font-size:13px;}
body:has(.user-portal-nav) .ow-person-documents{gap:10px;}
body:has(.user-portal-nav) .mp-header{padding:12px 16px;}
body:has(.user-portal-nav) .mp-content{padding:10px 14px;}
body:has(.user-portal-nav) .mp-cnic{padding:11px 12px;}
body:has(.user-portal-nav) .mp-found{margin:14px 0 10px;}
body:has(.user-portal-nav) .mp-card{padding:12px;margin-bottom:10px;}
body:has(.user-portal-nav) .mp-summary{margin:9px 0 5px;}
body:has(.user-portal-nav) .mp-summary>div{margin:7px 0;}
body:has(.user-portal-nav) .mp-more{margin-bottom:8px;}
body:has(.user-portal-nav) .mp-dialog-head{padding:16px 16px 14px;}
body:has(.user-portal-nav) .mp-dialog-head>div{margin-top:14px;}
body:has(.user-portal-nav) .mp-dialog-body{padding:14px 17px;}
body:has(.user-portal-nav) .mp-dialog-body h3{margin-bottom:8px;font-size:16px;}
body:has(.user-portal-nav) .mp-all-fields>div{padding:10px 0;gap:9px;}
body:has(.user-portal-nav) .mp-all-fields{margin-bottom:14px;}
body:has(.user-portal-nav) .sr-header{padding:14px 16px;}
body:has(.user-portal-nav) .sr-tabs{padding:12px;margin:10px 14px;}
body:has(.user-portal-nav) .sr-greeting{padding:15px 17px 40px;}
body:has(.user-portal-nav) .sr-counts{margin-bottom:15px;}
body:has(.user-portal-nav) .sr-counts>div{padding:10px 5px;}
body:has(.user-portal-nav) .sr-list{padding:0 14px 12px;}
body:has(.user-portal-nav) .sr-card{padding:12px;margin-bottom:10px;}
body:has(.user-portal-nav) .sr-card h3{margin:12px 0 5px;}
body:has(.user-portal-nav) .sr-meta{margin-top:10px;padding-top:10px;}
body:has(.user-portal-nav) .sr-card-progress{margin-top:10px;}
body:has(.user-portal-nav) .sr-track{margin-top:10px;padding-top:10px;}
body:has(.user-portal-nav) .sr-modal-head{padding:16px;}
body:has(.user-portal-nav) .sr-modal-head p{margin-top:15px;}
body:has(.user-portal-nav) .sr-modal-body{padding:14px 16px;}
body:has(.user-portal-nav) .sr-step{padding-bottom:16px;}
body:has(.user-portal-nav) .sr-property>div{padding:9px 0;}
body:has(.user-portal-nav) .order-modal-body{padding:14px;}
body:has(.user-portal-nav) .order-card-body{padding:12px;}
body:has(.user-portal-nav) .order-paper h3{padding:14px 0;}
body:has(.user-portal-nav) .up-header{padding:12px 0;}
body:has(.user-portal-nav) .up-hero{padding:10px 8px 14px;}
body:has(.user-portal-nav) .up-property-count{margin-top:12px;padding:10px;}
body:has(.user-portal-nav) .up-card{padding:12px;margin-bottom:10px;}
body:has(.user-portal-nav) .up-card h3{padding-bottom:10px;}
body:has(.user-portal-nav) .up-row{padding:10px 0;}
</style>

<style>
body:has(.user-portal-nav) .mp-dialog-body{padding:10px 14px;}
body:has(.user-portal-nav) .mp-all-fields>div{padding:7px 0;gap:8px;}
body:has(.user-portal-nav) .mp-all-fields dt,body:has(.user-portal-nav) .mp-all-fields dd{font-size:13px;}
body:has(.user-portal-nav) .mp-dialog-head{padding:12px 14px;}
body:has(.user-portal-nav) .mp-dialog-head>div{margin-top:10px;font-size:19px;}
body:has(.user-portal-nav) .mp-dialog-head h2{font-size:20px;}
body:has(.user-portal-nav) .mp-all-fields{margin-bottom:10px;}
/* Only Home uses a fixed-height dashboard; other screens remain scrollable. */
body:has(.mh-home) .content-wrapper{overflow:hidden!important;container-type:size;}
body:has(.mh-home) .content,body:has(.mh-home) .content>.container-fluid{height:100%;padding:0!important;}
body:has(.mh-home) .mh-home{height:100%;box-sizing:border-box;display:grid;grid-template-rows:auto auto auto minmax(70px,1fr) auto auto;gap:8px;padding:10px 12px;overflow:hidden;}
body:has(.mh-home) .mh-brand,body:has(.mh-home) .mh-welcome,body:has(.mh-home) .mh-stats,body:has(.mh-home) .mh-actions,body:has(.mh-home) .mh-announcements{margin:0;}
body:has(.mh-home) .mh-brand>img{width:38px;height:42px;}
body:has(.mh-home) .mh-brand strong{font-size:25px;}
body:has(.mh-home) .mh-welcome{padding:10px;}
body:has(.mh-home) .mh-welcome h1{font-size:17px;margin:4px 0;}
body:has(.mh-home) .mh-avatar{flex-basis:43px;height:43px;font-size:24px;}
body:has(.mh-home) .mh-stats>div{padding:7px 5px;min-height:54px;}
body:has(.mh-home) .mh-stats strong{font-size:21px;}
body:has(.mh-home) .mh-stats .mh-verified{font-size:9px;}
body:has(.mh-home) .mh-actions>a{min-height:0;padding:10px 6px;gap:10px;justify-content:center;}
body:has(.mh-home) .mh-actions>a>i{font-size:34px;}
body:has(.mh-home) .mh-announcements{padding:10px;}
body:has(.mh-home) .mh-no-announcements{padding:8px 0 0;}
body:has(.mh-home) .mh-no-announcements i{font-size:16px;padding:6px;}
body:has(.mh-home) .mh-extra-services{gap:6px;}
body:has(.mh-home) .mh-extra-services button{padding:8px 3px;}
body:has(.mh-home) .mh-extra-services i{font-size:16px;margin-bottom:4px;}
@container(max-height:560px){.mh-home{gap:5px!important;padding:7px 10px!important}.mh-home .mh-brand>img{height:34px!important}.mh-home .mh-brand small{display:none}.mh-home .mh-welcome{padding:7px 9px!important}.mh-home .mh-actions>a>i{font-size:26px!important}.mh-home .mh-extra-services button{padding:5px 2px!important}.mh-home .mh-no-announcements{padding:5px 0 0!important}}
</style>

<style>
body:has(.user-portal-nav) .up-page{padding:0 12px 6px;min-height:0;}
body:has(.user-portal-nav) .up-header{padding:9px 0;}
body:has(.user-portal-nav) .up-hero{padding:5px 5px 9px;}
body:has(.user-portal-nav) .up-person{width:66px;height:66px;font-size:34px;margin-bottom:8px;}
body:has(.user-portal-nav) .up-hero h2{font-size:20px;margin:5px 0 7px;}
body:has(.user-portal-nav) .up-verified{padding:4px 11px;font-size:11px;}
body:has(.user-portal-nav) .up-property-count{margin-top:8px;padding:6px 8px;}
body:has(.user-portal-nav) .up-property-count strong{font-size:25px;line-height:1.2;}
body:has(.user-portal-nav) .up-property-count span{font-size:12px;}
body:has(.user-portal-nav) .up-body{flex:0 0 auto;}
body:has(.user-portal-nav) .up-full{padding:10px;margin-bottom:8px;font-size:14px;}
body:has(.user-portal-nav) .up-card{padding:9px 11px;margin-bottom:7px;}
body:has(.user-portal-nav) .up-card h3{padding-bottom:7px;font-size:15px;}
body:has(.user-portal-nav) .up-row{padding:7px 0;font-size:12px;}
body:has(.user-portal-nav) .up-logout{margin:7px 0 0;}
body:has(.user-portal-nav) .up-logout button{padding:10px;font-size:14px;}
body:has(.user-portal-nav) .up-footer{margin:9px 0 3px;font-size:10px;}
</style>

<style>
body:has(.mh-home) .mh-home{grid-template-rows:auto auto auto auto minmax(65px,1fr) auto;}
body:has(.mh-home) .mh-actions{gap:10px;}
body:has(.mh-home) .mh-actions>a{height:98px;min-height:0;padding:12px 8px 10px;gap:10px;border-radius:13px;border-color:#e0e9e3;box-shadow:0 3px 8px #173b2810;transition:background .15s,transform .15s;}
body:has(.mh-home) .mh-actions>a:hover{background:#f3f8f4;transform:translateY(-1px);text-decoration:none;}
body:has(.mh-home) .mh-actions>a>i{font-size:42px!important;line-height:1;}
body:has(.mh-home) .mh-actions strong{font-size:12px;font-weight:600;}
body:has(.mh-home) .mh-actions span{font-size:12px;top:7px;right:8px;}
body:has(.mh-home) .mh-announcements{align-self:stretch;display:flex;flex-direction:column;justify-content:flex-start;}
@container(max-height:560px){.mh-home .mh-actions>a{height:84px!important;padding:9px 6px!important;gap:8px!important}.mh-home .mh-actions>a>i{font-size:35px!important}}
</style>

<style>
body:has(.mh-home) .mh-home{padding:16px 18px!important;gap:14px!important;grid-template-rows:auto auto auto auto auto auto;align-content:start;}
body:has(.mh-home) .mh-welcome{padding:14px!important;}
body:has(.mh-home) .mh-stats>div{padding:10px 7px;}
body:has(.mh-home) .mh-announcements{align-self:start;display:block;min-height:0;height:auto;padding:13px!important;}
body:has(.mh-home) .mh-no-announcements{padding:12px 0 2px!important;}
@container(max-height:560px){.mh-home{padding:11px 14px!important;gap:9px!important}.mh-home .mh-welcome{padding:10px!important}}
</style>

<style>
body:has(.mh-home) .mh-extra-services button[data-home-feature="Fines/Payments"],
body:has(.mh-home) .mh-extra-services button[data-home-feature="Complaints"]{min-height:86px;padding:14px 6px!important;font-size:12px;border-radius:12px;}
body:has(.mh-home) .mh-extra-services button[data-home-feature="Fines/Payments"] i,
body:has(.mh-home) .mh-extra-services button[data-home-feature="Complaints"] i{font-size:27px!important;margin-bottom:8px;}
</style>

<style>
body:has(.mh-home) .mh-extra-services{margin-top:0!important;}
</style>

<style>body:has(.mh-home) .mh-services-gap{height:20px!important;min-height:20px!important;}body:has(.mh-home) .mh-home{grid-template-rows:auto auto auto auto auto 20px auto;}</style>

<style>
body:has(.mh-home) .mh-home{display:flex!important;flex-direction:column;gap:14px!important;height:auto!important;min-height:100%;overflow:visible!important;}
body:has(.mh-home) .mh-home>header,body:has(.mh-home) .mh-home>section,body:has(.mh-home) .mh-home>div{flex:0 0 auto!important;margin-top:0!important;margin-bottom:0!important;}
body:has(.mh-home) .mh-announcements{margin-bottom:0!important;}
body:has(.mh-home) .mh-extra-services{margin-top:0!important;}
body:has(.mh-home) .content-wrapper{overflow-y:auto!important;}
</style>

<style>body:has(.mh-home) .mh-announcements{width:100%!important;max-width:100%;align-self:stretch!important;box-sizing:border-box;}</style>

<style>
body:has(.mh-home) #homeFeatureDialog{border:1px solid #dce7df;border-radius:18px;overflow:auto;transform:none!important;}
body:has(.mh-home) #homeFeatureDialog::backdrop{background:transparent;}
body:has(.mh-home):has(#homeFeatureDialog[open])>.wrapper::after{content:'';position:absolute;inset:0;background:#13251c66;z-index:1100;pointer-events:none;border-radius:inherit;}
</style>

<style>
.feature-modal-content{padding:26px 22px;text-align:center;background:#fff;}
.feature-modal-icon{display:grid;place-items:center;width:54px;height:54px;margin:0 auto 15px;border-radius:50%;background:#edf6ef;color:#39835c;font-size:27px;}
.feature-modal-content h2{font-size:20px;font-weight:700;color:#254c37;margin:0 0 10px;overflow-wrap:anywhere;}
.feature-modal-content p{font-size:13px;line-height:1.7;color:#8a9990;margin:0 0 22px;}
.feature-modal-close{width:100%;border:0;border-radius:12px;padding:12px;color:white;background:#155840;font-size:14px;font-weight:600;cursor:pointer;}
.feature-modal-close:hover{background:#104832;}
</style>

<style>
body:has(.user-portal-nav) .mp-dialog{overflow:hidden!important;border-radius:22px;box-sizing:border-box;}
body:has(.user-portal-nav) .mp-dialog[open]{display:flex;flex-direction:column;}
body:has(.user-portal-nav) .mp-dialog-head{flex:0 0 auto;}
body:has(.user-portal-nav) .mp-dialog-body{overflow-y:auto;min-height:0;overscroll-behavior:contain;}
body:has(.user-portal-nav) .mp-dialog::backdrop{background:transparent;}
body:has(.mp-dialog[open])>.wrapper::after{content:'';position:absolute;inset:0;background:#17261b70;z-index:1100;pointer-events:none;border-radius:inherit;}
body:has(.mp-dialog[open]) .content-wrapper{overflow:hidden!important;}
body:has(.user-portal-nav) :is(.content-wrapper,.mp-dialog-body,.sr-modal,.order-modal,.frame-select-menu){scrollbar-width:thin;scrollbar-color:#b6c9bb transparent;}
body:has(.user-portal-nav) :is(.content-wrapper,.mp-dialog-body,.sr-modal,.order-modal,.frame-select-menu)::-webkit-scrollbar{width:3px;height:3px;}
body:has(.user-portal-nav) :is(.content-wrapper,.mp-dialog-body,.sr-modal,.order-modal,.frame-select-menu)::-webkit-scrollbar-track{background:transparent;margin-block:18px;}
body:has(.user-portal-nav) :is(.content-wrapper,.mp-dialog-body,.sr-modal,.order-modal,.frame-select-menu)::-webkit-scrollbar-thumb{background:#b6c9bb;border-radius:10px;}
</style>

<style>
body:has(.mp-dialog[open])>.wrapper::after{display:none!important;}
body:has(.user-portal-nav) .mp-dialog::backdrop{background:transparent!important;}
body:has(.user-portal-nav) .mp-dialog{box-shadow:none;}
</style>

<style>
body:has(.user-portal-nav) .mp-header>a{width:30px;height:30px;display:flex;align-items:center;justify-content:center;padding:0;left:14px;border:1px solid #cadbd0;border-radius:50%;background:#edf4ef;color:#285e43;font-size:18px;line-height:1;text-decoration:none;}
</style>

<style>body:has(.user-portal-nav) .mp-header>a{top:50%;transform:translateY(-50%);}body:has(.user-portal-nav) .mp-header>a svg{display:block;flex-shrink:0;}</style>
<style>
/* Home fills the usable phone viewport; its dimensions follow the frame. */
body:has(.mh-home) .content-wrapper{overflow:hidden!important;container-type:size;min-height:0!important;}
body:has(.mh-home) .content{height:100%;min-height:0;}
body:has(.mh-home) .mh-home{display:grid!important;height:100%!important;min-height:0!important;max-height:100%;box-sizing:border-box;overflow:hidden!important;grid-template-rows:minmax(0,.75fr) minmax(0,1.15fr) minmax(0,.85fr) minmax(0,1.25fr) minmax(0,1fr) minmax(0,2fr);gap:clamp(4px,1.5cqh,14px)!important;padding:clamp(7px,1.7cqh,16px) clamp(10px,4cqw,18px)!important;}
body:has(.mh-home) .mh-home>:is(header,section,div){min-height:0!important;margin:0!important;box-sizing:border-box;}
body:has(.mh-home) .mh-brand{gap:7px;}
body:has(.mh-home) .mh-brand>img{height:clamp(26px,6cqh,48px);width:clamp(26px,11cqw,45px);}
body:has(.mh-home) .mh-brand strong{font-size:clamp(19px,4cqh,29px);}
body:has(.mh-home) .mh-brand>a{width:27px;height:29px;font-size:16px;}
body:has(.mh-home) .mh-brand small{font-size:8px;}
body:has(.mh-home) .mh-welcome{padding:clamp(6px,1.6cqh,13px)!important;}
body:has(.mh-home) .mh-welcome h1{font-size:clamp(13px,2.8cqh,20px);margin:4px 0;}
body:has(.mh-home) .mh-welcome p{font-size:clamp(10px,1.9cqh,13px);}
body:has(.mh-home) .mh-avatar{flex-basis:clamp(32px,7cqh,48px);height:clamp(32px,7cqh,48px);font-size:clamp(19px,3.6cqh,28px);}
body:has(.mh-home) .mh-stats>div{min-height:0!important;padding:clamp(4px,1cqh,10px) 5px!important;}
body:has(.mh-home) .mh-stats strong{font-size:clamp(16px,3.7cqh,25px);line-height:1.2;}
body:has(.mh-home) .mh-stats .mh-verified{font-size:clamp(8px,1.5cqh,10px);margin-top:4px;}
body:has(.mh-home) .mh-stats i{font-size:clamp(13px,2.5cqh,19px);margin:3px 5px 3px 0;}
body:has(.mh-home) .mh-actions>a{height:auto!important;min-height:0!important;padding:clamp(5px,1.2cqh,12px) 6px!important;gap:clamp(4px,1.1cqh,10px)!important;}
body:has(.mh-home) .mh-actions>a>i{font-size:clamp(24px,5.7cqh,42px)!important;}
body:has(.mh-home) .mh-actions strong{font-size:clamp(10px,1.8cqh,13px);}
body:has(.mh-home) .mh-announcements{align-self:stretch!important;height:auto!important;width:100%;padding:clamp(6px,1.4cqh,13px)!important;display:flex!important;flex-direction:column;justify-content:center;}
body:has(.mh-home) .mh-announcements h2{font-size:clamp(11px,1.9cqh,14px);}
body:has(.mh-home) .mh-no-announcements{padding:clamp(4px,1cqh,10px) 0 0!important;gap:8px;}
body:has(.mh-home) .mh-no-announcements i{font-size:clamp(14px,2.7cqh,20px);padding:5px;}
body:has(.mh-home) .mh-no-announcements p{font-size:clamp(9px,1.6cqh,12px);}
body:has(.mh-home) .mh-extra-services{height:100%;grid-template-rows:repeat(2,minmax(0,1fr));gap:clamp(4px,1cqh,8px);margin:0!important;}
body:has(.mh-home) .mh-extra-services button,body:has(.mh-home) .mh-extra-services button[data-home-feature]{min-height:0!important;height:100%;padding:clamp(4px,1cqh,10px) 3px!important;font-size:clamp(9px,1.6cqh,12px);display:flex;flex-direction:column;justify-content:center;align-items:center;gap:clamp(3px,.8cqh,7px);}
body:has(.mh-home) .mh-extra-services button i,body:has(.mh-home) .mh-extra-services button[data-home-feature] i{font-size:clamp(17px,3.5cqh,27px)!important;margin:0!important;}
@container(max-height:430px){.mh-home .mh-brand small,.mh-home .mh-brand>div>span{display:none}.mh-home .mh-eyebrow{font-size:8px}.mh-home .mh-no-announcements i{display:none}}
</style>

<style>
body:has(.user-portal-nav) #applicationForm .ow-card{margin-bottom:7px!important;}
body:has(.user-portal-nav) #applicationForm .ow-card-head,body:has(.user-portal-nav) #applicationForm .ow-card-body{padding:7px 9px!important;}
body:has(.user-portal-nav) #applicationForm .ow-card-head h2{font-size:16px;}
body:has(.user-portal-nav) #applicationForm .ow-party{padding:7px!important;margin:0 0 7px!important;}
body:has(.user-portal-nav) #applicationForm .ow-form-grid{gap:5px!important;}
body:has(.user-portal-nav) #applicationForm .ow-form-grid label{font-size:12px;margin:0;width:100%;}
body:has(.user-portal-nav) #applicationForm .form-control{min-height:33px!important;height:auto;padding:5px 8px;font-size:13px;}
body:has(.user-portal-nav) #applicationForm .ow-radio-row{gap:8px;padding:4px 0;margin:4px 0;}
body:has(.user-portal-nav) #applicationForm .ow-radio-row label,body:has(.user-portal-nav) #applicationForm .ow-check{font-size:12px;margin:3px 0;}
body:has(.user-portal-nav) #applicationForm .ow-representative{padding:7px;margin-top:6px;}
body:has(.user-portal-nav) #applicationForm .ow-review-submit{margin-top:7px;}
.ow-inline-file{display:flex!important;align-items:center;gap:8px;width:100%;margin:0;}
.ow-inline-file>span{flex:0 0 auto;font-size:12px;}
.ow-inline-file>input[type=file]{flex:1;min-width:0;width:0;font-size:11px;padding:4px!important;}
.ow-file-field>a{display:block;font-size:11px;margin-top:2px;overflow-wrap:anywhere;}
body:has(.user-portal-nav) #applicationForm .ow-toolbar{margin-bottom:5px;}
</style>

<style>
.ow-custom-upload{position:relative;border:1px solid #d9e5dd;border-radius:8px;background:#f7faf8;min-height:33px;padding:6px 10px;cursor:pointer;overflow:hidden;}
.ow-custom-upload>span{font-size:12px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:100%;}
.ow-custom-upload>input[type=file]{position:absolute;inset:0;opacity:0;width:100%;height:100%;cursor:pointer;}
.ow-custom-upload:focus-within{outline:2px solid #8bb69a;outline-offset:1px;}
</style>

<style>body:has(.user-portal-nav) #applicationForm .ow-file-field + .ow-file-field{margin-top:5px;}</style>

<style>body:has(.user-portal-nav) #applicationForm .ow-form-grid>div:not(.ow-file-field)+.ow-file-field{margin-top:5px;}</style>

<style>body:has(.user-portal-nav) #applicationForm label.ow-check:has(#sharedBuyer){margin-top:10px!important;margin-bottom:10px!important;display:flex;align-items:center;gap:8px;}</style>
<style>
body:has(.user-portal-nav) .mobile-arrow-button{display:inline-flex!important;align-items:center!important;justify-content:center!important;flex:0 0 32px!important;width:32px!important;height:32px!important;min-height:32px!important;padding:0!important;border:1px solid #c9dcd0!important;border-radius:50%!important;background:#edf5f0!important;color:#155840!important;line-height:1!important;box-sizing:border-box!important;text-decoration:none!important;font-size:16px!important;}
body:has(.user-portal-nav) .mobile-arrow-button svg{display:block;width:16px;height:16px;flex-shrink:0;}
body:has(.user-portal-nav) .mh-actions span.mobile-arrow-button{width:23px!important;height:23px!important;min-height:23px!important;}
body:has(.user-portal-nav) .mh-actions span.mobile-arrow-button svg{width:12px;height:12px;}
</style>
<script>
document.addEventListener('DOMContentLoaded',()=>{
const selectors='.sr-header>a:first-child,.mp-header>a,.up-header>a,.application-back-arrow,.ow-toolbar>a,.mh-actions>a>span,.up-full>span,.mp-view>span,.sr-track>span:not(.sr-track-label):not(.sr-request-type-text)';
document.querySelectorAll(selectors).forEach(element=>{
const text=element.textContent.trim();const hasSvg=element.querySelector('svg');if(!hasSvg && !/[←→↗›]/.test(text) && text!=='Back')return;
const direction=text.includes('↗')?'diagonal':(/[→›]/.test(text)?'right':'left');
if(!element.getAttribute('aria-label') && element.tagName==='A')element.setAttribute('aria-label',text==='←'?'Back':text);
const svg=document.createElementNS('http://www.w3.org/2000/svg','svg');svg.setAttribute('viewBox','0 0 24 24');svg.setAttribute('fill','none');svg.setAttribute('stroke','currentColor');svg.setAttribute('stroke-width','1.8');svg.setAttribute('stroke-linecap','round');svg.setAttribute('stroke-linejoin','round');svg.setAttribute('aria-hidden','true');
const path=document.createElementNS('http://www.w3.org/2000/svg','path');path.setAttribute('d',direction==='right'?'M5 12h14m-7-7 7 7-7 7':direction==='diagonal'?'M6 18 18 6M6 6h12v12':'M19 12H5m7-7-7 7 7 7');svg.append(path);element.replaceChildren(svg);element.classList.add('mobile-arrow-button');
});
});
</script>

<style>
body:has(.user-portal-nav) .up-full{display:flex;align-items:center;justify-content:space-between;gap:12px;}
body:has(.user-portal-nav) .up-full>span.mobile-arrow-button{float:none;margin:0;display:flex!important;align-items:center!important;justify-content:center!important;align-self:center;}
body:has(.user-portal-nav) .up-full>span.mobile-arrow-button svg{display:block; margin:0;}
</style>

<style>
body:has(.user-portal-nav) .sr-modal:not(.order-modal){overflow:hidden!important;border-radius:22px;box-sizing:border-box;box-shadow:none;}
body:has(.user-portal-nav) .sr-modal:not(.order-modal)[open]{display:flex;flex-direction:column;}
body:has(.user-portal-nav) .sr-modal:not(.order-modal) .sr-modal-head{flex:0 0 auto;}
body:has(.user-portal-nav) .sr-modal:not(.order-modal) .sr-modal-body{min-height:0;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:thin;scrollbar-color:#b6c9bb transparent;}
body:has(.user-portal-nav) .sr-modal:not(.order-modal)::backdrop{background:transparent;}
body:has(.sr-modal:not(.order-modal)[open]) .content-wrapper{overflow:hidden!important;}
body:has(.user-portal-nav) .sr-modal-body::-webkit-scrollbar{width:3px;}
body:has(.user-portal-nav) .sr-modal-body::-webkit-scrollbar-track{background:transparent;margin-block:16px;}
body:has(.user-portal-nav) .sr-modal-body::-webkit-scrollbar-thumb{border-radius:10px;background:#b6c9bb;}
</style>

<style>
body:has(.user-portal-nav) .sr-modal:not(.order-modal){background:#edf5ef;border:1px solid #c4d9cb;}
body:has(.user-portal-nav) .sr-modal:not(.order-modal) .sr-modal-head{background:#d4e7da!important;border-bottom:1px solid #b9d3c2;}
body:has(.user-portal-nav) .sr-modal:not(.order-modal) .sr-modal-body{background:#edf5ef;}
</style>

<style>
body:has(.user-portal-nav) .sr-modal [data-close-track]{display:flex;align-items:center;justify-content:center;width:30px;height:30px;padding:0;flex:0 0 30px;border:1px solid #9cbea9!important;border-radius:50%;background:#f4faf6!important;color:#1f6242!important;font-size:23px;line-height:1;}
</style>

<style>
body:has(.user-portal-nav) .mp-dialog{background:#edf5ef;border:1px solid #c4d9cb;}
body:has(.user-portal-nav) .mp-dialog .mp-dialog-head{background:#d4e7da!important;border-bottom:1px solid #b9d3c2;}
body:has(.user-portal-nav) .mp-dialog .mp-dialog-body{background:#edf5ef;}
</style>

<style>
body:has(.user-portal-nav) .mp-dialog [data-close-property]{display:flex!important;align-items:center!important;justify-content:center!important;width:30px;height:30px;padding:0;border:1px solid #9cbea9!important;border-radius:50%!important;background:#f4faf6!important;color:#1f6242!important;font-size:23px;line-height:1;}
</style>

<style>
body:has(.user-portal-nav) .mp-dialog .mp-all-fields>div{padding:5px 0!important;gap:7px;border-bottom:1px solid #ccddd1!important;}
body:has(.user-portal-nav) .mp-dialog .mp-all-fields{margin-bottom:10px;}
body:has(.user-portal-nav) .mp-dialog .mp-dialog-body h3{margin-bottom:6px;}
</style>
