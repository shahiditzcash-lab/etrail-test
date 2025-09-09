<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;
//---------- Models -------------
use App\Models\RegisterUser;
use App\Models\MasterUserType;
//*************Services****************************
use App\Services\MasterServicees;

class MasterController extends Controller {

    protected $MasterServicees;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(MasterServicees $MasterServicees) {
        $this->middleware('auth');
        $this->MasterServicees = $MasterServicees;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request) {

    }

    public function getState(Request $request) {
        $data = $this->MasterServicees->getState($request);

        $selected_state_id = $request->selected_state_id;
        $data['selected_state_id'] = $selected_state_id;
        return array(
            'html' => view('Masters.states_list', $data)->render()
        );
    }

    public function getCity(Request $request) {
        $data = $this->MasterServicees->getCity($request);
        $data['selected_city_id'] = $request->selected_city_id;
        return array(
            'html' => view('Masters.city_list', $data)->render()
        );
    }
}
