<?php


namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Model****************************
use App\Models\InitiateCheck;
use App\Models\CountryMaster;
use App\Models\CandidateInfoReferenceVerification;
 //*************************************************
//*************Services****************************
use App\Services\CandidateFormServices;

//*************Traits****************************


class RefernceVerificationController extends Controller {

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

        $data['user_id'] = $user_id = Auth::user()->id;

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['country_id'] = '';

        $data['CandidateInfoReferenceVerification'] = $CandidateInfoReferenceVerification = CandidateInfoReferenceVerification::where('user_id', $user_id)->get();


        if (count($CandidateInfoReferenceVerification) >=1) {
            return view('Candidate.refrence_verification_fill_out_by_employee', $data);
        } else {
            $data['Education'] = $Education = InitiateCheck::join('client_checks_packages', 'client_checks_packages.id', '=', 'initiate_check.case_check_ids')
                    ->join('case_check_masters', 'case_check_masters.id', '=', 'client_checks_packages.case_check_masters_id')
                    ->where('initiate_check.pricing_type', 2)
                    ->where('initiate_check.user_id', $user_id)
                    ->whereIn('case_check_masters.category_name', ['Reference'])
                    ->select('initiate_check.*')
                    ->first();

            return view('Candidate.refrence_verification', $data);
        }
    }

    public function refrence_verification_save(Request $request) {

        $results = $this->CandidateFormServices->refrence_verification_save($request);

        return response()->json($results);
    }
}
