<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Model****************************
use App\Models\UserProfile;
use App\Models\CandidatePercentage;
//*************Services****************************
use App\Services\DashboardServices;

//*************Traits****************************


class DashboardController extends Controller {

    protected $DashboardServices;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(DashboardServices $DashboardServices) {
        $this->middleware('candidate');
        $this->DashboardServices = $DashboardServices;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {

        $user_id = Auth::user()->id;

        $checkExists = CandidatePercentage::where('user_id', $user_id)->count();

        if ($checkExists == 0) {

            $getPermissionModule = getPermissionCategoryCandidate();
            $arrayObject[] = array('module_name' => 'Signature', 'given_percentage' => 100);
            $arrayObject[] = array('module_name' => 'Personal Info', 'given_percentage' => 100);

            if (!empty($getPermissionModule) && in_array('Identity', $getPermissionModule)) {
                $arrayObject[] = array('module_name' => 'National ID', 'given_percentage' => 100);
            }
            if (!empty($getPermissionModule) && (in_array('Home Address', $getPermissionModule) || in_array('Police', $getPermissionModule) || in_array('Police', $getPermissionModule))) {
                $arrayObject[] = array('module_name' => 'Parmanent Address', 'given_percentage' => 100);
                $arrayObject[] = array('module_name' => 'Present Address', 'given_percentage' => 100);
            }
            if (!empty($getPermissionModule) && in_array('Education', $getPermissionModule)) {
                $arrayObject[] = array('module_name' => 'Education', 'given_percentage' => 100);
            }
            if (!empty($getPermissionModule) && in_array('Employment', $getPermissionModule)) {
                $arrayObject[] = array('module_name' => 'Employment', 'given_percentage' => 100);
            }
            if (!empty($getPermissionModule) && in_array('Reference', $getPermissionModule)) {
                $arrayObject[] = array('module_name' => 'Reference', 'given_percentage' => 100);
            }
            foreach ($arrayObject as $row) {
                $CandidatePercentage = new CandidatePercentage();
                $CandidatePercentage->user_id = $user_id;
                $CandidatePercentage->module_name = $row['module_name'];
                $CandidatePercentage->given_percentage = $row['given_percentage'];
                $CandidatePercentage->completed_percetage = 0;
                $CandidatePercentage->save();
            }
        }

      $data['CandidatePercentage'] = $CandidatePercentage = CandidatePercentage::where('user_id', $user_id)->get()->toArray();
//        $data['label'] = [];
//        $data['completed_percetage'] = [];
//        if (!empty($CandidatePercentage)) {
//            $data['label'] = array_column($CandidatePercentage, 'module_name');
//            $data['completed_percetage'] = array_column($CandidatePercentage, 'completed_percetage');
//        }



        $data['userProfile'] = getCurrentUserProfile();
 

        return view('Dashboard.Candidate.index', $data);
    }

    public function save_signature(Request $request) {

        $results = $this->DashboardServices->SaveSignature($request);
        return response()->json($results);
    }

}
