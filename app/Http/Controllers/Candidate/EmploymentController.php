<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Model****************************
use App\Models\InitiateCheck;
use App\Models\CountryMaster;
use App\Models\CandidateInfo;
use App\Models\CandidateInfoEmployeement;
//*************************************************
//*************Services****************************
use App\Services\CandidateFormServices;

//*************Traits****************************

class EmploymentController extends Controller {

    protected $CandidateFormServices;

    public function __construct(CandidateFormServices $CandidateFormServices) {
        $this->middleware('candidate');
        $this->CandidateFormServices = $CandidateFormServices;
    }

    public function index(Request $request) {

        $data['user_id'] = $user_id = Auth::user()->id;

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['country_id'] = '';

        $data['CandidateInfoEmployeement'] = $CandidateInfoEmployeement = CandidateInfoEmployeement::where('user_id', $user_id)->get();
        $data['CandidateInfo'] = CandidateInfo::where('user_id', $user_id)->first();

        if (count($CandidateInfoEmployeement) >= 1) {
            return view('Candidate.employment_fill_out_by_employee', $data);
        } else {
            $data['Results'] = $Education = InitiateCheck::join('client_checks_packages', 'client_checks_packages.id', '=', 'initiate_check.case_check_ids')
                    ->join('case_check_masters', 'case_check_masters.id', '=', 'client_checks_packages.case_check_masters_id')
                    ->where('initiate_check.pricing_type', 2)
                    ->where('initiate_check.user_id', $user_id)
                    ->whereIn('case_check_masters.category_name', ['Employment'])
                    ->select('initiate_check.*')
                    ->first();

            return view('Candidate.employment', $data);
        }
    }

    public function employment_save(Request $request) {
        $results = $this->CandidateFormServices->employment_save($request);
        return response()->json($results);
    }
    public function employment_fresher_save(Request $request) {
        $results = $this->CandidateFormServices->employment_fresher_save($request);
        return response()->json($results);
    }
}
