<!DOCTYPE html>
<html lang="ur" dir="rtl"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>plot_no: {{ $submission->property_snapshot['plot_no'] ?? $submission->property_id }} Town Planning Report</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu:wght@400;700&display=swap" rel="stylesheet">
<style>
@page{size:A4;margin:8mm}
body{margin:0;background:#e9e9e9;font-family:'Noto Nastaliq Urdu','Jameel Noori Nastaleeq','Alvi Nastaleeq',serif;color:#111}
.bar{position:sticky;top:0;background:#222;padding:8px;display:grid;grid-template-columns:1fr 1fr 1fr;align-items:center;z-index:5;direction:ltr;font-family:sans-serif}
button{font-family:sans-serif;cursor:pointer}
.bar button{padding:8px 18px;border:0;border-radius:6px;background:#2e7d32;color:#fff;font-size:14px}
.sheet{background:#fff;width:1000px;max-width:100%;margin:16px auto;padding:26px 30px;box-shadow:0 0 8px #0004;box-sizing:border-box;overflow-x:auto}
h1{text-align:center;font-size:24px;margin:0 0 10px}
.row{display:flex;align-items:baseline;gap:6px;white-space:nowrap;font-size:13px;line-height:2.4}
.n{flex:none;width:28px;text-align:left;direction:ltr;font-family:sans-serif;font-size:12px}
.tx{flex:none}
input.f{flex:1;min-width:50px;border:0;border-bottom:1.5px dotted #333;background:transparent;font:inherit;font-size:13px;text-align:center;padding:0 4px;outline:none;direction:rtl}
input.f:focus{background:#fffbe0}
.dt{flex:none;width:130px;font-size:12px}
select.sl{flex:none;width:130px;border:0;border-bottom:1.5px dotted #333;background:transparent;font:inherit;font-size:13px;text-align-last:center;cursor:pointer;outline:none}
.top{display:flex;gap:14px;font-weight:700;font-size:14px;line-height:2.4}
.top span{display:flex;align-items:baseline;gap:6px;flex:1}
.end{text-align:center;margin-top:10px;font-size:14px}
.sigs{direction:ltr;display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:75px;text-align:center;break-inside:avoid}.sigs .sg{direction:rtl}.designation-space{height:150px}.sigs .sg b{font-size:18px}.sigs .sg small{margin-top:18px}
.sb{height:76px;cursor:pointer;display:flex;align-items:center;justify-content:center}
.sb:hover{background:#f6f6f6}
.sb img{max-width:100%;max-height:76px}
.sg b{display:block;padding-top:2px;font-size:15px}
.sg small{display:block;margin-top:6px;font-size:12px}
#m{position:fixed;inset:0;background:#0008;display:none;align-items:center;justify-content:center;z-index:9;direction:ltr}
#m div{background:#fff;padding:14px;border-radius:8px;width:min(520px,94vw);font-family:sans-serif}
#pad{width:100%;height:200px;border:1px dashed #888;touch-action:none;background:#fafafa}
#m button,#m label{padding:7px 12px;border:1px solid #888;border-radius:5px;background:#f3f3f3;font-size:13px;cursor:pointer}
#m .ok{background:#2e7d32;color:#fff;border-color:#2e7d32}
@media print{.act{display:none}select.sl{appearance:none;-webkit-appearance:none}body{background:#fff}.bar,#m,.sb span{display:none}.sheet{box-shadow:none;margin:0;width:1000px;zoom:.72;overflow:visible}.sb:hover{background:none}}
.act{width:1000px;max-width:100%;margin:0 auto 24px;background:#fff;padding:18px 30px;box-shadow:0 0 8px #0004;box-sizing:border-box;direction:ltr;font-family:sans-serif;font-size:14px}
.act h2{margin:0 0 12px;font-size:17px}
.act .g{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.act label{display:block;font-weight:600;margin-bottom:4px}
.act select,.act input,.act textarea{width:100%;box-sizing:border-box;padding:8px;border:1px solid #999;border-radius:5px;font:inherit}
.act textarea{min-height:90px;resize:vertical}
.act .full{grid-column:1/-1}
.act .go{margin-top:12px;padding:9px 26px;border:0;border-radius:6px;background:#1565c0;color:#fff;font-size:14px;cursor:pointer}
#msg{margin-top:10px;padding:10px;border-radius:5px;display:none;white-space:pre-line}
@media(max-width:600px){.act .g{grid-template-columns:1fr}}
.town-back-button{justify-self:start;display:inline-flex;align-items:center;justify-content:center;min-width:76px;padding:8px 18px;border:1px solid #739a7b;border-radius:7px;background:#f1f7f2;color:#245c31;text-decoration:none;font-size:14px;font-weight:600;line-height:1.3;box-sizing:border-box}.town-back-button:hover{background:#dfeee2;border-color:#9cbea4;color:#164c23}
</style></head><body>
<div class="bar"><a class="town-back-button" href="{{ route('one-w.hdm.index') }}">Back</a><span id="draftState" style="color:white;text-align:center">Draft</span><button style="justify-self:end" onclick="window.print()">Save as PDF</button></div>
<div class="sheet">
<h1>رپورٹ برائے شعبہ ٹاؤن</h1>
<div class="top"><span>پلاٹ نمبر <input class="f"></span><span>سیکٹر <input class="f"></span><span>تعدادی <input class="f"></span></div>
<div id="rows"></div>
<div class="end">ضمن وار رپورٹ برائے مزید کارروائی ارسال خدمت ہے۔</div>
<div class="sigs" id="sigs">
@foreach(['ٹاؤن پلانر','بلڈنگ انسپکٹر','سینئر سروئیر','HDM'] as $designation)
<div class="sg"><b>{{ $designation }}</b><small>مورخہ</small><div class="designation-space" aria-hidden="true"></div></div>
@endforeach
</div>
</div>
<div class="act" id="act"><h2>Action / کارروائی</h2><div class="g">
<div><label for="st">Status</label><select id="st"><option value="">-- Select --</option><option value="approved">Approved / منظور</option><option value="disapproved">Disapproved / نامنظور</option></select></div>
<div><label for="ad">Action date</label><input type="date" id="ad"></div>
<div class="full"><label for="rm">Remarks</label><textarea id="rm" placeholder="Remarks / ریمارکس"></textarea></div>
<div class="full"><label for="fl">Attachment</label><input type="file" id="fl"></div></div>
<button class="go" id="sub" onclick="saveTownFinal()">Submit</button><div id="msg"></div></div>
<div id="m"><div><canvas id="pad" width="1000" height="400"></canvas>
<p style="display:flex;gap:6px;margin:10px 0 0;justify-content:space-between"><span style="display:flex;gap:6px"><button onclick="clr()">Clear</button><label>Upload<input type="file" accept="image/*" hidden onchange="up(this)"></label></span><span style="display:flex;gap:6px"><button onclick="cl()">Cancel</button><button class="ok" onclick="sv()">Attach</button></span></p></div></div>
<script>
const E='{s:موجود ہے/موجود نہیں ہے}',S='{s:شامل ہے/شامل نہیں ہے}',H='{s:ہے/نہیں ہے}',Y='{s:ہاں/نہیں}',T='{t}';
const items=[
`پلاٹ منظور شدہ ابتدائی سیکٹر پلان کے زیر ڈرانگ نمبر ${T} مورخہ {d} میں ${E}`,
`پلاٹ منظور شدہ پلاٹ پلان / زیر ڈرائینگ نمبر ${T} مورخہ {d} میں ${E}`,
`پلاٹ ریوائزڈ پلان 2008 منظور شدہ ایم ڈی بورڈ ${T} میں ${E}`,
`نمبر 3،2،1 کی روشنی میں پلاٹ مفاد عامہ کے لئے مختص شدہ رقبہ یا کمرشل میں ${E}`,
`زیر نمبر ایڈمن/2024/232-37 مورخہ 2024/08/10 کے حکم کی روشنی میں مرتب شدہ فہرست میں پلاٹ متذکرہ ${S}`,
`شعبہ ہذا کی جانب سے مفاد عامہ کی جو فہرست عدالت العظمی میں جمع کروائی گئی ہے آیا یہ پلاٹ فہرست میں ${S}`,
`پلاٹ مین روڈ پر واقع ${H}`,
`چار دیواری یا مکان تعمیر شدہ ${H}`,
`سیکٹر پلان کی روشن کے بعد پلاٹ کا سائز ${T}`,
`موقع پر تمام پلاٹس کے سائز پورا کرنے کے بعد سائز ${T}`,
`کیا اس روم میں باقی تمام پلاٹس کے الاٹمنٹ سائز ${T} ہے۔`,
`پلاٹ ہذا کے رقبہ میں ${T} مربع گز اضافہ ہو چکا ہے۔`,
`ریوائزڈ منظور شدہ / زیر تکمیل سیکٹر پلان میں اضافی رقبہ اس پلاٹ کا باقاعدہ حصہ بن چکا ہے ${Y}`,
`اس زائد رقبہ کی وجہ سے کوئی سرکار تصیب و ملحق کوئی دیگر پلاٹ متاثر نہیں ہوتا ہے ${Y}`,
`زائد رقبہ کسی مفاد عامہ کے رقبہ میں شامل نہیں ہے ${Y}`,
`زائد رقبہ کا کوئی علیحدہ پلاٹ نہیں بن سکتا ${Y}`,
`ڈیم ریزنگ ${T}`,
`نقشہ بائی لاز کی روشنی میں درست ہے ${Y}`,
`کورڈ ایریا ${T} بنتا ہے۔`,
`پلاٹ والی جگہ پر ادارہ ترقیات میر پور اور واپڈا کے درمیان کوئی معاملہ زیر کار تو ${T}`,
`پلاٹ ڈیم سیفٹی زون کے اندر واقع ${Y}`];
const mk=t=>t==='{t}'?'<input class="f">':t==='{d}'?'<input class="f dt" type="date">':
 t[0]=='{'?'<select class="f sl"><option value=""></option>'+t.slice(3,-1).split('/').map(o=>`<option>${o}</option>`).join('')+'</select>':
 (t.trim()?`<span class="tx">${t.trim()}</span>`:'');
document.getElementById('rows').innerHTML=items.map((t,i)=>`<div class="row"><span class="n">${i+1}-</span>`+t.split(/(\{[^}]+\})/).map(mk).join('')+`</div>`).join('');

const m=document.getElementById('m'),c=document.getElementById('pad'),x=c.getContext('2d');let cur=0,d=false;
x.lineWidth=5;x.lineCap='round';x.strokeStyle='#0a1a6b';
const p=e=>{const r=c.getBoundingClientRect();return[(e.clientX-r.left)*c.width/r.width,(e.clientY-r.top)*c.height/r.height]};
c.onpointerdown=e=>{d=true;c.setPointerCapture(e.pointerId);x.beginPath();x.moveTo(...p(e))};
c.onpointermove=e=>{if(d){x.lineTo(...p(e));x.stroke()}};c.onpointerup=()=>d=false;
function op(i){cur=i;clr();m.style.display='flex'}
function cl(){m.style.display='none'}
function clr(){x.clearRect(0,0,c.width,c.height)}
function up(inp){const f=inp.files[0];if(!f)return;const im=new Image();im.onload=()=>{clr();const s=Math.min(c.width/im.width,c.height/im.height);x.drawImage(im,(c.width-im.width*s)/2,(c.height-im.height*s)/2,im.width*s,im.height*s)};im.src=URL.createObjectURL(f);inp.value=''}
function sv(){const e=document.getElementById('s'+cur);e.innerHTML='<img src="'+c.toDataURL('image/png')+'">';cl()}

const SUBMIT_URL='';/* set your API endpoint here, e.g. '/api/town-planning/action' */
document.getElementById('ad').valueAsDate=new Date();
async function submitAct(){const g=id=>document.getElementById(id),m=g('msg');
const bad=t=>{m.style.cssText='display:block;background:#fdecea;color:#b71c1c';m.textContent=t};
if(!g('st').value)return bad('Please select a status.');if(!g('ad').value)return bad('Please select the action date.');
const top=[...document.querySelectorAll('.top .f')].map(e=>e.value);
const fd=new FormData();fd.append('plot_no',top[0]);fd.append('sector',top[1]);fd.append('status',g('st').value);fd.append('remarks',g('rm').value);fd.append('action_date',g('ad').value);
if(g('fl').files[0])fd.append('attachment',g('fl').files[0]);
try{if(SUBMIT_URL){const r=await fetch(SUBMIT_URL,{method:'POST',body:fd});if(!r.ok)throw new Error('Server error '+r.status)}}catch(e){return bad('Submit failed: '+e.message)}
document.querySelectorAll('#act select,#act input,#act textarea,#sub').forEach(e=>e.disabled=true);
m.style.cssText='display:block;background:#e8f5e9;color:#1b5e20';
m.textContent='Submitted'+(SUBMIT_URL?'':' (no endpoint set, data not sent)')+'\nStatus: '+g('st').selectedOptions[0].text+'\nDate: '+g('ad').value+(g('fl').files[0]?'\nFile: '+g('fl').files[0].name:'')}
</script><script>
const draftEndpoint=@json(route('one-w.town.save',$submission));
const csrfToken=@json(csrf_token());
const draftKey=@json('town-report:'.auth()->id().':'.$submission->id.':'.$submission->revision.':columns-v2');
const serverDraft=@json($draft);
const fieldInputs=[...document.querySelectorAll('.top .f,.row .f')];
const serverDefaults=@json([$submission->property_snapshot['plot_no']??'', $submission->property_snapshot['sector']??'', $submission->property_snapshot['size']??'']);
let timer,queue=Promise.resolve(),finishing=false;
function snapshot(){return {fields:fieldInputs.map(e=>e.value),status:document.getElementById('st').value,action_date:document.getElementById('ad').value,remarks:document.getElementById('rm').value};}
function restore(data){fieldInputs.forEach((e,i)=>e.value=data.fields?.[i]??'');['st','ad','rm'].forEach((id,i)=>document.getElementById(id).value=data[['status','action_date','remarks'][i]]||'');}
let initial=serverDraft;try{initial=JSON.parse(localStorage.getItem(draftKey))||initial;}catch(e){}if(initial)restore(initial);else fieldInputs.slice(0,3).forEach((e,i)=>e.value=serverDefaults[i]);
async function send(data,final){const fd=new FormData();fd.set('revision',@json($submission->revision));fd.set('final',final?'1':'0');data.fields.forEach((v,i)=>fd.set('fields['+i+']',v));['status','action_date','remarks'].forEach(key=>fd.set(key,data[key]||''));const file=document.getElementById('fl').files[0];if(file)fd.set('attachment',file);const response=await fetch(draftEndpoint,{method:'POST',headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'},body:fd});if(!response.ok){const error=await response.json().catch(()=>({}));throw Error(error.message||'Save failed');}return response.json();}
function autosave(){if(finishing)return;const data=snapshot();try{localStorage.setItem(draftKey,JSON.stringify(data));}catch(e){}document.getElementById('draftState').textContent='Saving draft…';clearTimeout(timer);timer=setTimeout(()=>{queue=queue.catch(()=>{}).then(()=>send(data,false)).then(()=>{document.getElementById('draftState').textContent='Draft saved';}).catch(()=>{document.getElementById('draftState').textContent='Saved on this device; server retry pending';});},500);}
document.addEventListener('input',autosave);document.addEventListener('change',autosave);
async function saveTownFinal(){if(finishing)return;if(!document.getElementById('st').value||!document.getElementById('ad').value){alert('Select status and action date.');return;}finishing=true;clearTimeout(timer);document.getElementById('sub').disabled=true;try{await queue.catch(()=>{});await send(snapshot(),true);localStorage.removeItem(draftKey);document.getElementById('draftState').textContent='Submitted';location.href=@json(route('one-w.hdm.index'));}catch(e){alert(e.message);finishing=false;document.getElementById('sub').disabled=false;}}
</script></body></html>
