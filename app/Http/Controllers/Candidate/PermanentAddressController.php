<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Model****************************
use App\Models\CountryMaster;
use App\Models\CandidateInfo;
//*************************************************
//*************Services****************************
use App\Services\CandidateFormServices;
//*************Traits****************************
use \App\Traits\Validation;

class PermanentAddressController extends Controller {

    protected $CandidateFormServices;

    use Validation;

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

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['country_id'] = '';
        $data['user_id'] = $user_id = Auth::user()->id;
        $data['results'] = CandidateInfo::where('user_id', $user_id)->first();

        return view('Candidate.permanent_address', $data);
    }

    public function parmanent_address_save(Request $request) {

        $validator = $this->PermanentAddressValidate($request);

        if ($validator->fails()) {
            return response()->json([
                        'status' => 'error',
                        'errors' => $validator->errors()
                            ], 400);
        }

        $results = $this->CandidateFormServices->parmanent_address_save($request);
        return response()->json($results);
    }
}
