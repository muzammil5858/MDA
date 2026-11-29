<?php
namespace App\Http\Controllers;
use App\Models\Otp;
use App\Models\AuthorizedLoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
class RegistrationCodesController extends Controller {
 public function index(Request $request){
  abort_unless($request->user()->hasRole('front-desk'),403);
  $entries=Otp::where('purpose','registration')->whereNotNull('cnic')->latest('updated_at')->paginate(10);
  foreach($entries as $entry){
   $entry->setAttribute('display_temporary_password',null);
   $registration=AuthorizedLoginRequest::whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?",[str_replace(['-',' '],'',$entry->cnic)])->latest('id')->first();
   if($registration?->confirmation_status==='Approved' && $registration->temporary_password){
    $user=User::whereRaw("REPLACE(REPLACE(cnic, '-', ''), ' ', '') = ?",[str_replace(['-',' '],'',$entry->cnic)])->first();
    try{$password=Crypt::decryptString($registration->temporary_password);
     if($user && $user->must_change_password && Hash::check($password,$user->password))$entry->setAttribute('display_temporary_password',$password);
    }catch(\Illuminate\Contracts\Encryption\DecryptException $e){ /* Unavailable credentials stay hidden. */ }
   }
  }
  return response()->view('desk.registration-codes',compact('entries'))->header('Cache-Control','private, no-store, max-age=0')->header('Pragma','no-cache');
 }
}
