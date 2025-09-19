<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Auth;
// ------------ Model ------------------
use App\Models\User;
use App\Models\UserProfile;
use App\Models\CountryMaster;
use App\Models\UserRoleMaster;
use App\Models\UserTypeMaster;
use App\Models\UserVerificationType;

//---------- Models -------------

class VendorsServices {

    public function user_details($request) {

        $id = decrypt_data($request->i);

        $results = User::join('users_profile', function ($join) {
                    $join->on('users.id', '=', 'users_profile.user_id');
                })
                ->where('users.id', $id)
                ->where('users.role', 5)
                ->orderBy('users.id', 'desc')
                ->select(
                        'users.*',
                        'users_profile.spoc_name',
                        'users_profile.spoc_mobile_number',
                        'users_profile.spoc_email',
                        'users_profile.spoc_location',
                        'users_profile.company_gst'
                )
                ->first();
        if (!empty($results)) {
            if (!empty($results->user_type)) {
                $user_type = json_decode($results->user_type, true); // Convert JSON string to PHP array
                $user_type_array = UserTypeMaster::whereIn('user_type_id', $user_type)->select('user_type_name', 'user_type_id')->get()->toArray();
                $results->user_type_array = !empty($user_type_array) ? array_column($user_type_array, 'user_type_id') : [];
                $results->user_type = !empty($user_type_array) ? array_column($user_type_array, 'user_type_name') : '';
            } else {
                $results->user_type = [];
                $results->user_type_array = [];
            }
        }
        $data['results'] = $results;

        return $data;
    }

    public function user_list($request) {

        $limit = 10;
        $page_number = !empty($request->page_number) ? $request->page_number : 0;
        $page_number = $page_number - 1;
        $offset = $limit * $page_number;

        $search = $request->search;

        $data['results'] = $results = User::join('users_profile', function ($join) {
                    $join->on('users.id', '=', 'users_profile.user_id');
                })
                ->orderBy('users.id', 'desc')
                ->select(
                        'users.id',
                        'users.name',
                        'users.email',
                        'users.mobile',
                        'users.address',
                        'users.user_type',
                        'users.profile_image',
                        'users_profile.spoc_name',
                        'users_profile.spoc_mobile_number',
                        'users_profile.spoc_email',
                        'users_profile.spoc_location',
                        'users_profile.company_gst',
                        'users.user_role',
                        'users.user_type',
                        'users.status',
                )->where(function ($query) use ($search) {
                    if (!empty($search)) {
                        $query->where('users.username', 'like', '%' . $search . '%')
                        ->orWhere('users.name', 'like', '%' . $search . '%')
                        ->orWhere('users.email', 'like', '%' . $search . '%')
                        ->orWhere('users.mobile', 'like', '%' . $search . '%');
                    }
                })
                ->where('users.role', 5)
                ->offset($offset)  // starting point (e.g. 0 for first page)
                ->limit($limit)   // number of records
                ->get();

        foreach ($results as $row) {
            if (!empty($row->user_type)) {
                $user_type = json_decode($row->user_type, true); // Convert JSON string to PHP array
                $user_type_array = UserTypeMaster::whereIn('user_type_id', $user_type)->select('user_type_name')->get()->toArray();
                $row->user_type = !empty($user_type_array) ? array_column($user_type_array, 'user_type_name') : '';
            } else {
                $row->user_type = [];
            }
        }
        $data['results'] = $results;
        $data['total_records'] = count($results);
        return $data;
    }

    public function save_user(Request $request) {


        $edit_id = $request->edit_id;
        $email = $request->email;
        $checkExits = User::where('email', $email)
                ->where(function ($query) use ($edit_id) {
                    if (!empty($edit_id)) {
                        $query->where('id', '!=', $edit_id);
                    }
                })
                ->count();
        if ($checkExits >= 1) {
            return array('status' => false, 'message' => "The Email you entered already exists");
        }
        if (!empty($edit_id)) {
            $dataObject = User::find($edit_id);
        } else {
            $dataObject = new User();
            $dataObject->role = 5;
            $dataObject->created_by = getCurrentUser()['id'];
        }



        $dataObject->username = ucfirst($request->name);
        $dataObject->name = ucfirst($request->name);
        $dataObject->email = $request->email;
        $dataObject->mobile = $request->mobile_number;
        $dataObject->gender = $request->gender;
        $dataObject->status = $request->status;
        $dataObject->address = $request->address;

        if (!empty($request->password)) {
            $dataObject->password = Hash::make($request->password);
        }
        $dataObject->save();

        $user_id = $dataObject->id;

        $UserProfile = UserProfile::where('user_id', $user_id)->first();

        if (empty($UserProfile)) {
            $UserProfile = new UserProfile();
            $UserProfile->client_id = time() . $user_id;
            $UserProfile->user_id = $user_id;
        }
        $UserProfile->spoc_name = $request->spoc_name;
        $UserProfile->spoc_email = $request->spoc_email;
        $UserProfile->spoc_mobile_number = $request->spoc_mobile_number;
        $UserProfile->spoc_location = $request->location;
        $UserProfile->company_gst = $request->gst_no;
        $UserProfile->save();

        $verification_type_id = $request->verification_type_id;
        $verification_type_price = $request->verification_type_price;

        UserVerificationType::where('user_id',$user_id)->delete();
        foreach($verification_type_id as $key=>$value){
            $UserVerificationType = new UserVerificationType();
            $UserVerificationType->user_id = $user_id;
            $UserVerificationType->verification_type_id = $value;
            $UserVerificationType->price = !empty($verification_type_price[$key]) ? $verification_type_price[$key] : 0;
            $UserVerificationType->status = 1;
            $UserVerificationType->save();
        } 

        return array('status' => true, 'message' => "Record Saved successfully");
    }
}
