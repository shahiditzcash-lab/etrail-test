<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
//---------- Models -------------
use App\Models\User;
use App\Models\UserProfile;
use App\Models\CountryMaster;
use App\Models\UserRoleMaster;
use App\Models\UserTypeMaster;
//*************Traits****************************
use \App\Traits\Validation;
//*************Services****************************
use App\Services\UserServices;

class UsersController extends Controller {

    protected $UserServices;

    use Validation;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(UserServices $UserServices) {
        $this->middleware('auth');
        $this->UserServices = $UserServices;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {


        $data = [];
        return view('User.index', $data);
    }

    public function list(Request $request) {
        $data = $this->UserServices->user_list($request);
        return array(
            'current_page' => (int) $request->page_number,
            'total_records' => (int) $data['total_records'],
            'html' => view('User.list', $data)->render()
        );
    }

    public function edit(Request $request) {
        $data = $this->UserServices->user_details($request);
        
        if (empty($data['results'])) {
            return redirect('/users')->with('back_message', 'You are not authorized to access this page.');
        }

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['role'] = UserRoleMaster::where('status', 1)->orderBy('user_role_name', 'desc')->get();
        $data['UserTypeMaster'] = UserTypeMaster::where('status', 1)->orderBy('user_type_name', 'asc')->get();
        return view('User.edit', $data);
    }

    public function add(Request $request) {
        $data['results'] = [];

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['role'] = UserRoleMaster::where('status', 1)->orderBy('user_role_name', 'desc')->get();
        $data['UserTypeMaster'] = UserTypeMaster::where('status', 1)->orderBy('user_type_name', 'asc')->get();

        return view('User.edit', $data);
    }

    public function save(Request $request) {

        $validator = $this->UserSaveValidate($request);

        if ($validator->fails()) {

            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 422);
        }
        $data = $this->UserServices->save_user($request);
        echo json_encode($data);
    }

    public function delete_record(Request $request) {

        $id = decrypt_data($request->id);

        UserProfile::where('user_id', $id)->delete();
        User::where('id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }
}
