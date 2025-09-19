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
use App\Models\VerificationType;
//*************Traits****************************
use \App\Traits\Validation;
//*************Services****************************
use App\Services\VendorsServices;

class VendorsController extends Controller {

    protected $VendorsServices;

    use Validation;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(VendorsServices $VendorsServices) {
        $this->middleware('auth');
        $this->VendorsServices = $VendorsServices;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {


        $data = [];
        return view('Vendors.index', $data);
    }

    public function list(Request $request) {
        $data = $this->VendorsServices->user_list($request);
        return array(
            'current_page' => (int) $request->page_number,
            'total_records' => (int) $data['total_records'],
            'html' => view('Vendors.list', $data)->render()
        );
    }

    public function edit(Request $request) {
        $data = $this->VendorsServices->user_details($request);
        if (empty($data['results'])) {
            return redirect('/vendors')->with('back_message', 'You are not authorized to access this page.');
        }

        $vendor_user_id = decrypt_data($request->i);

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['role'] = UserRoleMaster::where('status', 1)->orderBy('user_role_name', 'desc')->get();
        $data['UserTypeMaster'] = UserTypeMaster::where('status', 1)->orderBy('user_type_name', 'asc')->get();
        $data['VerificationType'] = VerificationType::
                leftJoin('user_verification_type', function ($join) use ($vendor_user_id) {
                    $join->on('verification_type.id', '=', 'user_verification_type.verification_type_id')
                    ->where('user_verification_type.user_id', $vendor_user_id);
                })
                ->where('verification_type.status', 1)
                ->orderBy('verification_type.id', 'asc')
                ->select('verification_type.*', 'user_verification_type.price')
                ->get();
        return view('Vendors.edit', $data);
    }

    public function add(Request $request) {
        $data['results'] = [];

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['role'] = UserRoleMaster::where('status', 1)->orderBy('user_role_name', 'desc')->get();
        $data['UserTypeMaster'] = UserTypeMaster::where('status', 1)->orderBy('user_type_name', 'asc')->get();
        $data['VerificationType'] = VerificationType::where('status', 1)->orderBy('id', 'asc')->select('verification_type.*', '0 as price')->get();

        return view('Vendors.edit', $data);
    }

    public function save(Request $request) {

        $validator = $this->VendorSaveValidate($request);

        if ($validator->fails()) {

            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 422);
        }

        $data = $this->VendorsServices->save_user($request);
        echo json_encode($data);
    }

    public function delete_record(Request $request) {

        $id = decrypt_data($request->id);

        UserProfile::where('user_id', $id)->delete();
        User::where('id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }
}
