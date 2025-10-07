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
use App\Models\CasePackage;
use App\Models\SubClientLocations;
use App\Models\SubClientPackages;
use App\Models\CaseCheckMasters;
use App\Models\ClientChecksPackages;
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

        if (empty($data['results'])) {
            return redirect('/clients')->with('back_message', 'You are not authorized to access this page.');
        }

        $data['CasePackage'] = CasePackage::where('status', 1)->orderBy('case_package_name', 'asc')->get();
        $data['CaseCheckMasters'] = CaseCheckMasters::orderBy('case_check_name', 'asc')->get();
        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();

        $ClientPackagesSelected = ClientChecksPackages::where('user_id', $data['results']->id)->where('type', 1)->get()->toArray();
        $ClientPackagesSelected = !empty($ClientPackagesSelected) ? array_column($ClientPackagesSelected, 'case_package_id') : [];
        $data['ClientPackagesSelected'] = $ClientPackagesSelected;

        $ClientChecksSelected = ClientChecksPackages::join('case_check_masters', 'case_check_masters.id', '=', 'client_checks_packages.case_check_masters_id')
                ->where('client_checks_packages.user_id', $data['results']->id)->where('client_checks_packages.type', 2)
                /*                ->select(
                  'case_check_masters.*',
                  \DB::raw("TRIM(case_check_masters.case_check_name) AS case_check_name"),
                  'client_checks_packages.*') */
                ->select(
                        'case_check_masters.id as id',
                        \DB::raw("TRIM(case_check_masters.case_check_name) AS case_check_name"),
                        'client_checks_packages.prices',
                        'client_checks_packages.user_id'
                )
                ->get();

        $data['ClientChecksSelected'] = $ClientChecksSelected;

        return view('Clients.edit', $data);
    }

    public function add(Request $request) {
        $data['results'] = [];

        $data['CasePackage'] = CasePackage::where('status', 1)->orderBy('case_package_name', 'asc')->get();
        $data['CaseCheckMasters'] = CaseCheckMasters::orderBy('case_check_name', 'asc')->get();
        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['ClientChecksSelected'] = [];
        $data['ClientPackagesSelected'] = [];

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

        $data = $this->ClientsServices->save_user($request);
        echo json_encode($data);
    }

    public function delete_record(Request $request) {

        $id = decrypt_data($request->id);

        UserProfile::where('user_id', $id)->delete();
        User::where('id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }

    public function save_location(Request $request) {

        $validator = $this->ClientSaveLocationValidate($request);

        if ($validator->fails()) {

            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 422);
        }

        $data = $this->ClientsServices->save_location($request);
        echo json_encode($data);
    }

    public function load_locations(Request $request) {
        $data = $this->ClientsServices->load_locations($request);

        $location_option_html = '';
        if (!empty($data['results'])) {
            foreach ($data['results'] as $row) {

                $location_option_html .= '<option value="' . $row['id'] . '">' . $row['location_name'] . '</option>';
            }
        }
        return array(
            'current_page' => (int) $request->page_number,
            'total_records' => (int) $data['total_records'],
            'html' => view('Clients.location_list', $data)->render(),
            'location_option_html' => $location_option_html
        );
    }

    public function save_location_entry(Request $request) {

        $validator = $this->ClientSaveLocationValidate($request);

        if ($validator->fails()) {

            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 422);
        }

        $data = $this->ClientsServices->save_location_entry($request);
        echo json_encode($data);
    }

    public function save_sub_client(Request $request) {



        $validator = $this->SubClientSaveValidate($request);

        if ($validator->fails()) {

            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 422);
        }

        $data = $this->ClientsServices->save_sub_client($request);

        echo json_encode($data);
    }

    public function delete_location_entry(Request $request) {

        $data = $this->ClientsServices->delete_location_entry($request);
        echo json_encode($data);
    }

    public function delete_location(Request $request) {

        $data = $this->ClientsServices->delete_location($request);
        echo json_encode($data);
    }

    public function load_locations_entry(Request $request) {
        $data = $this->ClientsServices->load_locations_entry($request);
        return array(
            'current_page' => (int) $request->page_number,
            'total_records' => (int) $data['total_records'],
            'html' => view('Clients.location_entry_list', $data)->render()
        );
    }

    public function delete_sub_client(Request $request) {

        $id = decrypt_data($request->id);

        SubClientLocations::where('sub_client_id', $id)->delete();
        SubClientPackages::where('sub_client_id', $id)->delete();
        User::where('id', $id)->delete();

        echo json_encode(array('status' => true, 'message' => "Record Deleted successfully"));
    }

    public function load_sub_client(Request $request) {
        $data = $this->ClientsServices->load_sub_client($request);
        return array(
            'current_page' => (int) $request->page_number,
            'total_records' => (int) $data['total_records'],
            'html' => view('Clients.load_sub_client', $data)->render()
        );
    }

    public function sub_client_details(Request $request) {
        $data = $this->ClientsServices->sub_client_details($request);
        return $data;
    }
}
