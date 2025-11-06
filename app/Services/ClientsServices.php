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
use App\Models\ClientLocation;
use App\Models\ClientLocationEntry;
use App\Models\ClientChecksPackages;
use App\Models\CountryMaster;
use App\Models\UserRoleMaster;
use App\Models\UserTypeMaster;
use App\Models\SubClientLocations;
use App\Models\SubClientPackages;

//---------- Models -------------



class ClientsServices {

    /**
     * {@inheritDoc}
     */
    public function user_details($request) {

        $id = decrypt_data($request->i);

        $results = User::join('users_profile', function ($join) {
                    $join->on('users.id', '=', 'users_profile.user_id');
                })->where('users.id', $id)
                ->where('users.role', 3)
                ->orderBy('users.id', 'desc')
                ->select(
                        'users_profile.*',
                        'users.*',
                        'users.pincode as postal_code')
                ->first();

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
                })->orderBy('users.id', 'desc')
                ->select(
                        'users.id',
                        'users.name',
                        'users.email',
                        'users.mobile',
                        'users.address',
                        'users.user_type',
                        'users.profile_image',
                        'users.user_role',
                        'users.user_type',
                        'users.status',
                        'users.created_at',
                        'users_profile.client_id',
                        'users_profile.client_code'
                )->where(function ($query) use ($search) {
                    if (!empty($search)) {
                        $query->where('users.username', 'like', '%' . $search . '%')
                        ->orWhere('users.name', 'like', '%' . $search . '%')
                        ->orWhere('users.email', 'like', '%' . $search . '%')
                        ->orWhere('users.mobile', 'like', '%' . $search . '%');
                    }
                })
                ->where('users.role', 3)
                ->offset($offset)  // starting point (e.g. 0 for first page)
                ->limit($limit)   // number of records
                ->get();

