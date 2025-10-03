<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;
use Session;
//*************Services****************************
use App\Services\AuthServices;
//*************Traits****************************
use \App\Traits\Validation;

class GeneralController extends Controller {



    public function __construct() {

    }


    public function account_verify(Request $request){

        $user_id= decrypt_data($request->id);

        $user = \App\Models\User::find($user_id);

        if(!empty($user)){
            if(empty($user->is_verify_email)){
                $user->is_verify_email = 1;
                $user->email_verified_at = date('Y-m-d H:i:s');
                $user->save();
                $data['message'] = "Your account has been verified successfully";
                $data['message1'] = "";
                return view('Error.AlreadyVerified',$data);
            }else{
                $data['message'] = "This account has already been verified.";
                $data['message1'] = "No further action is required.";
                return view('Error.AlreadyVerified',$data);
            }
        }else{

        }




    }
}
