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

    public function candidateLoginValidate($request) {
        $validator = Validator::make($request->all(), [
                    'username' => 'required',
                    'password' => 'required',
        ]);
        return $validator;
    }

    public function rolesSaveValidate($request) {
        $validator = Validator::make($request->all(), [
                    'role_name' => 'required'
        ]);
        return $validator;
    }

    public function SavePermissionValidate($request) {
        $validator = Validator::make($request->all(), [
                    'edit_id' => 'required',
                    'role_name' => 'required',
                    'permissions' => 'required',
                    'status' => 'required'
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
        }

        if (!empty($request->profile_image)) {
            $data['profile_image'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validator = Validator::make($request->all(), $data);

        return $validator;
    }

    public function ClientSaveValidate($request) {

        $data = [
            'username' => 'required',
            'company_name' => 'required',
            'company_name' => 'required',
            'status' => 'required|not_in:0',
            'spoc_name' => 'required',
            'spoc_number' => 'required',
            'spoc_designation' => 'required',
            'spoc_location' => 'required',
            'email' => 'required|email',
//            'HR_name' => 'required',
//            'HR_mobile_number' => 'required',
//            'HR_email' => 'required',
//            'HR_designation' => 'required',
            'HR_email' => 'required|email',
            'HR_Head_name' => 'required',
            'HR_Head_mobile_number' => 'required',
        ];

        if (empty($request->edit_id)) {
            $data['password'] = 'required';
        }

        if (!empty($request->company_logo)) {
            $data['company_logo'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validator = Validator::make($request->all(), $data);

        return $validator;
    }

    public function ClientSaveLocationValidate($request) {

        $data = [
            'location_name' => 'required',
            'location_status' => 'required'
        ];

        $validator = Validator::make($request->all(), $data);

        return $validator;
    }

    public function SubClientSaveValidate($request) {

        $data = [
            'sub_client_name' => 'required',
            'sub_client_email' => 'required|email'
        ];

        if (empty($request->sub_client_id)) {
            $data['sub_client_password'] = 'required';
        }

        $validator = Validator::make($request->all(), $data);

        return $validator;
    }

    public function VendorSaveValidate($request) {

        $data = [
            'name' => 'required',
            'email' => 'required|email',
            'status' => 'required|not_in:0',
            'spoc_name' => 'required',
            'spoc_email' => 'required|email'
        ];

        if (empty($request->edit_id)) {
            $data['password'] = 'required';
        }
        $validator = Validator::make($request->all(), $data);
        return $validator;
    }

    public function NationalIDValidate($request) {
        $validator = Validator::make($request->all(), [
                    'addhar_card_number' => 'required|digits:12',
                    'pan_card_number' => 'required|size:10',
        ]);
        return $validator;
    }

    public function PermanentAddressValidate($request) {
        $validator = Validator::make($request->all(), [
                    'postal_code' => 'required|digits:6'
        ]);
        return $validator;
    }

    public function PresentAddressValidate($request) {
        $validator = Validator::make($request->all(), [
                    'postal_code' => 'required|digits:6'
        ]);
        return $validator;
    }
}
