<?php
namespace App\Http\Controllers;
use App\Models\OneWindowRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class RequestDocumentsController extends Controller {
 public const SLIPS=['transfer_fee'=>'Deposit Slip of Transfer Fee','klc'=>'Deposit Slip of KLC','income_tax'=>'Deposit Slip Income Tax','education_cess'=>'Deposit Slip of Education Cess','stamp_duty'=>'Stamp Duty','other'=>'Any Other Document (PDF)'];
 public function __construct(){$this->middleware(function($request,$next){abort_unless($request->user()->hasRole('record-clerk'),403);return $next($request);});}
 private function eligible(OneWindowRequest $submission):void {abort_unless($submission->next_appointment_date && $submission->record_clerk_status==='approved',404);}
 private function saved(OneWindowRequest $submission):array {$row=DB::table('request_clerk_documents')->where('request_id',$submission->id)->where('revision',$submission->revision)->first();return $row?json_decode($row->data,true):[];}
 public function index(Request $request){
  $mode=$request->validate(['mode'=>'nullable|in:documents,attached'])['mode']??'documents';
  $query=OneWindowRequest::forRequestType($request)->with('type')->whereNotNull('next_appointment_date')->where('record_clerk_status','approved');
  if($mode==='attached')$query->whereExists(fn($q)=>$q->selectRaw('1')->from('request_clerk_documents as docs')->whereColumn('docs.request_id','requests.id')->whereColumn('docs.revision','requests.revision'));
  $submissions=$query->latest('updated_at')->paginate(10)->withQueryString();return view('one-w.document-list',compact('submissions','mode'));
 }
 public function edit(Request $request,OneWindowRequest $submission){$this->eligible($submission);$mode=$request->validate(['mode'=>'nullable|in:documents,attached'])['mode']??'documents';$saved=$this->saved($submission);abort_if($mode==='attached' && empty($saved['slips']),404);$slips=self::SLIPS;return view('one-w.clerk-documents',compact('submission','mode','saved','slips'));}
 public function store(Request $request,OneWindowRequest $submission){
  $this->eligible($submission);$data=$request->validate(['mode'=>'required|in:documents,attached','revision'=>'required|integer|min:1']);$mode=$data['mode'];$previous=$this->saved($submission);$fields=[];
  $rules=[];
  if($mode==='documents'){
   foreach(self::SLIPS as $key=>$label){$fields[]="slips.$key.file";$required=empty($previous['files']["slips.$key.file"]) && $key!=='other'?'required':'nullable';$rules["slips.$key.file"]=$required.'|file|mimes:'.($key==='other'?'pdf':'jpg,jpeg,png,pdf').'|max:10240';if($key!=='other'){foreach(['number'=>'required|string|max:100','amount'=>['required','regex:/^\d{1,10}(?:\.\d{1,2})?$/'],'date'=>'required|date_format:Y-m-d'] as $f=>$rule)$rules["slips.$key.$f"]=$rule;}}
  }else{
   abort_if(empty($previous['slips']),409,'Save required file attachments first.');
   $rules=['witnesses'=>'required|array|size:2','witnesses.*.name'=>'required|string|max:255','witnesses.*.father_name'=>'required|string|max:255','witnesses.*.cnic'=>'required|digits_between:1,13','witnesses.*.address'=>'nullable|string|max:1000','decision'=>'required|in:accepted,rejected','remarks'=>'required|string|max:5000','review_date'=>'required|date_format:Y-m-d'];
   foreach([0,1] as $i)foreach(['cnic_front','cnic_back'] as $f){$field="witnesses.$i.$f";$fields[]=$field;$rules[$field]=(empty($previous['files'][$field])?'required':'nullable').'|file|mimes:jpg,jpeg,png|max:10240';}
  }
  $validated=$request->validate($rules);$paths=[];$obsolete=[];
  try{DB::transaction(function()use($request,$submission,$data,$mode,$validated,$fields,&$paths,&$obsolete){
   $locked=OneWindowRequest::lockForUpdate()->findOrFail($submission->id);$this->eligible($locked);abort_unless($locked->revision===(int)$data['revision'],409,'Request changed. Reload the form.');$saved=$this->saved($locked);
   if($mode==='documents'){foreach(array_keys(self::SLIPS) as $key)if($key!=='other')$saved['slips'][$key]=collect($validated['slips'][$key])->only(['number','amount','date'])->all();}
   else{$saved['witnesses']=array_map(fn($person)=>collect($person)->only(['name','father_name','cnic','address'])->all(),$validated['witnesses']);foreach(['decision','remarks','review_date'] as $f)$saved[$f]=$validated[$f];}
   foreach($fields as $field)if($file=$request->file($field)){$path=$file->store('one-window/clerk-documents','local');if(!$path)throw new \RuntimeException('Unable to save document.');$paths[]=$path;if(isset($saved['files'][$field]))$obsolete[]=$saved['files'][$field]['path'];$saved['files'][$field]=['id'=>bin2hex(random_bytes(16)),'path'=>$path,'name'=>$file->getClientOriginalName()];}
   if($mode==='attached' && $validated['decision']==='rejected') {
    $locked->update(['submission_route'=>'record_clerk','status'=>'Rejected','current_stage'=>'Record Verification',
     'record_clerk_status'=>'rejected','record_clerk_remarks'=>$validated['remarks'],
     'record_clerk_date'=>$validated['review_date'],'record_clerk_userid'=>$request->user()->id,'record_clerk_reviewed_at'=>now()]);
   }
   DB::table('request_clerk_documents')->upsert([['request_id'=>$locked->id,'revision'=>$locked->revision,'data'=>json_encode($saved,JSON_THROW_ON_ERROR),'clerk_userid'=>$request->user()->id,'created_at'=>now(),'updated_at'=>now()]],['request_id','revision'],['data','clerk_userid','updated_at']);
  });}catch(\Throwable $e){Storage::disk('local')->delete($paths);throw $e;}Storage::disk('local')->delete($obsolete);
  if($mode==='attached' && $validated['decision']==='rejected')return redirect()->route('one-w.review.index',['status'=>'rejected','request_type_id'=>$submission->request_type_id])->with('success','Request rejected.');
  return ($mode === 'attached' ? redirect()->route('one-w.documents.final') : redirect()->route('one-w.documents.index',['mode'=>'attached']))->with('success','Documents saved successfully.');
 }
 public function finalIndex(Request $request){
  $submissions=OneWindowRequest::forRequestType($request)->with('type')->whereNotNull('next_appointment_date')->where('record_clerk_status','approved')
   ->whereExists(fn($q)=>$q->selectRaw('1')->from('request_clerk_documents as docs')->whereColumn('docs.request_id','requests.id')->whereColumn('docs.revision','requests.revision')->whereNotNull('docs.data->decision'))
   ->latest('updated_at')->paginate(10);
  $mode='final';return view('one-w.document-list',compact('submissions','mode'));
 }
 public function finalShow(OneWindowRequest $submission){
  $this->eligible($submission);$saved=$this->saved($submission);abort_unless(isset($saved['decision']) && count($saved['witnesses']??[])===2,404);
  $submission->load('type');$slips=self::SLIPS;return view('one-w.final-documents',compact('submission','saved','slips'));
 }
 public function file(Request $request,OneWindowRequest $submission,string $file){$this->eligible($submission);$doc=collect($this->saved($submission)['files']??[])->firstWhere('id',$file);$disk=Storage::disk('local');abort_unless($doc && $disk->exists($doc['path']),404);return response()->file($disk->path($doc['path']),['Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff']);}
}
