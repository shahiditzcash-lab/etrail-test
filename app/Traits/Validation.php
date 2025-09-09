<?php

namespace App\Traits;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

trait Validation {

    /**
     * {@inheritDoc}
     */
    public function loginValidate($request) {
        $validator = Validator::make($request->all(), [
                    'email' => 'required',
                    'password' => 'required',
        ]);
        return $validator;
    }

    public function UserSaveValidate($request) {

        $data = [
            'username' => 'required',
            'email' => 'required|email',
            'mobile_number' => 'required',
            'country_id' => 'required|not_in:0',
            'state_id' => 'required|not_in:0',
            'city_id' => 'required|not_in:0',
            'postal_code' => 'required|digits:6',
            'role_id' => 'required|not_in:0',
            'gender' => 'required|not_in:0',
            'status' => 'required|not_in:0',
        ];

        if (empty($request->edit_id)) {
            $data['password'] = 'required';
            $data['cpassword'] = 'required';
        }

        if (!empty($request->profile_image)) {
            $data['profile_image'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validator = Validator::make($request->all(), $data);

        return $validator;
    }
}
