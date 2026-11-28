<?php
namespace App\Services;
use App\Models\OneWindowRequest;
use Illuminate\Support\Facades\DB;
class UserRequestProgress {
 public function get(OneWindowRequest $s):array {
  $reports=DB::table('request_section_submissions')->where('request_id',$s->id)->where('revision',$s->revision)->get()->keyBy('section_role');
  $accepted=$s->record_clerk_status==='approved';$rejected=$s->record_clerk_status==='rejected';
  $steps=[['title'=>'Application Submit','state'=>'done','date'=>$s->created_at],['title'=>'Record Clerk','state'=>$accepted?'done':($rejected?'rejected':'active'),'date'=>$s->record_clerk_reviewed_at,'remarks'=>$rejected?$s->record_clerk_remarks:null]];
  foreach(['town_planner'=>'Town Planning Wing','Accountant'=>'Account Wing','lawyer'=>'Law Wing'] as $role=>$title){$report=$accepted?$reports->get($role):null;$steps[]=['title'=>$title,'state'=>$report?'done':($accepted?'active':'waiting'),'date'=>$report?->submitted_at];}
  $all=$accepted && $reports->whereIn('section_role',['town_planner','Accountant','lawyer'])->count()===3;
  $steps[]=['title'=>'Appointment','state'=>$s->next_appointment_date?'done':($all?'active':'waiting'),'date'=>$s->next_appointment_date,'time'=>$s->next_appointment_time];
  $row=DB::table('request_clerk_documents')->where('request_id',$s->id)->where('revision',$s->revision)->first();$docs=$row?json_decode($row->data,true):[];
  $steps[]=['title'=>'Deposit Slip','state'=>!empty($docs['slips'])?'done':($s->next_appointment_date?'active':'waiting'),'date'=>!empty($docs['slips'])?$row->updated_at:null];
  $witnessComplete=count($docs['witnesses']??[])===2 && isset($docs['decision']);
  $steps[]=['title'=>'Witness','state'=>$witnessComplete ? (($docs['decision']==='accepted')?'done':'rejected') : (!empty($docs['slips'])?'active':'waiting'),'date'=>$witnessComplete?($docs['review_date']??$row->updated_at):null,'remarks'=>$witnessComplete?($docs['remarks']??null):null];
  return $steps;
 }
}
