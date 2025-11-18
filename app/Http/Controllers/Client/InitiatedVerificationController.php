<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Models****************************
use App\Models\CasePackage;
use App\Models\ClientLocation;
use App\Models\SubClientLocations;
use App\Models\SubClientPackages;
use App\Models\CaseCheckMasters;
use App\Models\ClientChecksPackages;
//*************Services****************************
use App\Services\InitiateVerificationServices;

//*************Traits****************************


class InitiatedVerificationController extends Controller {

    protected $InitiateVerificationServices;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(InitiateVerificationServices $InitiateVerificationServices) {
        $this->middleware('client');
        $this->InitiateVerificationServices = $InitiateVerificationServices;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {
        return view('Client.initiate_verification.index');
    }

    public function list(Request $request) {
        $data = $this->InitiateVerificationServices->user_list($request);
        return array(
            'current_page' => (int) $request->page_number,
            'total_records' => (int) $data['total_records'],
            'html' => view('Client.initiate_verification.list', $data)->render()
        );
    }

    public function initiation_doc(Request $request) {

        $data['users'] = $users = getCurrentUserProfile();

        $ClientPackagesSelected = ClientChecksPackages::join('case_package', 'case_package.id', '=', 'client_checks_packages.case_package_id')
                        ->where('user_id', $users->id)->where('type', 1)->select('case_package.*', 'client_checks_packages.case_package_id')->get();

        $data['ClientPackagesSelected'] = $ClientPackagesSelected;

        foreach ($ClientPackagesSelected as $row) {
            $id = $row->id;
            $row->access = \App\Models\CasePackageAccess::join('case_check_masters', 'case_check_masters.id', '=', 'case_package_access.case_check_masters_id')
                            ->where('case_package_access.case_package_id', $id)->where('case_package_access.is_checked', 1)
                            ->select('case_check_masters.case_check_name', 'case_check_masters.id', 'case_package_access.price')->get();
        }

        $data['ClientLocation'] = $ClientLocation = ClientLocation::where('client_id', $users->id)->where('is_deleted', 0)->where('status', 1)->get();

        $data['single_case_with_upload_document'] = 0;
        return view('Client.initiate_verification.initiation_doc', $data);
    }

    public function candidate_form(Request $request) {

        $case_type = $request->case_type;
        $data['users'] = $users = getCurrentUserProfile();
        $data['ClientLocation'] = $ClientLocation = ClientLocation::where('client_id', $users->id)->where('is_deleted', 0)->where('status', 1)->get();

        if (in_array($case_type, [0, 1])) {
            $data['single_case_with_upload_document'] = $case_type;
            return array(
                'html' => view('Client.initiate_verification.check.single_candidate_form', $data)->render()
            );
        }
        if (in_array($case_type, [2, 3])) {
            $data['multiple_case_with_upload_document'] = $case_type;
            return array(
                'html' => view('Client.initiate_verification.check.bulk_candidate_form', $data)->render()
            );
        }
    }

    public function single_case_collect_document(Request $request) {

        $data['users'] = $users = getCurrentUserProfile();

        $ClientPackagesSelected = ClientChecksPackages::join('case_package', 'case_package.id', '=', 'client_checks_packages.case_package_id')
                        ->where('user_id', $users->id)->where('type', 1)->select('case_package.*', 'client_checks_packages.case_package_id')->get();

        $data['ClientPackagesSelected'] = $ClientPackagesSelected;

        foreach ($ClientPackagesSelected as $row) {
            $id = $row->id;
            $row->access = \App\Models\CasePackageAccess::join('case_check_masters', 'case_check_masters.id', '=', 'case_package_access.case_check_masters_id')
                            ->where('case_package_access.case_package_id', $id)->where('case_package_access.is_checked', 1)
                            ->select('case_check_masters.case_check_name', 'case_check_masters.id', 'case_package_access.price')->get();
        }

        $data['ClientLocation'] = $ClientLocation = ClientLocation::where('client_id', $users->id)->where('is_deleted', 0)->where('status', 1)->get();

        $data['single_case_with_upload_document'] = 0;
        return view('Client.initiate_verification.edit', $data);
    }

    public function save_single_case_collect_document(Request $request) {



        if ($request->initiate_type == 2 || $request->initiate_type == 3) {
            $results = $this->InitiateVerificationServices->save_multiple_case_collect_document($request);
        } else {
            if ($request->pricing_type == 1 || $request->pricing_type == 4) {
                $results = $this->InitiateVerificationServices->save_user($request);
            }
            if ($request->pricing_type == 2) {
                $results = $this->InitiateVerificationServices->save_check_user($request);
            }
        }



        return response()->json($results);
    }

    public function single_case_collect_with_document_upload(Request $request) {

        $data['users'] = $users = getCurrentUserProfile();

        $ClientPackagesSelected = ClientChecksPackages::join('case_package', 'case_package.id', '=', 'client_checks_packages.case_package_id')
                        ->where('user_id', $users->id)->where('type', 1)->select('case_package.*', 'client_checks_packages.case_package_id')->get();

        $data['ClientPackagesSelected'] = $ClientPackagesSelected;

        foreach ($ClientPackagesSelected as $row) {
            $id = $row->id;
            $row->access = \App\Models\CasePackageAccess::join('case_check_masters', 'case_check_masters.id', '=', 'case_package_access.case_check_masters_id')
                            ->where('case_package_access.case_package_id', $id)->where('case_package_access.is_checked', 1)
                            ->select('case_check_masters.case_check_name', 'case_check_masters.id', 'case_package_access.price')->get();
        }

        $data['ClientLocation'] = $ClientLocation = ClientLocation::where('client_id', $users->id)->where('is_deleted', 0)->where('status', 1)->get();

        $data['ClientLocation'] = $ClientLocation = ClientLocation::where('client_id', $users->id)->where('is_deleted', 0)->where('status', 1)->get();

        $data['single_case_with_upload_document'] = 1;
        return view('Client.initiate_verification.edit', $data);
    }

    public function check_pricing_type(Request $request) {
        $data['users'] = $users = getCurrentUserProfile();

        $CLIENT_USER_ID = getCurrentUser()['id'];

        $selectedType = $request->selectedType;

        if ($selectedType == 1) {

            $ClientPackagesSelected = ClientChecksPackages::join('case_package', 'case_package.id', '=', 'client_checks_packages.case_package_id')
                            ->where('user_id', $users->id)->where('type', 1)->select('case_package.*', 'client_checks_packages.case_package_id')->get();

            $data['ClientPackagesSelected'] = $ClientPackagesSelected;

            foreach ($ClientPackagesSelected as $row) {
                $id = $row->id;
                $row->access = \App\Models\CasePackageAccess::join('case_check_masters', 'case_check_masters.id', '=', 'case_package_access.case_check_masters_id')
                                ->where('case_package_access.case_package_id', $id)->where('case_package_access.is_checked', 1)
                                ->select('case_check_masters.case_check_name', 'case_check_masters.id', 'case_package_access.price')->get();
            }


            return array(
                'html' => view('Client.initiate_verification.check.package', $data)->render()
            );
        } else {
            $CaseCheckMasters = ClientChecksPackages::
                    join('case_check_masters', 'case_check_masters.id', '=', 'client_checks_packages.case_check_masters_id')
                    ->where('client_checks_packages.user_id', $CLIENT_USER_ID)->where('type', 2)
                    ->select('client_checks_packages.*',
                            'case_check_masters.category_name',
                            'case_check_masters.case_check_name',
                            'case_check_masters.check_code',
                            'case_check_masters.category_id',
                    )->groupBy('client_checks_packages.case_check_masters_id')
                    ->get();
 
            $grouped = [];
            foreach ($CaseCheckMasters as $item) {
                $catId = $item['category_name'];
                $grouped[$catId][] = $item;
            }

            $data['CaseCheckMasters'] = $grouped;

            return array(
                'html' => view('Client.initiate_verification.check.list', $data)->render()
            );
        }
    }

    public function multiple_case_collect_document(Request $request) {

        $data['users'] = $users = getCurrentUserProfile();

        $ClientPackagesSelected = ClientChecksPackages::join('case_package', 'case_package.id', '=', 'client_checks_packages.case_package_id')
                        ->where('user_id', $users->id)->where('type', 1)->select('case_package.*', 'client_checks_packages.case_package_id')->get();

        $data['ClientPackagesSelected'] = $ClientPackagesSelected;

        foreach ($ClientPackagesSelected as $row) {
            $id = $row->id;
            $row->access = \App\Models\CasePackageAccess::join('case_check_masters', 'case_check_masters.id', '=', 'case_package_access.case_check_masters_id')
                            ->where('case_package_access.case_package_id', $id)->where('case_package_access.is_checked', 1)
                            ->select('case_check_masters.case_check_name', 'case_check_masters.id', 'case_package_access.price')->get();
        }

        $data['ClientLocation'] = $ClientLocation = ClientLocation::where('client_id', $users->id)->where('is_deleted', 0)->where('status', 1)->get();

        //$data['ClientLocation'] = $ClientLocation = ClientLocation::where('client_id', $users->id)->where('is_deleted', 0)->where('status', 1)->get();

        $data['multiple_case_with_upload_document'] = 0;
        return view('Client.initiate_verification.bulk_edit', $data);
    }

    public function upload_candidate_csv(Request $request) {

        $data['users'] = $users = getCurrentUserProfile();
        $data = $this->InitiateVerificationServices->upload_candidate_csv_record($request);
        echo json_encode($data);
    }

    public function get_candidate_csv_record(Request $request) {

        $data['users'] = $users = getCurrentUserProfile();
        $data = $this->InitiateVerificationServices->get_candidate_csv_record_list($request);

        return array(
            'html' => view('Client.initiate_verification.temporary_candidate_list', $data)->render()
        );
    }

    public function save_multiple_case_collect_document(Request $request) {

        $results = $this->InitiateVerificationServices->save_multiple_case_collect_document($request);

        return response()->json($results);
    }

    public function get_candidate_details(Request $request) {

        $results = $this->InitiateVerificationServices->get_candidate_details($request);

        return response()->json($results);
    }

    public function save_candidate(Request $request) {

        $results = $this->InitiateVerificationServices->save_candidate($request);

        return response()->json($results);
    }

    public function delete_temporary_candidate(Request $request) {

        $results = $this->InitiateVerificationServices->delete_temporary_candidate($request);

        return response()->json($results);
    }
}
