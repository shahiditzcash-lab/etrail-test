<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Model****************************
use App\Models\User;
use App\Models\UserProfile;
use App\Models\CandidateInfo;
use App\Models\CandidateInfoEmployeement;
use App\Models\CandidateInfoEducation;
use App\Models\CandidateInfoReferenceVerification;
use App\Models\CandidatePercentage;

//*************Services****************************
use App\Services\CandidateFormServices;

//*************Traits****************************


class FormController extends Controller {

    protected $CandidateFormServices;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(CandidateFormServices $CandidateFormServices) {
        $this->middleware('candidate');
        $this->CandidateFormServices = $CandidateFormServices;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {

        $user_id = Auth::user()->id;

        $data['user'] = Auth::user();
        $data['user_profile'] = UserProfile::where('user_id', $user_id)->first();

        return view('Candidate.personal_info', $data);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function preview(Request $request) {

        $user_id = Auth::user()->id;

        $data['user'] = Auth::user();
        $data['user_profile'] = UserProfile::where('user_id', $user_id)->first();
        $data['results'] = CandidateInfo::where('user_id', $user_id)->first();

        $data['CandidateInfoEducation'] = $CandidateInfoEducation = CandidateInfoEducation::where('user_id', $user_id)->get();
        $data['CandidateInfoEmployeement'] = $CandidateInfoEmployeement = CandidateInfoEmployeement::where('user_id', $user_id)->get();
        $data['CandidateInfo'] = CandidateInfo::where('user_id', $user_id)->first();

        $data['CandidateInfoReferenceVerification'] = $CandidateInfoReferenceVerification = CandidateInfoReferenceVerification::where('user_id', $user_id)->get();
 
        return view('Candidate.preview', $data);
    }

    public function personal_info_save(Request $request) {


        $results = $this->CandidateFormServices->save_personal_info($request);
        return response()->json($results);
    }
}
