<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
//---------- Models -------------
use App\Models\User;
use App\Models\CountryMaster;
use App\Models\UserRoleMaster;
use App\Models\UserTypeMaster;
//*************Traits****************************
use \App\Traits\Validation;
//*************Services****************************
use App\Services\ClientsServices;

class ClientsController extends Controller {

    protected $ClientsServices;

    use Validation;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(ClientsServices $ClientsServices) {
        $this->middleware('auth');
        $this->ClientsServices = $ClientsServices;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {


        $data = [];
        return view('Clients.index', $data);
    }

    public function list(Request $request) {
        $data = $this->ClientsServices->user_list($request);
        return array(
            'current_page' => (int) $request->page_number,
            'total_records' => (int) $data['total_records'],
            'html' => view('Clients.list', $data)->render()
        );
    }

    public function edit(Request $request) {

        $data = $this->ClientsServices->user_details($request);
        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['role'] = UserRoleMaster::where('status', 1)->orderBy('user_role_name', 'desc')->get();
        $data['UserTypeMaster'] = UserTypeMaster::where('status', 1)->orderBy('user_type_name', 'asc')->get();
        return view('Clients.edit', $data);
    }

    public function add(Request $request) {
        $data['results'] = [];

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['role'] = UserRoleMaster::where('status', 1)->orderBy('user_role_name', 'desc')->get();
        $data['UserTypeMaster'] = UserTypeMaster::where('status', 1)->orderBy('user_type_name', 'asc')->get();

        return view('Clients.edit', $data);
    }

    public function save(Request $request) {

        $validator = $this->ClientSaveValidate($request);

        if ($validator->fails()) {

            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 422);
        } 
        /*
          $data = $this->ClientsServices->save_user($request);
          echo json_encode($data); */

        echo json_encode(array('status' => false, 'message' => "Sorry, I am working on that"));
    }

    public function delete_record(Request $request) {

        $id = decrypt_data($request->id);

        User::where('id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }
}
