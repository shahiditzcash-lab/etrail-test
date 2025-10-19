<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Model****************************
use App\Models\CountryMaster;
//*************************************************
//*************Services****************************
use App\Services\DashboardServices;

//*************Traits****************************


class PermanentAddressController extends Controller {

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

        $data['country'] = CountryMaster::where('status', 1)->orderBy('country_name', 'desc')->get();
        $data['country_id'] = '';

        return view('Candidate.permanent_address',$data);
    }

}
