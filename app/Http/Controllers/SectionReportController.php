<?php
namespace App\Http\Controllers;
use App\Models\OneWindowRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\SectionSubmissionService;
class SectionReportController extends Controller {
 private function authorizeSection(Request $request, OneWindowRequest $submission, string $section): void {
  abort_unless(in_array($section,['town_planner','lawyer'],true) && $request->user()->hasRole($section),403);
  abort_unless($submission->record_clerk_status==='approved' && in_array($submission->current_stage,['HDM','Section Reports'],true),404);
 }
 public function create(Request $request, OneWindowRequest $submission, string $section) {
  $this->authorizeSection($request,$submission,$section);
  if($section==='town_planner')return app(TownPlanningReportController::class)->edit($request,$submission);
  return view('one-w.section-report',compact('submission','section'));
 }
 public function store(Request $request, OneWindowRequest $submission, string $section) {
  $this->authorizeSection($request,$submission,$section);
  $data=$request->validate(['remarks'=>($section==='lawyer'?'nullable':'required').'|string|max:5000','revision'=>'required|integer|min:1']);
  DB::transaction(function() use($request,$submission,$section,$data) {
   $locked=OneWindowRequest::lockForUpdate()->findOrFail($submission->id);
   $this->authorizeSection($request,$locked,$section);
   abort_unless($locked->revision===(int)$data['revision'],409,'This request has changed. Reload it before submitting.');
   if($section==='lawyer' && DB::table('request_section_submissions')->where('request_id',$locked->id)->where('revision',$locked->revision)->where('section_role','lawyer')->exists())return;
   app(SectionSubmissionService::class)->record($locked,$section,$request->user()->id,$data['remarks']??null);
  });
  return redirect()->route('one-w.hdm.index')->with('success','Report submitted successfully.');
 }
 public function track(Request $request, OneWindowRequest $submission) {
  abort_unless($request->user()->hasRole('record-clerk'),403);
  $reports=DB::table('request_section_submissions as reports')->leftJoin('users','users.id','=','reports.submitted_by')
   ->where('reports.request_id',$submission->id)->where('reports.revision',$submission->revision)
   ->select('reports.*','users.name as submitted_name')->get()->keyBy('section_role');
  return view('one-w.section-tracking',compact('submission','reports'));
 }
}
