<?php
namespace App\Http\Controllers;
use App\Models\OneWindowRequest;use Illuminate\Http\Request;use Illuminate\Support\Facades\DB;use Illuminate\Support\Facades\Storage;
class TownPlanningReportController extends Controller {
 private function check(Request $r,OneWindowRequest $s):void{abort_unless($r->user()->hasRole('town_planner'),403);abort_unless($s->record_clerk_status==='approved' && in_array($s->current_stage,['HDM','Section Reports'],true),404);}
 public function edit(Request $request,OneWindowRequest $submission){$this->check($request,$submission);$row=DB::table('request_town_reports')->where(['request_id'=>$submission->id,'revision'=>$submission->revision,'user_id'=>$request->user()->id])->first();$draft=$row ? ['fields'=>array_map(fn($field)=>$row->{$field}, \App\Models\TownPlanningReport::FIELDS),'status'=>$row->status,'action_date'=>$row->action_date,'remarks'=>$row->remarks] : null;return view('one-w.town-report',compact('submission','draft'));}
 public function save(Request $request,OneWindowRequest $submission){
 $this->check($request,$submission);$data=$request->validate(['revision'=>'required|integer|min:1','final'=>'required|boolean','fields'=>'present|array|max:29','fields.*'=>'nullable|string|max:5000','status'=>($request->boolean('final')?'required':'nullable').'|in:approved,disapproved','action_date'=>($request->boolean('final')?'required':'nullable').'|date_format:Y-m-d','remarks'=>'nullable|string|max:5000','attachment'=>'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240']);
 $path=null;$old=null;
 try{DB::transaction(function()use($request,$submission,$data,&$path,&$old){$s=OneWindowRequest::lockForUpdate()->findOrFail($submission->id);$this->check($request,$s);abort_unless($s->revision===(int)$data['revision'],409,'Request changed. Reload the report.');$keys=['request_id'=>$s->id,'revision'=>$s->revision,'user_id'=>$request->user()->id];$row=DB::table('request_town_reports')->where($keys)->first();abort_if($row?->submitted_at,409,'Report already submitted.');$old=$row?->attachment;
 if($request->hasFile('attachment')){$path=$request->file('attachment')->store('one-window/town-reports','local');if(!$path)throw new \RuntimeException('Unable to save attachment.');}
 $payload=collect($data)->only(['status','action_date','remarks'])->all();
 foreach(\App\Models\TownPlanningReport::FIELDS as $index=>$field){$value=$data['fields'][$index]??null;$payload[$field]=$value===''?null:$value;}
 foreach(['initial_sector_drawing_date','plot_plan_drawing_date'] as $dateField){if(!empty($payload[$dateField]) && !\Validator::make(['date'=>$payload[$dateField]],['date'=>'date_format:Y-m-d'])->passes())throw \Illuminate\Validation\ValidationException::withMessages([$dateField=>'Enter a valid date.']);}
 DB::table('request_town_reports')->updateOrInsert($keys,$payload+['attachment'=>$path?:$old,'submitted_at'=>$request->boolean('final')?now():null,'created_at'=>$row?->created_at??now(),'updated_at'=>now()]);
 if($request->boolean('final'))app(\App\Services\SectionSubmissionService::class)->record($s,'town_planner',$request->user()->id,$data['remarks']??null);
 });}catch(\Throwable $e){if($path)Storage::disk('local')->delete($path);throw $e;}if($path && $old)Storage::disk('local')->delete($old);
 return response()->json(['success'=>true,'submitted'=>$request->boolean('final')]);
 }
}
