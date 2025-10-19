<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;
use Session;
//*************Services****************************
use App\Services\AuthServices;
//*************Traits****************************
use \App\Traits\Validation;

class LoginController extends Controller {

    protected $AuthServices;

    use AuthenticatesUsers;
    use Validation;

    /*
      |--------------------------------------------------------------------------
      | Login Controller
      |--------------------------------------------------------------------------
      |
      | This controller handles authenticating users for the application and
      | redirecting them to your home screen. The controller uses a trait
      | to conveniently provide its functionality to your applications.
      |
     */

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(AuthServices $AuthServices) {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
        $this->AuthServices = $AuthServices;
    }

    public function index(Request $request) {

        $user = Auth::user(); // NOT Auth::user()
        if (!empty(Auth::user())) {
            return redirect('/dashboard');
        } else {
            return view('auth/login');
        }
    }
    public function candidate_login(Request $request) {

        $user = Auth::user(); // NOT Auth::user()
        if (!empty(Auth::user())) {
            return redirect('/dashboard');
        } else {
            return view('auth/candidate_login');
        }
    }

    public function loginPost(Request $request) {

        $email = $request->email;
        $password = $request->password;
        $validator = $this->loginValidate($request);

        if ($validator->fails()) {
            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 400);
        }

        $results = $this->AuthServices->checkLoginRole($validator, $request);
        return response()->json($results);
    }
    
    public function candidateLoginPost(Request $request) {

        
        
        $username = $request->username;
        $password = $request->password;
        
        
        $validator = $this->candidateLoginValidate($request);

        if ($validator->fails()) {
            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 400);
        }

        $results = $this->AuthServices->checkCandidateLoginRole($validator, $request);
        return response()->json($results);
    }

   
}
