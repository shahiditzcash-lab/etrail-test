<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
//---------- Models -------------
use App\Models\User;
use App\Models\UserProfile;
use App\Models\CountryMaster;
use App\Models\UserRoleMaster;
use App\Models\PermissionsMasters;
use App\Models\UserTypeMaster;
use App\Models\Permissions;
//*************Traits****************************
use \App\Traits\Validation;
//*************Services****************************
use App\Services\RolesClientServices;

class RolesController extends Controller {

    protected $RolesClientServices;

    use Validation;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(RolesClientServices $RolesClientServices) {
        $this->middleware('client');
        $this->RolesClientServices = $RolesClientServices;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {
        $data = [];

        return view('Client.Role.index', $data);
    }

    public function list(Request $request) {
        $data = $this->RolesClientServices->list($request);
        return array(
            'current_page' => (int) $request->page_number,
            'total_records' => (int) $data['total_records'],
            'html' => view('Client.Role.list', $data)->render()
        );
    }

    public function save(Request $request) {
        $validator = $this->rolesSaveValidate($request);
        if ($validator->fails()) {
            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 422);
        }
        $data = $this->RolesClientServices->save($request);
        echo json_encode($data);
    }

    public function save_permission(Request $request) {

        $validator = $this->SavePermissionValidate($request);

        if ($validator->fails()) {
            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 422);
        }
        $data = $this->RolesClientServices->savePermission($request);
        echo json_encode($data);
    }

    public function edit(Request $request) {
        $data = $this->RolesClientServices->details($request);
        if (empty($data)) {
            return redirect('/client/permissions')->with('back_message', 'You are not authorized to access this page.');
        }
        $data['permissionsMaster'] = PermissionsMasters::where('status', 1)->where('module_type', 'Client')->where('status', 1)->get();

        return view('Client.Role.edit', $data);
    }

    /*
      public function edit(Request $request) {
      $data = $this->RolesClientServices->user_details($request);

      if (empty($data['results'])) {
      return redirect('/users')->with('back_message', 'You are not authorized to access this page.');
      }

      $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
      $data['role'] = UserRoleMaster::where('status', 1)->where('display_for', 'client')->orderBy('user_role_name', 'desc')->get();
      $data['UserTypeMaster'] = UserTypeMaster::where('status', 1)->orderBy('user_type_name', 'asc')->get();
      return view('Client.User.edit', $data);
      } */

    public function add(Request $request) {
        $data['results'] = [];

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['role'] = UserRoleMaster::where('status', 1)->where('display_for', 'client')->orderBy('user_role_name', 'desc')->get();
        $data['UserTypeMaster'] = UserTypeMaster::where('status', 1)->orderBy('user_type_name', 'asc')->get();

        return view('Client.User.edit', $data);
    }

    public function delete_record(Request $request) {

        $id = decrypt_data($request->id);

        UserRoleMaster::where('id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }

    public function get_permission(Request $request) {

        $data['permissionsMaster'] = \App\Models\Permissions::where('role_id', $request->role_id)->get();

        echo json_encode(array(
            'html' => view('Client.User.Role.list', $data)->render()
        ));
    }
}
