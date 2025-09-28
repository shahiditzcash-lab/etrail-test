<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Auth;
use DB;
// ------------ Model ------------------
use App\Models\User;
use App\Models\UserProfile;
use App\Models\ClientLocation;
use App\Models\ClientLocationEntry;
use App\Models\ClientChecksPackages;
use App\Models\CountryMaster;
use App\Models\UserRoleMaster;
use App\Models\UserTypeMaster;
use App\Models\SubClientLocations;
use App\Models\SubClientPackages;

//---------- Models -------------




class InitiateVerificationServices {

    public function user_list($request) {

        $limit = 10;
        $page_number = !empty($request->page_number) ? $request->page_number : 0;
        $page_number = $page_number - 1;
        $offset = $limit * $page_number;

        $search = $request->search;

        $data['results'] = $results = User::join('users_profile', function ($join) {
                    $join->on('users.id', '=', 'users_profile.user_id');
                })->leftJoin('client_locations','client_locations.id','=','users_profile.locations')

                        ->orderBy('users.id', 'desc')
                ->select(
                        DB::raw('ROW_NUMBER() OVER (ORDER BY users.id) AS sr_no'),
                        'users.id',
                        'users.username',
                        'users.candidate_title',
                        'users.name',
                        'users.email',
                        'users.mobile',
                        'users.address',
                        'users.user_type',
                        'users.profile_image',
                        'users.role',
                        'users.is_verify_email',
                        'users.status',
                        'users.created_at',
                        'client_locations.location_name as locations',
                        'users_profile.date_of_joining',
                        'users_profile.employee_id',
                        'users_profile.department',
                        'users_profile.designation',
                        'users_profile.remark',
                )->where(function ($query) use ($search) {
                    if (!empty($search)) {
                        $query->where('users.username', 'like', '%' . $search . '%')
                        ->orWhere('users.username', 'like', '%' . $search . '%')
                        ->orWhere('users.name', 'like', '%' . $search . '%')
                        ->orWhere('users.email', 'like', '%' . $search . '%')
                        ->orWhere('users.mobile', 'like', '%' . $search . '%')
                        ->orWhere('users_profile.employee_id', 'like', '%' . $search . '%')
                        ->orWhere('users_profile.department', 'like', '%' . $search . '%')
                        ->orWhere('users_profile.designation', 'like', '%' . $search . '%')
                                ;
                    }
                })
                ->where('users.role', 6)
                ->offset($offset)  // starting point (e.g. 0 for first page)
                ->limit($limit)   // number of records
                ->get();

        $data['results'] = $results;
        $data['total_records'] = count($results);
        return $data;
    }

    public function save_user(Request $request) {


        $edit_id = $request->edit_id;
        $email = strtolower($request->candidate_email);
        $password = rand(1111111, 99999999);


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
            $dataObject->role = 6;
            $dataObject->created_by = getCurrentUser()['id'];
            $dataObject->password = $password;
            $dataObject->email_verified_at = null;
        }
        $dataObject->name = ucfirst($request->candidate_name);
        $dataObject->candidate_title = $request->candidate_title;
        $dataObject->email = strtolower($email);
        $dataObject->mobile = $request->candidate_mobile_number;

        $dataObject->user_role = 0;
        $dataObject->status = 1;
        $dataObject->user_type = '';


//        if ($request->hasFile('company_logo')) {
//
//            if (!empty($dataObject->profile_image)) {
//                try {
//                    unlink(public_path("uploads/" . $dataObject->profile_image));
//                } catch (\Exception $e) {
//
//                }
//            }
//            $file = $request->file('company_logo');
//            $filename = time() . rand(111, 999) . '.' . $file->getClientOriginalExtension();
//            $file->move(public_path('uploads/user_profile'), $filename);
//            $dataObject->profile_image = 'user_profile/' . $filename;
//        }

        $dataObject->save();

        $user_id = $dataObject->id;

        $username = "RM" . $user_id . "Etrail";
        $dataObject = User::find($user_id);
        $dataObject->username = $username;
        $dataObject->save();


        $UserProfile = UserProfile::where('user_id', $user_id)->first();

        if (empty($UserProfile)) {
            $UserProfile = new UserProfile();
            $UserProfile->client_id = time() . $user_id;
            $UserProfile->user_id = $user_id;
        }
        $UserProfile->pricing_plan_id = $request->pricing_plan_id;
        $UserProfile->pricing_type = $request->pricing_type;
        $UserProfile->locations = $request->locations;
        $UserProfile->date_of_joining = $request->date_of_joining;
        $UserProfile->employee_id = $request->employee_id;
        $UserProfile->department = $request->department;
        $UserProfile->designation = $dataObject->designation;
        $UserProfile->remark = $request->remark;

        $UserProfile->status = 1;
         $UserProfile->save();

        return array('status' => true, 'message' => "Record Saved successfully", 'user_id' => encrypt_data($user_id));
    }
}
