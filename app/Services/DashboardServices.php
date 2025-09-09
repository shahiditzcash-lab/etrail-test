<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
// ------------ Model ------------------
use App\Models\Admin;
use App\Models\ManageCaseRegister;
use Auth;

class DashboardServices {

    /**
     * {@inheritDoc}
     */
    public function NewCases($request) {
        $total = ManageCaseRegister::whereIn('status', [0, 2, 3])->where('final_form_submit', 1)->count();
        return array('status' => true, 'total' => $total);
    }
}
