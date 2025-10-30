<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Model****************************
use App\Models\InitiateCheck;
use App\Models\CountryMaster;
use App\Models\CandidateInfoEducation;
//*************************************************
//*************Services****************************
use App\Services\CandidateFormServices;

//*************Traits****************************


class EductionController extends Controller {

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

        $data['CandidateInfoEducation'] = $CandidateInfoEducation = CandidateInfoEducation::where('user_id', $user_id)->get();

        if (count($CandidateInfoEducation) >=1) {
            return view('Candidate.education_fill_out_by_employee', $data);
        } else {
            $data['Education'] = $Education = InitiateCheck::join('client_checks_packages', 'client_checks_packages.id', '=', 'initiate_check.case_check_ids')
                    ->join('case_check_masters', 'case_check_masters.id', '=', 'client_checks_packages.case_check_masters_id')
                    ->where('initiate_check.pricing_type', 2)
                    ->where('initiate_check.user_id', $user_id)
                    ->whereIn('case_check_masters.category_name', ['Education'])
                    ->select('initiate_check.*')
                    ->first();

            return view('Candidate.education', $data);
        }
    }

    public function education_save(Request $request) {

        /*   $validator = $this->PermanentAddressValidate($request);

          if ($validator->fails()) {
          return response()->json([
          'status' => 'error',
          'errors' => $validator->errors()
          ], 400);
          }
         */
        $results = $this->CandidateFormServices->education_save($request);

        return response()->json($results);
    }
}
