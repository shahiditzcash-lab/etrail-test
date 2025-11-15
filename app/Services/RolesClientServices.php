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
use App\Models\Permissions;

//---------- Models -------------



class RolesClientServices {

    public function list($request) {


        $user = getCurrentUser();

        $limit = 10;
        $page_number = !empty($request->page_number) ? $request->page_number : 0;
        $page_number = $page_number - 1;
        $offset = $limit * $page_number;

        $search = $request->search;

        $data['results'] = $results = UserRoleMaster::orderBy('users_role_master.id', 'desc')
                ->select(
                        'users_role_master.*',
                )->where(function ($query) use ($search) {
                    if (!empty($search)) {
                        $query->where('users_role_master.user_role_name', 'like', '%' . $search . '%');
                    }
                })
                ->where('users_role_master.created_by', $user->id)
                ->offset($offset)  // starting point (e.g. 0 for first page)
                ->limit($limit)   // number of records
                ->get();

        $data['results'] = $results;
        $data['total_records'] = count($results);
        return $data;
    }

    public function save(Request $request) {

        $edit_id = decrypt_data($request->edit_id);
        $role_name = trim($request->role_name);
        $checkExits = UserRoleMaster::where('created_by', getCurrentUser()['id'])
                ->where('user_role_name', $role_name)
                ->where(function ($query) use ($edit_id) {
                    if (!empty($edit_id)) {
                        $query->where('id', '!=', $edit_id);
                    }
                })
                ->count();
        if ($checkExits >= 1) {
            return array('status' => false, 'message' => "The Role you entered already exists");
        }
        if (!empty($edit_id)) {
            $dataObject = UserRoleMaster::find($edit_id);
        } else {
            $dataObject = new UserRoleMaster();
            $dataObject->created_by = getCurrentUser()['id'];
        }
        $dataObject->user_role_name = trim($role_name);
        $dataObject->status = $request->status;
        $dataObject->display_for = 'Client';
        $dataObject->ip_address = request()->ip();
        $dataObject->save();

        return array('status' => true, 'message' => "Record Saved successfully");
    }

    public function savePermission(Request $request) {

        $edit_id = ($request->edit_id);
        $role_name = trim($request->role_name);
        $checkExits = UserRoleMaster::where('created_by', getCurrentUser()['id'])
                ->where('user_role_name', $role_name)
                ->where(function ($query) use ($edit_id) {
                    if (!empty($edit_id)) {
                        $query->where('id', '!=', $edit_id);
                    }
                })
                ->count();
        if ($checkExits >= 1) {
            return array('status' => false, 'message' => "The Role you entered already exists");
        }

        $dataObject = UserRoleMaster::find($edit_id);
        $dataObject->user_role_name = trim($role_name);
        $dataObject->status = $request->status;
        $dataObject->display_for = 'Client';
        $dataObject->ip_address = request()->ip();
        $dataObject->save();

        $permissions = $request->permissions;

        $results = \App\Models\PermissionsMasters::whereIn('id', $permissions)->get();

        Permissions::where('created_by', getCurrentUser()['id'])->where('role_id', $edit_id)->delete();

        foreach ($results as $row) {
            $dataObject = new Permissions();
            $dataObject->created_by = getCurrentUser()['id'];
            $dataObject->role_id = $edit_id;
            $dataObject->permission_master_id = $row->id;
            $dataObject->name = $row->module_name;
            $dataObject->save();
        }



        return array('status' => true, 'message' => "Record Saved successfully");
    }

    public function details($request) {

        $id = decrypt_data($request->iq);

        $results = UserRoleMaster::where('users_role_master.id', $id)
                ->where('users_role_master.created_by', getCurrentUser()['id'])
                ->select(
                        'users_role_master.*'
                )
                ->first();
        $permissions = Permissions::where('role_id', $id)
                        ->where('created_by', getCurrentUser()['id'])
                        ->get()->pluck('permission_master_id')->toArray();
        $data['results'] = $results;
        $data['permissions'] = $permissions;

        return $data;
    }
}
