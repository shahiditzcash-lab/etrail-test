<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
//*************Services****************************
use App\Services\DashboardServices;

//*************Traits****************************


class FormController extends Controller {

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
        return view('Candidate.personal_info');
    }

    public function personal_info_save(Request $request) {

    }
}
