<?php
namespace App\Services;
use App\Models\OneWindowRequest;
use Illuminate\Support\Facades\DB;
class SectionSubmissionService {
 public function record(OneWindowRequest $submission, string $role, int $userId, ?string $remarks = null): void {
  DB::table('request_section_submissions')->upsert([[
   'request_id'=>$submission->id, 'revision'=>$submission->revision, 'section_role'=>$role,
   'submitted_by'=>$userId, 'remarks'=>$remarks, 'submitted_at'=>now(),
  ]], ['request_id','revision','section_role'], ['submitted_by','remarks','submitted_at']);
 }
}
