<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Auth;
// ------------ Model ------------------
use App\Models\Admin;
use App\Models\ManageCaseRegister;
use App\Models\RegisterUser;
use App\Models\MasterUserType;
use App\Models\CountryMaster;
use App\Models\StateMaster;
use App\Models\CityMaster;

//---------- Models -------------



class MasterServicees {

    /**
     * {@inheritDoc}
     */
    public function getState($request) {

        $country_id = $request->country_id;


        $results = StateMaster::where('country_id', $country_id)
                ->where('status', 0)
                ->orderBy('state_master.state_name', 'asc')
                ->select(
                        'state_master.*'
                )
                ->get();
        $data['results'] = $results;
        return $data;
    }

    public function getCity($request) {

        $state_id = $request->state_id;
        $results = CityMaster::where('state_id', $state_id)
                ->where('status', 0)
                ->orderBy('city_master.city_name', 'asc')
                ->select(
                        'city_master.*'
                )
                ->get();
        $data['results'] = $results;
        return $data;
    }
}
