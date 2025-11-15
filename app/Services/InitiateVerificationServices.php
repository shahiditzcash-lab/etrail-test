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
use App\Models\TemporaryCandidate;
use App\Models\InitiateCheck;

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
        //$password = rand(1111111, 99999999);
        $password = random_code(8);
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
            $dataObject->role_id = "candidate";
            $dataObject->created_by = getCurrentUser()['id'];
            $dataObject->password = Hash::make($password);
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
                'username' => $username,
                'email' => strtolower($email),
                'password' => $password,
                'url' => url('/') . "/account/verify/" . encrypt_data($user_id)
            );
//
//            $mailRequest = array(
//                'name' => ucfirst($request->candidate_name),
//                'email' => strtolower($email),
//                'password' => $password,
//                'url' => url('/') . "/account/verify/" . encrypt_data($user_id)
//            );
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

    public function upload_candidate_csv_record(Request $request) {
        if (empty($request->locations)) {
            return array('status' => false, 'message' => "Please select Locations");
        }

        // Upload logic
        $path = $_FILES['upload_bulk_candidate']['name'];
        $temp = $_FILES['upload_bulk_candidate']['tmp_name'];
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $filename = "bulk_candidate_csv_" . time() . rand(11, 99) . "." . $ext;
        $pathto = public_path() . "/uploads/csv/" . $filename;

        // Use common function for compression
        if (!compressImage($temp, $pathto, $ext, 20)) {
            // If compression fails, just move the file
            move_uploaded_file($temp, $pathto);
        }

        $csv_file_path = "uploads/csv/" . $filename;

        $file = $pathto;

        $delimiter = ',';

        $header = null;
        $data = array();

        TemporaryCandidate::where('client_user_id', getCurrentUser()['id'])->delete();

        if (($handle = fopen($file, 'r')) !== false) {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
                if (!$header) {
                    $header = $row;
                } else {
                    $data[] = $row;
                    $email = trim($row[5]);

                    $checkExitsCandidate = TemporaryCandidate::where('candidate_email', $email)->first();

                    if (empty($checkExitsCandidate)) {
                        $date_of_joining = trim($row[9]);
                        if (!empty($date_of_joining)) {
                            $date_of_joining = date('Y-m-d', strtotime($date_of_joining));
                        }
                        $TemporaryCandidate = new TemporaryCandidate();
                        $TemporaryCandidate->client_user_id = getCurrentUser()['id'];
                        $TemporaryCandidate->candidate_title = trim($row[1]);
                        $TemporaryCandidate->candidate_name = trim($row[2]);
                        $TemporaryCandidate->candidate_father_name = trim($row[3]);
                        $TemporaryCandidate->candidate_mobile_number = trim($row[4]);
                        $TemporaryCandidate->candidate_email = $email;
                        $TemporaryCandidate->client_reference = trim($row[6]);
                        $TemporaryCandidate->designation = trim($row[7]);
                        $TemporaryCandidate->department = trim($row[8]);
                        $TemporaryCandidate->date_of_joining = $date_of_joining;
                        $TemporaryCandidate->remark = trim($row[10]);
                        $TemporaryCandidate->upload_status = (filter_var($email, FILTER_VALIDATE_EMAIL)) ? 0 : 2;
                        $TemporaryCandidate->save();
                    }
                }
            }
            fclose($handle);
        }
        return array('status' => true, 'message' => "CSV import successfully");
    }

    public function save_candidate(Request $request) {

        $edit_id = decrypt($request->candidate_id);
        $candidate_title = $request->candidate_title;
        $candidate_name = $request->candidate_name;
        $candidate_father_name = $request->candidate_father_name;
        $candidate_mobile_number = $request->candidate_mobile_number;
        $candidate_email = trim($request->candidate_email);
        $client_reference = $request->client_reference;
        $designation = $request->designation;
        $department = $request->department;
        $date_of_joining = $request->date_of_joining;
        $remark = $request->remark;

        $checkExits = TemporaryCandidate::where('candidate_email', $candidate_email)
                        ->where(function ($query) use ($edit_id) {
                            if (!empty($edit_id)) {
                                $query->where('temporary_candidate.id', '!=', $edit_id);
                            }
                        })->count();
        if (!empty($checkExits)) {
            return array('status' => false, 'message' => "Email Address already exits!");
        }
        $checkExits = User::where('email', $candidate_email)->count();
        if (!empty($checkExits)) {
            return array('status' => false, 'message' => "Email Address already exits!");
        }

        if (filter_var($candidate_email, FILTER_VALIDATE_EMAIL)) {

        } else {
            return array('status' => false, 'message' => "Email Address is invalid!");
        }

        $TemporaryCandidate = TemporaryCandidate::find($edit_id);

        $TemporaryCandidate->candidate_title = trim($candidate_title);
        $TemporaryCandidate->candidate_name = trim($candidate_name);
        $TemporaryCandidate->candidate_father_name = trim($candidate_father_name);
        $TemporaryCandidate->candidate_mobile_number = trim($candidate_mobile_number);
        $TemporaryCandidate->candidate_email = $candidate_email;
        $TemporaryCandidate->client_reference = trim($client_reference);
        $TemporaryCandidate->designation = trim($designation);
        $TemporaryCandidate->department = trim($department);
        $TemporaryCandidate->date_of_joining = $date_of_joining;
        $TemporaryCandidate->remark = trim($remark);
        $TemporaryCandidate->upload_status = 0;
        $TemporaryCandidate->save();

        /*
          $date_of_joining = trim($row[9]);
          if (!empty($date_of_joining)) {
          $date_of_joining = date('Y-m-d', strtotime($date_of_joining));
          }
          $TemporaryCandidate = new TemporaryCandidate::find($edit_id);
          $TemporaryCandidate->client_user_id = getCurrentUser()['id'];
          $TemporaryCandidate->candidate_title = trim($row[1]);
          $TemporaryCandidate->candidate_name = trim($row[2]);
          $TemporaryCandidate->candidate_father_name = trim($row[3]);
          $TemporaryCandidate->candidate_mobile_number = trim($row[4]);
          $TemporaryCandidate->candidate_email = $email;
          $TemporaryCandidate->client_reference = trim($row[6]);
          $TemporaryCandidate->designation = trim($row[7]);
          $TemporaryCandidate->department = trim($row[8]);
          $TemporaryCandidate->date_of_joining = $date_of_joining;
          $TemporaryCandidate->remark = trim($row[10]);
          $TemporaryCandidate->upload_status = (filter_var($email, FILTER_VALIDATE_EMAIL)) ? 0 : 2;
          $TemporaryCandidate->save();



          fclose($handle);
         */
        return array('status' => true, 'message' => "CSV import successfully");
    }

    public function get_candidate_details(Request $request) {

        $id = decrypt($request->id);
        $checkExitsCandidate = TemporaryCandidate::where('id', $id)->first();
        $checkExitsCandidate->edit_id = encrypt($id);
        return array('status' => true, 'message' => "Fetch record successfully!", 'data' => $checkExitsCandidate);
    }

    public function get_candidate_csv_record_list(Request $request) {


        $candidate_status = $request->candidate_status;

        $results = TemporaryCandidate::leftjoin('users', 'users.email', '=', 'temporary_candidate.candidate_email')->where('temporary_candidate.client_user_id', getCurrentUser()['id'])
                ->where(function ($query) use ($candidate_status) {
                    if ($candidate_status != '') {
                        $query->where('temporary_candidate.upload_status', 'like', $candidate_status);
                    }
                })
                ->select('temporary_candidate.*', 'users.email as already')
                ->get();

        foreach ($results as $row) {
            if (!empty($row->already)) {
                $Temporary = TemporaryCandidate::find($row->id);
                $Temporary->upload_status = 3;
                $Temporary->save();

                $row->upload_status = $Temporary->upload_status;
            }
        }

        return array('status' => true, 'message' => "Record fetched successfully", 'results' => $results);
    }

    public function save_multiple_case_collect_document(Request $request) {

        $CLIENT_USER_ID = $user_id = getCurrentUser()['id'];

        $getCandidateObject = TemporaryCandidate::where('client_user_id', $CLIENT_USER_ID)->where('upload_status', 0)->get();

        if(count($getCandidateObject) == 0){
            echo json_encode(['status' => false, 'message' => "Error: Please upload candidate record!"]);
                exit;
        }
       
        $case_check_ids = $request->case_check_ids;
        $completed_price = $request->completed_price;
        $document_upload = '';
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

            $filename = "multiple_case_" . $user_id . "." . $ext;
            $pathto = public_path() . "/uploads/initiate_verification_document_upload/" . $filename;

            // Use common function for compression
            if (!compressImage($temp, $pathto, $ext, 20)) {
                // If compression fails, just move the file
                move_uploaded_file($temp, $pathto);
            }
            $document_upload = "uploads/initiate_verification_document_upload/" . $filename;
        }



        foreach ($getCandidateObject as $row) {
            $email = strtolower($row->candidate_email);
            $password = random_code(8);
            $checkExits = User::where('email', $email)
                    ->count();
            if ($checkExits >= 1) {
                return array('status' => false, 'message' => "Record Already Exits successfully");
            }

            $dataObject = new User();
            $dataObject->role = 6;
            $dataObject->role_id = "candidate";
            $dataObject->created_by = $CLIENT_USER_ID;
            $dataObject->password = Hash::make($password);
            $dataObject->email_verified_at = null;

            $dataObject->name = ucfirst($row->candidate_name);
            $dataObject->candidate_title = $row->candidate_title;
            $dataObject->email = strtolower($email);
            $dataObject->mobile = $row->candidate_mobile_number;

            $dataObject->user_role = 6;
            $dataObject->status = 1;
            $dataObject->user_type = '';

            $dataObject->save();

            $user_id = $dataObject->id;

            $username = "RM" . $user_id . "Etrail";
            $dataObject = User::find($user_id);
            $dataObject->username = $username;
            $dataObject->save();

            if (!empty($user_id)) {
                $mailRequest = array(
                    'name' => ucfirst($row->candidate_name),
                    'username' => $username,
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
            $UserProfile->pricing_plan_id = !empty($request->pricing_plan_id) ? $request->pricing_plan_id : 0;
            $UserProfile->pricing_type = $request->pricing_type;
            $UserProfile->locations = $request->locations;
            $UserProfile->date_of_joining = $row->date_of_joining;
            $UserProfile->employee_id = $row->client_reference;
            $UserProfile->department = $row->department;
            $UserProfile->designation = $row->designation;
            $UserProfile->remark = $row->remark;
            $UserProfile->status = 1;
            $UserProfile->document_upload = $document_upload;
            if (!empty($document_upload)) {
                $UserProfile->initiate_verification_type = 3;
            } else {
                $UserProfile->initiate_verification_type = 4;
            }


            $UserProfile->initiate_verification_type = 3;
            $UserProfile->save();

            InitiateCheck::where('user_id', $user_id)->delete();

            if (!empty($case_check_ids)) {
                foreach ($case_check_ids as $key => $id) {
                    $InitiateCheck = new InitiateCheck();
                    $InitiateCheck->user_id = $user_id;
                    $InitiateCheck->created_by = $CLIENT_USER_ID;
                    $InitiateCheck->case_check_ids = $id;
                    $InitiateCheck->price = $completed_price[$id];
                    $InitiateCheck->is_case_with_upload_document = !empty($request->multiple_case_with_upload_document) ? 2 : 3; // 2:Only Upload without Document, 3 Document Upload
                    $InitiateCheck->pricing_type = $request->pricing_type;
                    $InitiateCheck->save();
                }
            }
        }

        TemporaryCandidate::where('client_user_id', $CLIENT_USER_ID)->delete();

        return array('status' => true, 'message' => "Record Saved successfully", 'user_id' => encrypt_data($user_id));
    }

    public function delete_temporary_candidate(Request $request) {

        $CLIENT_USER_ID = getCurrentUser()['id'];
        $id = decrypt($request->id);

        TemporaryCandidate::where('client_user_id', $CLIENT_USER_ID)->where('id', $id)->delete();

        return array('status' => true, 'message' => "Record Deleted successfully");
    }

    public function save_check_user(Request $request) {
        $CLIENT_USER_ID = getCurrentUser()['id'];
        $edit_id = $request->edit_id;
        $email = strtolower($request->candidate_email);
        $password = random_code(8);

        $case_check_ids = $request->case_check_ids;
        $completed_price = $request->completed_price;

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
            $dataObject->role_id = "candidate";
            $dataObject->created_by = getCurrentUser()['id'];
            $dataObject->password = Hash::make($password);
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
                'username' => $username,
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
        $UserProfile->pricing_plan_id = !empty($request->pricing_plan_id) ? $request->pricing_plan_id : 0;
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

        InitiateCheck::where('user_id', $user_id)->delete();
        foreach ($case_check_ids as $key => $id) {
            $InitiateCheck = new InitiateCheck();
            $InitiateCheck->user_id = $user_id;
            $InitiateCheck->created_by = $CLIENT_USER_ID;
            $InitiateCheck->case_check_ids = $id;
            $InitiateCheck->price = $completed_price[$id];
            $InitiateCheck->is_case_with_upload_document = $request->single_case_with_upload_document;
            $InitiateCheck->pricing_type = $request->pricing_type;
            $InitiateCheck->save();
        }
        return array('status' => true, 'message' => "Record Saved successfully", 'user_id' => encrypt_data($user_id));
    }

    function sendCandidateMail($data) {


        try {
            $email = $to = $data['email'];
            $name = $data['name'];
            $username = $data['username'];
            $password = $data['password'];
            $url = $data['url'];

            // The email sending is done using the to method on the Mail facade
            Mail::to($to)->send(new CandidateRegistered(
                            array(
                        'name' => $name,
                        'username' => $username,
                        'email' => $email,
                        'password' => $password,
                        'url' => $url
                            )
                    )
            );
        } catch (\Exception $e) {
            \Log::info('Send Mail Error ' . $e->getMessage());
            \Log::info('Json Data ' . json_encode($data));
        }

        return true;
    }
}