//        foreach ($results as $row) {
//
//        }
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
            $dataObject->role = 3;
            $dataObject->created_by = getCurrentUser()['id'];
        }

        $dataObject->username = $request->username;
        $dataObject->name = ucfirst($request->company_name);
        $dataObject->email = strtolower($request->email);
        $dataObject->mobile = $request->mobile_number;
        $dataObject->gender = $request->gender;
        $dataObject->address = $request->company_address;

        $dataObject->country_id = $request->country_id;
        $dataObject->state_id = $request->state_id;
        $dataObject->city_id = $request->city_id;
        $dataObject->pincode = $request->postal_code;
        $dataObject->user_role = 0;
        $dataObject->status = $request->status;
        $dataObject->user_type = '';

        if (!empty($request->password)) {
            $dataObject->password = Hash::make($request->password);
        }
        if ($request->hasFile('company_logo')) {

            if (!empty($dataObject->profile_image)) {
                try {
                    unlink(public_path("uploads/" . $dataObject->profile_image));
                } catch (\Exception $e) {

                }
            }
            $file = $request->file('company_logo');
            $filename = time() . rand(111, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/user_profile'), $filename);
            $dataObject->profile_image = 'user_profile/' . $filename;
        }

        $dataObject->save();

        $user_id = $dataObject->id;


         if ($request->pricing_type == 1 || $request->pricing_type == 4) {
             ClientChecksPackages::where('user_id', $user_id)->where('type',1)->delete();
            if (!empty($request->case_packages_id)) {
                $case_packages_id = $request->case_packages_id;
                foreach ($case_packages_id as $key => $value) {
                    $ClientChecksPackages = new ClientChecksPackages();
                    $ClientChecksPackages->user_id = $user_id;
                    $ClientChecksPackages->case_package_id = $value;
                    $ClientChecksPackages->type = 1;
                    $ClientChecksPackages->save();
                }
            }
        }
         if ($request->pricing_type == 2 || $request->pricing_type == 4) {
             $prices = $request->prices;
             ClientChecksPackages::where('user_id', $user_id)->where('type',2)->delete();
            if (!empty($request->case_check_ids)) {
                $case_check_ids = $request->case_check_ids;
                foreach ($case_check_ids as $key => $value) {
                    $ClientChecksPackages = new ClientChecksPackages();
                    $ClientChecksPackages->user_id = $user_id;
                    $ClientChecksPackages->case_check_masters_id = $value;
                    $ClientChecksPackages->prices = $prices[$key];
                    $ClientChecksPackages->type = 2;
                    $ClientChecksPackages->save();
                }
            }
        }
        $UserProfile = UserProfile::where('user_id', $user_id)->first();

        if (empty($UserProfile)) {
            $UserProfile = new UserProfile();
            $UserProfile->client_id = time() . $user_id;
            $UserProfile->user_id = $user_id;
        }


        $UserProfile->company_user_name = $request->username;
        $UserProfile->company_website = $request->company_website;
        $UserProfile->company_name = $request->company_name;
        $UserProfile->mobile = $request->mobile_number;
        $UserProfile->Tat = $request->tat;
        $UserProfile->company_legal_identity = $request->company_legal_identity;
        $UserProfile->company_logo = $dataObject->profile_image;
        $UserProfile->industry = $request->client_industry;
        $UserProfile->client_code = $request->client_code;
        if ($request->hasFile('company_certificate')) {

            if (!empty($UserProfile->company_certificate)) {
                try {
                    unlink(public_path("uploads/" . $UserProfile->company_certificate));
                } catch (\Exception $e) {

                }
            }
            $file = $request->file('company_certificate');
            $filename = "certificate_" . time() . rand(111, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/document'), $filename);
            $UserProfile->company_certificate = 'document/' . $filename;
        }
        if ($request->hasFile('upload_gst')) {

            if (!empty($UserProfile->company_gst_upload)) {
                try {
                    unlink(public_path("uploads/" . $UserProfile->company_gst_upload));
                } catch (\Exception $e) {

                }
            }
            $file = $request->file('upload_gst');
            $filename = "gst_" . time() . rand(111, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/document'), $filename);
            $UserProfile->company_gst_upload = 'document/' . $filename;
        }

        $UserProfile->pricing_type = $request->pricing_type;
        //   $UserProfile->package = $request->package;
        //   $UserProfile->check_details = $request->check_details;
        $UserProfile->mode_of_verification = $request->mode_verification;
        $UserProfile->company_address = $request->company_address;

        $UserProfile->spoc_name = $request->spoc_name;
        $UserProfile->spoc_designation = $request->spoc_designation;
        $UserProfile->spoc_mobile_number = $request->spoc_number;
        $UserProfile->spoc_email = $request->email;
        $UserProfile->spoc_location = $request->spoc_location;

        $UserProfile->cin = $request->cin;

        //$UserProfile->cin_upload = $request->cin_upload;
        $UserProfile->company_gst = $request->company_gst;
        /*
          $UserProfile->company_client_state = $request->company_client_state;
          $UserProfile->company_client_city = $request->company_client_city;
          $UserProfile->company_client_pincode = $request->company_client_pincode;
         */
        $UserProfile->contract_start_date = $request->contract_start_date;
        $UserProfile->contract_end_date = $request->contract_end_date;
        $UserProfile->contract_duration = $request->contract_duration;

        $UserProfile->billing_country = $request->billing_country_id;
        $UserProfile->billing_state = $request->billing_state_id;
        $UserProfile->billing_city = $request->billing_city_id;
        $UserProfile->billing_pincode = $request->billing_postal_code;
        $UserProfile->company_billing_address = $request->billing_company_address;

        $UserProfile->accountant_name = $request->finance_account_name;
        $UserProfile->accountant_mobile_number = $request->finance_mobile_number;
        $UserProfile->accountant_email_id = $request->finance_email;
        $UserProfile->accountant_designation = $request->finance_designation;

        $UserProfile->hr_name = $request->HR_name;
        $UserProfile->hr_mobile = $request->HR_mobile_number;
        $UserProfile->hr_email = $request->HR_email;
        $UserProfile->hr_designation = $request->HR_designation;

        $UserProfile->chro_hr_name = $request->HR_Head_name;
        $UserProfile->chro_hr_mobile = $request->HR_Head_mobile_number;
        $UserProfile->chro_hr_email = $request->HR_Head_email;
        $UserProfile->chro_hr_designation = $request->HR_Head_designation;
        $UserProfile->status = 1;
        // $UserProfile->subclient_details = $request->subclient_details;
        $UserProfile->save();

        return array('status' => true, 'message' => "Record Saved successfully", 'user_id' => encrypt_data($user_id));
    }

    public function save_location($request) {
        $edit_id = decrypt_data($request->location_id);

        //$edit_id = $request->edit_id;
        $location_name = ucfirst(trim($request->location_name));

        $status = $request->location_status;
        $client_id = $request->client_id;

        $checkExits = ClientLocation::where('location_name', $location_name)
                ->where(function ($query) use ($edit_id) {
                    if (!empty($edit_id)) {
                        $query->where('id', '!=', $edit_id);
                    }
                })
                ->where('is_deleted', 0)
                ->where('client_id', $client_id)
                ->count();

        if ($checkExits >= 1) {
            return array('status' => false, 'message' => "The Location Name you entered already exists");
        }
        if (!empty($edit_id)) {
            $dataObject = ClientLocation::find($edit_id);
        } else {
            $dataObject = new ClientLocation();
            $dataObject->client_id = $client_id;
        }
        $dataObject->location_name = $location_name;
        $dataObject->status = $status;
        $dataObject->save();

        return array('status' => true, 'message' => "Record Saved successfully");
    }

    public function load_locations($request) {

        $client_id = $request->client_id;

        $data['results'] = $results = ClientLocation::where('client_id', $client_id)->orderBy('id', 'desc')
                ->select(
                        '*'
                )
                ->where('is_deleted', 0)
                ->get();

        $data['results'] = $results;
        $data['total_records'] = count($results);
        return $data;
    }

    public function save_location_entry($request) {
        $edit_id = decrypt_data($request->location_id);

        //$edit_id = $request->edit_id;
        $location_name = ucfirst(trim($request->location_name));

        $status = $request->location_status;
        $client_id = $request->client_id;

        $checkExits = ClientLocationEntry::where('location_entry_name', $location_name)
                ->where(function ($query) use ($edit_id) {
                    if (!empty($edit_id)) {
                        $query->where('id', '!=', $edit_id);
                    }
                })
                ->where('is_deleted', 0)
                ->where('client_id', $client_id)
                ->count();

        if ($checkExits >= 1) {
            return array('status' => false, 'message' => "The Location Name you entered already exists");
        }
        if (!empty($edit_id)) {
            $dataObject = ClientLocationEntry::find($edit_id);
        } else {
            $dataObject = new ClientLocationEntry();
            $dataObject->client_id = $client_id;
        }
        $dataObject->location_entry_name = $location_name;
        $dataObject->status = $status;
        $dataObject->save();

        return array('status' => true, 'message' => "Record Saved successfully");
    }

    public function load_locations_entry($request) {

        $client_id = $request->client_id;

        $data['results'] = $results = ClientLocationEntry::where('client_id', $client_id)->orderBy('id', 'desc')
                ->select(
                        '*'
                )
                ->where('is_deleted', 0)
                ->get();

        $data['results'] = $results;
        $data['total_records'] = count($results);
        return $data;
    }

    public function delete_location_entry($request) {

        $client_id = $request->client_id;

        $id = decrypt_data($request->id);

        $dataObject = ClientLocationEntry::where('client_id', $client_id)->where('id', $id)->first();

        if (!empty($dataObject)) {
            $dataObject->is_deleted = 1;
            $dataObject->save();
        }
        return array('status' => true, 'message' => "Location Entry deleted successfully!");
    }

    public function delete_location($request) {

        $client_id = $request->client_id;

        $id = decrypt_data($request->id);

        $dataObject = ClientLocation::where('client_id', $client_id)->where('id', $id)->first();

        if (!empty($dataObject)) {
            $dataObject->is_deleted = 1;
            $dataObject->save();
        }
        return array('status' => true, 'message' => "Location Entry deleted successfully!");
    }

    public function load_sub_client($request) {

        $client_id = $request->client_id;

        $data['results'] = $results = User::where('created_by', $client_id)
                ->where('role', 4)
                ->orderBy('id', 'desc')
                ->select(
                        '*'
                )
                ->get();

        $data['results'] = $results;
        $data['total_records'] = count($results);
        return $data;
    }

    public function sub_client_details($request) {

        $id = decrypt_data($request->id);

        $data['results'] = $results = User::where('id', $id)
                ->orderBy('id', 'desc')
                ->select(
                        '*'
                )
                ->first();

        $data['locations'] = $locations = SubClientLocations::where('sub_client_id', $results->id)
                        ->where('client_id', $results->created_by)
                        ->orderBy('id', 'desc')
                        ->select('*')
                        ->get()->pluck('client_location_id');

        $data['packages'] = $packages = SubClientPackages::where('sub_client_id', $results->id)
                        ->where('client_id', $results->created_by)
                        ->orderBy('id', 'desc')
                        ->select('*')
                        ->get()->pluck('package_id');

        return $data;
    }

    public function save_sub_client($request) {


        $edit_id = $request->sub_client_id;

        //$edit_id = $request->edit_id;
        $sub_client_name = ucfirst(trim($request->sub_client_name));
        $sub_client_email = trim($request->sub_client_email);

        $locations_id = $request->locations_id;
        $case_packages_id = $request->case_packages_id;
        $status = $request->sub_client_status;
        $client_id = $request->client_id;

        $checkExits = User::where('email', $sub_client_email)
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
            $dataObject->role = 4; // Sub Clinet
            $dataObject->created_by = $client_id;
        }

        $dataObject->username = $sub_client_name;
        $dataObject->name = $sub_client_name;
        $dataObject->email = strtolower($sub_client_email);

        if (!empty($request->sub_client_password)) {
            $dataObject->password = Hash::make($request->sub_client_password);
        }
        $dataObject->status = $status;
        $dataObject->save();

        $user_id = $dataObject->id;

        $UserProfile = UserProfile::where('user_id', $user_id)->first();

        if (empty($UserProfile)) {
            $UserProfile = new UserProfile();
            $UserProfile->client_id = time() . $user_id;
            $UserProfile->user_id = $user_id;
        }
        $UserProfile->status = $status;
        $UserProfile->save();

        SubClientLocations::where('client_id', $client_id)->where('sub_client_id', $user_id)->delete();
        if (!empty($locations_id)) {
            foreach ($locations_id as $key => $value) {
                $SubClientLocations = new SubClientLocations();
                $SubClientLocations->client_id = $client_id;
                $SubClientLocations->sub_client_id = $user_id;
                $SubClientLocations->client_location_id = $value;
                $SubClientLocations->save();
            }
        }
        SubClientPackages::where('client_id', $client_id)->where('sub_client_id', $user_id)->delete();
        if (!empty($case_packages_id)) {
            foreach ($case_packages_id as $key => $value) {
                $SubClientLocations = new SubClientPackages();
                $SubClientLocations->client_id = $client_id;
                $SubClientLocations->sub_client_id = $user_id;
                $SubClientLocations->package_id = $value;
                $SubClientLocations->save();
            }
        }

        return array('status' => true, 'message' => "Record Saved successfully");
    }
}
