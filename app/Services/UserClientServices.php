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

//---------- Models -------------



class UserClientServices {

    /**
     * {@inheritDoc}
     */
    public function user_details($request) {

        $id = decrypt_data($request->i);

        $results = User::join('users_role_master', function ($join) {
                    $join->on('users.user_role', '=', 'users_role_master.user_role_id');
                })
                ->where('users.id', $id)
                ->where('users.role', 2)
                ->orderBy('users.id', 'desc')
                ->select(
                        'users.*',
                        'users.pincode as postal_code',
                        'users_role_master.user_role_name',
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


        $user = getCurrentUser();


        $limit = 10;
        $page_number = !empty($request->page_number) ? $request->page_number : 0;
        $page_number = $page_number - 1;
        $offset = $limit * $page_number;

        $search = $request->search;

        $data['results'] = $results = User::join('users_role_master', function ($join) {
                    $join->on('users.user_role', '=', 'users_role_master.user_role_id');
                })
                ->orderBy('users.id', 'desc')
                ->select(
                        'users.id',
                        'users.name',
                        'users.email',
                        'users.mobile',
                        'users.address',
                        'users.gender',
                        'users.user_type',
                        'users.profile_image',
                        'users_role_master.user_role_name',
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
                ->where('users.created_by', $user->id)
                ->whereIn('users.role', [2,7])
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
        //  $email = "user1@gmail.com";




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
            $dataObject->role = 2;
            $dataObject->created_by = getCurrentUser()['id'];
        }
        $dataObject->username = $request->username;
        $dataObject->name = ucfirst($request->username);
        $dataObject->email = $request->email;
        $dataObject->mobile = $request->mobile_number;
        $dataObject->gender = $request->gender;
        $dataObject->country_id = $request->country_id;
        $dataObject->state_id = $request->state_id;
        $dataObject->city_id = $request->city_id;
        $dataObject->pincode = $request->postal_code;
        $dataObject->user_role = $request->role_id;
        $dataObject->status = $request->status;
        $dataObject->user_type = !empty($request->user_type) ? json_encode($request->user_type) : '';

        if (!empty($request->password)) {
            $dataObject->password = Hash::make($request->password);
        }
        if ($request->hasFile('profile_image')) {

            if (!empty($dataObject->profile_image)) {
                try {
                    unlink(public_path("uploads/" . $dataObject->profile_image));
                } catch (\Exception $e) {

                }
            }

            $file = $request->file('profile_image');
            $filename = time() . rand(111, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/user_profile'), $filename);
            $dataObject->profile_image = 'user_profile/' . $filename;
        }

        $dataObject->save();

        $user_id = $dataObject->id;

        $UserProfile = UserProfile::where('user_id', $user_id)->first();

        if (empty($UserProfile)) {
            $UserProfile = new UserProfile();
            $UserProfile->client_id = time() . $user_id;
            $UserProfile->user_id = $user_id;
        }
        $UserProfile->save();

        return array('status' => true, 'message' => "Record Saved successfully");
    }
}
