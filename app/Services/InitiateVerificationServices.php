<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Auth;
use DB;
use Mail;
//*************Mail****************************
use App\Mail\CandidateRegistered;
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
                })->leftJoin('client_locations', 'client_locations.id', '=', 'users_profile.locations')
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
                        'users_profile.initiate_verification_type',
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
                ->where('users.created_by', getCurrentUser()['id'])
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
            $dataObject->password = Hash::make($request->password);
            $dataObject->email_verified_at = null;
        }
        $dataObject->name = ucfirst($request->candidate_name);
        $dataObject->candidate_title = $request->candidate_title;
        $dataObject->email = strtolower($email);
        $dataObject->mobile = $request->candidate_mobile_number;

        $dataObject->user_role = 0;
        $dataObject->status = 1;
        $dataObject->user_type = '';

        $dataObject->save();

        $user_id = $dataObject->id;

        $username = "RM" . $user_id . "Etrail";
        $dataObject = User::find($user_id);
        $dataObject->username = $username;
        $dataObject->save();
        if (empty($edit_id)) {
            $mailRequest = array(
                'name' => ucfirst($request->candidate_name),
                'email' => strtolower($email),
                'password' => $password,
                'url' => url('/') . "/account/verify/" . encrypt_data($user_id)
            );
            $this->sendCandidateMail($mailRequest);
        }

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

        if ($request->single_case_with_upload_document == 1) {
            if (!empty($_FILES['document_upload']['name'])) {
                // Delete old file if exists
                if (!empty($check_exists->document_upload)) {
                    try {
                        $oldFile = public_path() . "/" . $check_exists->document_upload;
                        if (file_exists($oldFile)) {
                            unlink($oldFile);
                        }
                    } catch (Exception $e) {
                        error_log("File delete error: " . $e->getMessage());
                    }
                }

                // Upload logic
                $path = $_FILES['document_upload']['name'];
                $temp = $_FILES['document_upload']['tmp_name'];
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $maxFileSize = 6 * 1024 * 1024; // 3MB

                if ($_FILES['document_upload']['size'] > $maxFileSize) {
                    echo json_encode(['status' => false, 'message' => "Error: File size should not be more than 3 MB."]);
                    exit;
                }

                $filename = "single_case_" . $user_id . "." . $ext;
                $pathto = public_path() . "/uploads/initiate_verification_document_upload/" . $filename;

                // Use common function for compression
                if (!compressImage($temp, $pathto, $ext, 20)) {
                    // If compression fails, just move the file
                    move_uploaded_file($temp, $pathto);
                }
                $UserProfile->document_upload = "uploads/initiate_verification_document_upload/" . $filename;
            }
            $UserProfile->initiate_verification_type = 2; // 2 : Single Initiate Document Verification
        } else {
            $UserProfile->initiate_verification_type = 1; // 1 : Single Initiate Verification
        }
        $UserProfile->save();

        return array('status' => true, 'message' => "Record Saved successfully", 'user_id' => encrypt_data($user_id));
    }

    function sendCandidateMail($data) {
        $email = $to = $data['email'];
        $name = $data['name'];
        $password = $data['password'];
        $url = $data['url'];
        // The email sending is done using the to method on the Mail facade
        Mail::to($to)->send(new CandidateRegistered(array('name' => $name, 'email' => $email, 'password' => $password, 'url' => $url)));

        return true;
    }
}
