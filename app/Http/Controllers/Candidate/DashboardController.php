<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Model****************************
use App\Models\UserProfile;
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

        $data['userProfile'] = getCurrentUserProfile();

        return view('Dashboard.Candidate.index',$data);
    }

    public function save_signature(Request $request) {

          $results = $this->DashboardServices->SaveSignature($request);
           return response()->json($results);
    }

//    public function loadNewCases(Request $request) {
//
//        $results = $this->DashboardServices->NewCases($request);
//
//        return response()->json($results);
//    }
//
//    public function loadWIPCases() {
//
//        echo json_encode(array('status' => true, 'total' => 0));
//        die();
//        //return view('Dashboard.index');
//    }
//
//    public function loadInTatCases() {
//
//        echo json_encode(array('status' => true, 'total' => 0));
//        die();
//        //return view('Dashboard.index');
//    }
//
//    public function loadOutTatCases() {
//
//        echo json_encode(array('status' => true, 'total' => 0));
//        die();
//        //return view('Dashboard.index');
//    }
//
//    public function loadCompletedCases() {
//
//        echo json_encode(array('status' => true, 'total' => 0));
//        die();
//        //return view('Dashboard.index');
//    }
}
