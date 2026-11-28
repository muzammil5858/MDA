<?php
namespace App\Http\Controllers;
use App\Models\OneWindowRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class RequestAppointmentController extends Controller {
 public function __construct(){ $this->middleware(function($request,$next){abort_unless($request->user()->hasRole('record-clerk'),403);return $next($request);}); }
 private function ready() {
  $query=OneWindowRequest::where('record_clerk_status','approved');
  foreach(['town_planner','Accountant','lawyer'] as $role){
   $query->whereExists(function($q)use($role){$q->selectRaw('1')->from('request_section_submissions as reports')->whereColumn('reports.request_id','requests.id')->whereColumn('reports.revision','requests.revision')->where('reports.section_role',$role);});
  }
  return $query;
 }
 public function index(Request $request){
  $list=$request->validate(['list'=>'nullable|in:book,booked,rescheduled'])['list']??'book';
  $query=$this->ready()->forRequestType($request)->with(['type','submittedBy']);
  if($list==='book')$query->whereNull('next_appointment_date');
  else $query->whereNotNull('next_appointment_date')->where('appointment_rescheduled',$list==='rescheduled');
  if($list==='book')$query->latest('updated_at')->latest('id');
  else $query->orderBy('next_appointment_date')->orderBy('next_appointment_time')->orderBy('id');
  $submissions=$query->paginate(10)->withQueryString();
  // One sequence per date across booked and rescheduled appointments and all request types.
  $dates=$submissions->pluck('next_appointment_date')->filter()->unique();
  $tokens=[];
  if($dates->isNotEmpty()) {
   $appointments=$this->ready()->whereIn('next_appointment_date',$dates)->orderBy('next_appointment_date')->orderBy('next_appointment_time')->orderBy('id')->get(['id','next_appointment_date']);
   $daily=[];
   foreach($appointments as $appointment){$date=$appointment->next_appointment_date;$daily[$date]=($daily[$date]??0)+1;$tokens[$appointment->id]=$daily[$date];}
  }
  foreach($submissions as $submission)$submission->setAttribute('token_no',$tokens[$submission->id]??null);
  return view('one-w.appointments',compact('submissions','list'));
 }
 public function store(Request $request,OneWindowRequest $submission){
  $data=$request->validate(['appointment_date'=>'required|date_format:Y-m-d|after_or_equal:today','appointment_time'=>'required|date_format:H:i','revision'=>'required|integer|min:1','appointment_version'=>'required|integer|min:0']);
  $changed=DB::transaction(function()use($request,$submission,$data){
   $locked=OneWindowRequest::lockForUpdate()->findOrFail($submission->id);
   abort_unless($locked->revision===(int)$data['revision'] && $locked->appointment_version===(int)$data['appointment_version'],409,'This request has changed. Reload before booking.');
   abort_unless($this->ready()->whereKey($locked->id)->exists(),409,'All three section reports must be submitted before booking.');
   $hadBooking=(bool)$locked->next_appointment_date;
   $same=$hadBooking && $locked->next_appointment_date===$data['appointment_date'] && substr($locked->next_appointment_time??'',0,5)===$data['appointment_time'];
   if($same)return (bool)$locked->appointment_rescheduled;
   $version=$locked->appointment_version+1;
   $rescheduled=$hadBooking || (bool)$locked->appointment_rescheduled;
   $locked->update(['next_appointment_date'=>$data['appointment_date'],'next_appointment_time'=>$data['appointment_time'],'appointment_version'=>$version,'appointment_rescheduled'=>$rescheduled]);
   DB::table('request_appointment_history')->insert(['request_id'=>$locked->id,'revision'=>$locked->revision,'version'=>$version,'appointment_date'=>$data['appointment_date'],'appointment_time'=>$data['appointment_time'],'clerk_userid'=>$request->user()->id,'created_at'=>now()]);
   return $rescheduled;
  });
  return redirect()->route('one-w.appointments.index',['list'=>$changed?'rescheduled':'booked'])->with('success',$changed?'Appointment rescheduled.':'Appointment booked.');
 }
}
