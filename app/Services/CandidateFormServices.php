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
use App\Models\CandidateInfo;
use App\Models\CandidateInfoEducation;
use App\Models\CandidateInfoEmployeement;
use App\Models\CandidateInfoReferenceVerification;
use App\Models\CandidatePercentage;

//---------- Models -------------

class CandidateFormServices {

    public function save_personal_info($request) {

        $user_id = Auth::user()->id;

        $dataObject = User::find($user_id);
        $dataObject->candidate_title = !empty($request->candidate_title) ? $request->candidate_title : '';
        $dataObject->name = !empty($request->candidate_name) ? $request->candidate_name : '';
        $dataObject->mobile = !empty($request->mobile_number) ? $request->mobile_number : '';
        $dataObject->gender = !empty($request->gender) ? $request->gender : '';

        if (!empty($_FILES['profile_image']['name'])) {
            // Delete old file if exists
            if (!empty($dataObject->profile_image)) {
                try {
                    $oldFile = public_path() . "/" . $dataObject->profile_image;
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                } catch (Exception $e) {

                }
            }

            // Upload logic
            $path = $_FILES['profile_image']['name'];
            $temp = $_FILES['profile_image']['tmp_name'];
            $ext = pathinfo($path, PATHINFO_EXTENSION);
//                $maxFileSize = 2 * 1024 * 1024; // 3MB
//
//                if ($_FILES['document_upload']['size'] > $maxFileSize) {
//                    echo json_encode(['status' => false, 'message' => "Error: File size should not be more than 3 MB."]);
//                    exit;
//                }

            $filename = "profile_image_" . $user_id . "." . $ext;
            $pathto = public_path() . "/uploads/user_profile/" . $filename;

            // Use common function for compression
            if (!compressImage($temp, $pathto, $ext, 20)) {
                // If compression fails, just move the file
                move_uploaded_file($temp, $pathto);
            }
            $dataObject->profile_image = "uploads/user_profile/" . $filename;
        }
        $dataObject->save();
        $dataObject = UserProfile::where('user_id', $user_id)->first();
        $dataObject->father_name = !empty($request->candidate_father_name) ? $request->candidate_father_name : '';
        $dataObject->spouce_name = !empty($request->spouce_name) ? $request->candidate_name : '';
        $dataObject->birthday = !empty($request->birthday) ? $request->birthday : '';
        $dataObject->alernative_mobile = !empty($request->alernative_mobile) ? $request->alernative_mobile : '';
        $dataObject->save();
        $user_id = Auth::user()->id;

        $dataObject = CandidateInfo::where('user_id', $user_id)->first();
        if (empty($dataObject)) {
            $dataObject = new CandidateInfo();
            $dataObject->user_id = $user_id;
        }
        $dataObject->is_profile_completed = 1;
        $dataObject->save();

        $CandidatePercentage = CandidatePercentage::where('user_id', $user_id)->where('module_name', 'Personal Info')->first();
        $CandidatePercentage->completed_percetage = 100;
        $CandidatePercentage->save();

        return array('status' => true, 'message' => 'Profile Updated successfully!');
    }

    public function national_ID_save($request) {


        $user_id = Auth::user()->id;
        $dataObject = CandidateInfo::where('user_id', $user_id)->first();
        if (empty($dataObject)) {
            $dataObject = new CandidateInfo();
            $dataObject->user_id = $user_id;
        }
        $dataObject->addhar_card_name = !empty($request->addhar_card_name) ? $request->addhar_card_name : '';
        $dataObject->addhar_card_number = !empty($request->addhar_card_number) ? $request->addhar_card_number : '';
        if (!empty($_FILES['aadhar_frontend_image']['name'])) {
            // Delete old file if exists
            if (!empty($dataObject->aadhar_frontend_image)) {
                try {
                    $oldFile = public_path() . "/" . $dataObject->aadhar_frontend_image;
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                } catch (Exception $e) {

                }
            }
            // Upload logic
            $path = $_FILES['aadhar_frontend_image']['name'];
            $temp = $_FILES['aadhar_frontend_image']['tmp_name'];
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            $filename = "addhar_frontend_" . $user_id . "." . $ext;
            $pathto = public_path() . "/uploads/national_Id_verification/" . $filename;

            // Use common function for compression
            if (!compressImage($temp, $pathto, $ext, 20)) {
                // If compression fails, just move the file
                move_uploaded_file($temp, $pathto);
            }
            $dataObject->aadhar_frontend_image = "uploads/national_Id_verification/" . $filename;
        }
        if (!empty($_FILES['aadhar_backend_image']['name'])) {
            // Delete old file if exists
            if (!empty($dataObject->aadhar_backend_image)) {
                try {
                    $oldFile = public_path() . "/" . $dataObject->aadhar_backend_image;
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                } catch (Exception $e) {

                }
            }
            // Upload logic
            $path = $_FILES['aadhar_backend_image']['name'];
            $temp = $_FILES['aadhar_backend_image']['tmp_name'];
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            $filename = "addhar_backend_" . $user_id . "." . $ext;
            $pathto = public_path() . "/uploads/national_Id_verification/" . $filename;

            // Use common function for compression
            if (!compressImage($temp, $pathto, $ext, 20)) {
                // If compression fails, just move the file
                move_uploaded_file($temp, $pathto);
            }
            $dataObject->aadhar_backend_image = "uploads/national_Id_verification/" . $filename;
        }

        $dataObject->pan_card_name = !empty($request->pan_card_name) ? $request->pan_card_name : '';
        $dataObject->pan_card_number = !empty($request->pan_card_number) ? $request->pan_card_number : '';
        if (!empty($_FILES['pan_card_image']['name'])) {
            // Delete old file if exists
            if (!empty($dataObject->pan_card_image)) {
                try {
                    $oldFile = public_path() . "/" . $dataObject->pan_card_image;
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                } catch (Exception $e) {

                }
            }
            // Upload logic
            $path = $_FILES['pan_card_image']['name'];
            $temp = $_FILES['pan_card_image']['tmp_name'];
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            $filename = "pan_card_" . $user_id . "." . $ext;
            $pathto = public_path() . "/uploads/national_Id_verification/" . $filename;

            // Use common function for compression
            if (!compressImage($temp, $pathto, $ext, 20)) {
                // If compression fails, just move the file
                move_uploaded_file($temp, $pathto);
            }
            $dataObject->pan_card_image = "uploads/national_Id_verification/" . $filename;
        }

        if (!empty($dataObject->addhar_card_name) && !empty($dataObject->addhar_card_number) && !empty($dataObject->pan_card_name) && !empty($dataObject->pan_card_number)) {
            $dataObject->is_national_card_completed = 1;
        } else {
            $dataObject->is_national_card_completed = 0;
        }

        $dataObject->save();

        $CandidatePercentage = CandidatePercentage::where('user_id', $user_id)->where('module_name', 'National ID')->first();
        $CandidatePercentage->completed_percetage = 100;
        $CandidatePercentage->save();

        return array('status' => true, 'message' => 'National ID verification successfully!');
    }

    public function parmanent_address_save($request) {


        $user_id = Auth::user()->id;
        $dataObject = CandidateInfo::where('user_id', $user_id)->first();
        if (empty($dataObject)) {
            $dataObject = new CandidateInfo();
            $dataObject->user_id = $user_id;
        }
        $dataObject->per_country_id = !empty($request->country_id) ? $request->country_id : '';
        $dataObject->per_state_id = !empty($request->state_id) ? $request->state_id : '';
        $dataObject->per_city_id = !empty($request->city_id) ? $request->city_id : '';
        $dataObject->per_postal_code = !empty($request->postal_code) ? $request->postal_code : '';
        $dataObject->per_parmanent_address = !empty($request->parmanent_address) ? $request->parmanent_address : '';
        $dataObject->per_residence_from = !empty($request->residence_from) ? $request->residence_from : '';
        $dataObject->per_residence_till_date = !empty($request->till_date) ? 1 : 0;

        $dataObject->per_police_station = !empty($request->police_station) ? $request->police_station : '';

        $dataObject->per_additional_landmark = !empty($request->additional_landmark) ? $request->additional_landmark : '';
        $dataObject->per_ownership_status = !empty($request->ownership_status) ? $request->ownership_status : '';
        $dataObject->per_description = !empty($request->description) ? $request->description : '';

        if (!empty($_FILES['address_proof']['name'])) {
            // Delete old file if exists
            if (!empty($dataObject->address_proof)) {
                try {
                    $oldFile = public_path() . "/" . $dataObject->address_proof;
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                } catch (Exception $e) {

                }
            }
            // Upload logic
            $path = $_FILES['address_proof']['name'];
            $temp = $_FILES['address_proof']['tmp_name'];
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            $filename = "address_proof_" . $user_id . "." . $ext;
            $pathto = public_path() . "/uploads/permanent_address/" . $filename;

            // Use common function for compression
            if (!compressImage($temp, $pathto, $ext, 20)) {
                // If compression fails, just move the file
                move_uploaded_file($temp, $pathto);
            }
            $dataObject->per_address_proof = "uploads/permanent_address/" . $filename;
        }
        $dataObject->is_parament_address_completed = 1;
        $dataObject->save();

        $CandidatePercentage = CandidatePercentage::where('user_id', $user_id)->where('module_name', 'Parmanent Address')->first();
        $CandidatePercentage->completed_percetage = 100;
        $CandidatePercentage->save();

        return array('status' => true, 'message' => 'Parmanent Address Save Successfully!');
    }

    public function present_address_save($request) {


        $user_id = Auth::user()->id;
        $dataObject = CandidateInfo::where('user_id', $user_id)->first();
        if (empty($dataObject)) {
            $dataObject = new CandidateInfo();
            $dataObject->user_id = $user_id;
        }
        $dataObject->pre_country_id = !empty($request->country_id) ? $request->country_id : '';
        $dataObject->pre_state_id = !empty($request->state_id) ? $request->state_id : '';
        $dataObject->pre_city_id = !empty($request->city_id) ? $request->city_id : '';
        $dataObject->pre_postal_code = !empty($request->postal_code) ? $request->postal_code : '';
        $dataObject->pre_parmanent_address = !empty($request->parmanent_address) ? $request->parmanent_address : '';
        $dataObject->pre_residence_from = !empty($request->residence_from) ? $request->residence_from : '';
        $dataObject->pre_residence_to = !empty($request->residence_to) ? $request->residence_to : '';
        $dataObject->pre_residence_till_date = !empty($request->till_date) ? 1 : 0;

        $dataObject->pre_police_station = !empty($request->police_station) ? $request->police_station : '';

        $dataObject->pre_additional_landmark = !empty($request->additional_landmark) ? $request->additional_landmark : '';
        $dataObject->pre_ownership_status = !empty($request->ownership_status) ? $request->ownership_status : '';

        if (!empty($_FILES['address_proof']['name'])) {
            // Delete old file if exists
            if (!empty($dataObject->address_proof)) {
                try {
                    $oldFile = public_path() . "/" . $dataObject->address_proof;
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                } catch (Exception $e) {

                }
            }
            // Upload logic
            $path = $_FILES['address_proof']['name'];
            $temp = $_FILES['address_proof']['tmp_name'];
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            $filename = "address_proof_" . $user_id . "." . $ext;
            $pathto = public_path() . "/uploads/permanent_address/" . $filename;

            // Use common function for compression
            if (!compressImage($temp, $pathto, $ext, 20)) {
                // If compression fails, just move the file
                move_uploaded_file($temp, $pathto);
            }
            $dataObject->pre_address_proof = "uploads/permanent_address/" . $filename;
        }
        $dataObject->is_present_address_completed = 1;
        $dataObject->save();

        $CandidatePercentage = CandidatePercentage::where('user_id', $user_id)->where('module_name', 'Present Address')->first();
        $CandidatePercentage->completed_percetage = 100;
        $CandidatePercentage->save();

        return array('status' => true, 'message' => 'Present Address Save Successfully!');
    }

    public function education_save($request) {
        $user_id = Auth::user()->id;

        $qualification = !empty($request->qualification) ? $request->qualification : [];
        $course_name = !empty($request->course_name) ? $request->course_name : [];
        $roll_no = !empty($request->roll_no) ? $request->roll_no : [];
        $enrollment_number = !empty($request->enrollment_number) ? $request->enrollment_number : [];
        $class_obtained = !empty($request->class_obtained) ? $request->class_obtained : [];
        $batch_start_date = !empty($request->batch_start_date) ? $request->batch_start_date : [];
        $batch_end_date = !empty($request->batch_end_date) ? $request->batch_end_date : [];
        $college_name = !empty($request->college_name) ? $request->college_name : [];
        $university = !empty($request->university) ? $request->university : [];
        $upload_degree = !empty($request->upload_degree) ? $request->upload_degree : [];
        $upload_marksheet = !empty($request->upload_marksheet) ? $request->upload_marksheet : [];
        $upload_certificate = !empty($request->upload_certificate) ? $request->upload_certificate : [];
        $other = !empty($request->other) ? $request->other : [];

        $dataObject = CandidateInfoEducation::where('user_id', $user_id)->delete();

        foreach ($qualification as $key => $value) {
            $dataObject = new CandidateInfoEducation();
            $dataObject->user_id = $user_id;
            $dataObject->qualification = $qualification[$key];
            $dataObject->course_name = $course_name[$key];
            $dataObject->roll_no = $roll_no[$key];
            $dataObject->enrollment_number = $enrollment_number[$key];
            $dataObject->class_obtained = $class_obtained[$key];
            $dataObject->batch_start_date = $batch_start_date[$key];
            $dataObject->batch_end_date = $batch_end_date[$key];
            $dataObject->college_name = $college_name[$key];
            $dataObject->university = $university[$key];
            $dataObject->other = $other[$key];

            if (!empty($_FILES['upload_degree']['name'][$key])) {

                $path = $_FILES['upload_degree']['name'][$key];
                $temp = $_FILES['upload_degree']['tmp_name'][$key];
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $filename = "degree_" . $user_id . "" . time() . $key . "." . $ext;
                $pathto = public_path() . "/uploads/education/" . $filename;

                // Use common function for compression
                if (!compressImage($temp, $pathto, $ext, 20)) {
                    // If compression fails, just move the file
                    move_uploaded_file($temp, $pathto);
                }
                $dataObject->degree = "uploads/education/" . $filename;
            }
            if (!empty($_FILES['upload_marksheet']['name'][$key])) {

                $path = $_FILES['upload_marksheet']['name'][$key];
                $temp = $_FILES['upload_marksheet']['tmp_name'][$key];
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $filename = "marksheet_" . $user_id . "" . time() . $key . "." . $ext;
                $pathto = public_path() . "/uploads/education/" . $filename;

                // Use common function for compression
                if (!compressImage($temp, $pathto, $ext, 20)) {
                    // If compression fails, just move the file
                    move_uploaded_file($temp, $pathto);
                }
                $dataObject->marksheet = "uploads/education/" . $filename;
            }
            if (!empty($_FILES['upload_certificate']['name'][$key])) {

                $path = $_FILES['upload_certificate']['name'][$key];
                $temp = $_FILES['upload_certificate']['tmp_name'][$key];
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $filename = "certificate_" . $user_id . "" . time() . $key . "." . $ext;
                $pathto = public_path() . "/uploads/education/" . $filename;

                // Use common function for compression
                if (!compressImage($temp, $pathto, $ext, 20)) {
                    // If compression fails, just move the file
                    move_uploaded_file($temp, $pathto);
                }
                $dataObject->migration_certificate = "uploads/education/" . $filename;
            }

            $dataObject->save();
        }

        $CandidateInfo = CandidateInfo::where('user_id', $user_id)->first();
        if (empty($CandidateInfo)) {
            $CandidateInfo = new CandidateInfo();
            $CandidateInfo->user_id = $user_id;
        }
        $CandidateInfo->is_education_completed = 1;
        $CandidateInfo->save();

        $CandidatePercentage = CandidatePercentage::where('user_id', $user_id)->where('module_name', 'Education')->first();
        $CandidatePercentage->completed_percetage = 100;
        $CandidatePercentage->save();

        return array('status' => true, 'message' => 'Present Address Save Successfully!');
    }

    public function refrence_verification_save($request) {
        $user_id = Auth::user()->id;

        $refrence_level = !empty($request->refrence_level) ? $request->refrence_level : [];
        $name = !empty($request->name) ? $request->name : [];
        $roll_no = !empty($request->roll_no) ? $request->roll_no : [];
        $contact_no = !empty($request->contact_no) ? $request->contact_no : [];
        $contact_email = !empty($request->contact_email) ? $request->contact_email : [];
        $company_name = !empty($request->company_name) ? $request->company_name : [];
        $designation = !empty($request->designation) ? $request->designation : [];
        $relationship = !empty($request->relationship) ? $request->relationship : [];
        $best_time_to_reach = !empty($request->best_time_to_reach) ? $request->best_time_to_reach : [];

        $dataObject = CandidateInfoReferenceVerification::where('user_id', $user_id)->delete();

        foreach ($refrence_level as $key => $value) {
            $dataObject = new CandidateInfoReferenceVerification();
            $dataObject->user_id = $user_id;
            $dataObject->refrence_level = $refrence_level[$key];
            $dataObject->name = $name[$key];
            $dataObject->contact_no = $contact_no[$key];
            $dataObject->contact_email = $contact_email[$key];
            $dataObject->company_name = $company_name[$key];
            $dataObject->designation = $designation[$key];
            $dataObject->relationship = $relationship[$key];
            $dataObject->best_time_to_reach = $best_time_to_reach[$key];
            $dataObject->save();
        }

        $CandidateInfo = CandidateInfo::where('user_id', $user_id)->first();
        if (empty($CandidateInfo)) {
            $CandidateInfo = new CandidateInfo();
            $CandidateInfo->user_id = $user_id;
        }
        $CandidateInfo->is_reference_verification_completed = 1;
        $CandidateInfo->save();

        $CandidatePercentage = CandidatePercentage::where('user_id', $user_id)->where('module_name', 'Reference')->first();
        $CandidatePercentage->completed_percetage = 100;
        $CandidatePercentage->save();

        return array('status' => true, 'message' => 'Present Address Save Successfully!');
    }

    public function employment_save($request) {
        $user_id = Auth::user()->id;

        $are_you_fresher = !empty($request->are_you_fresher) ? 1 : 0;
        $currently_working_organization = !empty($request->currently_working_organization) ? 1 : 0;

        $company_name = !empty($request->company_name) ? $request->company_name : [];
        $address = !empty($request->address) ? $request->address : [];
        $designation = !empty($request->designation) ? $request->designation : [];
        $country_id = !empty($request->country_id) ? $request->country_id : [];
        $state_id = !empty($request->state_id) ? $request->state_id : [];
        $city_id = !empty($request->city_id) ? $request->city_id : [];
        $salary_currency = !empty($request->salary_currency) ? $request->salary_currency : [];
        $emp_salary = !empty($request->emp_salary) ? $request->emp_salary : [];
        $uan_no = !empty($request->uan_no) ? $request->uan_no : [];
        $grade = !empty($request->grade) ? $request->grade : [];
        $joining_date = !empty($request->joining_date) ? $request->joining_date : [];
        $resigning_date = !empty($request->resigning_date) ? $request->resigning_date : [];
        $reason_leaving = !empty($request->reason_leaving) ? $request->reason_leaving : [];
        $supervisor_name = !empty($request->supervisor_name) ? $request->supervisor_name : [];
        $supervisor_contact = !empty($request->supervisor_contact) ? $request->supervisor_contact : [];
        $supervisor_email = !empty($request->supervisor_email) ? $request->supervisor_email : [];
        $hr_name = !empty($request->hr_name) ? $request->hr_name : [];
        $hr_contact = !empty($request->hr_contact) ? $request->hr_contact : [];
        $hr_email = !empty($request->hr_name) ? $request->hr_email : [];

        $dataObject = CandidateInfoEmployeement::where('user_id', $user_id)->delete();

        foreach ($company_name as $key => $value) {
            $dataObject = new CandidateInfoEmployeement();
            $dataObject->user_id = $user_id;
            $dataObject->company_name = $company_name[$key];
            $dataObject->address = $address[$key];
            $dataObject->designation = $designation[$key];
            $dataObject->country_id = $country_id[$key];
            $dataObject->state_id = $state_id[$key];
            $dataObject->city_id = $city_id[$key];
            $dataObject->salary_currency = $salary_currency[$key];
            $dataObject->emp_salary = $emp_salary[$key];
            $dataObject->uan_no = $uan_no[$key];
            $dataObject->grade = $grade[$key];
            $dataObject->joining_date = $joining_date[$key];
            $dataObject->resigning_date = $resigning_date[$key];
            $dataObject->reason_leaving = $reason_leaving[$key];
            $dataObject->supervisor_name = $supervisor_name[$key];
            $dataObject->supervisor_contact = $supervisor_contact[$key];
            $dataObject->supervisor_email = $supervisor_email[$key];

            $dataObject->hr_name = $hr_name[$key];
            $dataObject->hr_contact = $hr_contact[$key];
            $dataObject->hr_email = $hr_email[$key];

            if (!empty($_FILES['upload_offer_letter']['name'][$key])) {

                $path = $_FILES['upload_offer_letter']['name'][$key];
                $temp = $_FILES['upload_offer_letter']['tmp_name'][$key];
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $filename = "offer_letter_" . $user_id . "" . time() . $key . "." . $ext;
                $pathto = public_path() . "/uploads/employeement/" . $filename;

                // Use common function for compression
                if (!compressImage($temp, $pathto, $ext, 20)) {
                    // If compression fails, just move the file
                    move_uploaded_file($temp, $pathto);
                }
                $dataObject->upload_offer_letter = "uploads/employeement/" . $filename;
            }
            if (!empty($_FILES['upload_experience_letter']['name'][$key])) {

                $path = $_FILES['upload_experience_letter']['name'][$key];
                $temp = $_FILES['upload_experience_letter']['tmp_name'][$key];
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $filename = "experience_letter_" . $user_id . "" . time() . $key . "." . $ext;
                $pathto = public_path() . "/uploads/employeement/" . $filename;

                // Use common function for compression
                if (!compressImage($temp, $pathto, $ext, 20)) {
                    // If compression fails, just move the file
                    move_uploaded_file($temp, $pathto);
                }
                $dataObject->upload_experience_letter = "uploads/employeement/" . $filename;
            }
            if (!empty($_FILES['upload_sallary_slip']['name'][$key])) {

                $path = $_FILES['upload_sallary_slip']['name'][$key];
                $temp = $_FILES['upload_sallary_slip']['tmp_name'][$key];
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $filename = "sallary_slip_" . $user_id . "" . time() . $key . "." . $ext;
                $pathto = public_path() . "/uploads/employeement/" . $filename;

                // Use common function for compression
                if (!compressImage($temp, $pathto, $ext, 20)) {
                    // If compression fails, just move the file
                    move_uploaded_file($temp, $pathto);
                }
                $dataObject->upload_sallary_slip = "uploads/employeement/" . $filename;
            }

            $dataObject->save();
        }


        $CandidateInfo = CandidateInfo::where('user_id', $user_id)->first();
        if (empty($CandidateInfo)) {
            $CandidateInfo = new CandidateInfo();
            $CandidateInfo->user_id = $user_id;
        }
        $CandidateInfo->is_employeement_completed = 1;
        $CandidateInfo->are_you_fresher = $are_you_fresher;
        $CandidateInfo->currently_working_organization = $currently_working_organization;
        $CandidateInfo->save();

        $CandidatePercentage = CandidatePercentage::where('user_id', $user_id)->where('module_name', 'Employment')->first();
        $CandidatePercentage->completed_percetage = 100;
        $CandidatePercentage->save();

        return array('status' => true, 'message' => 'Employeement Check Save Successfully!');
    }

    public function employment_fresher_save($request) {
        $user_id = Auth::user()->id;

        $are_you_fresher = 1;

        $CandidateInfo = CandidateInfo::where('user_id', $user_id)->first();
        if (empty($CandidateInfo)) {
            $CandidateInfo = new CandidateInfo();
            $CandidateInfo->user_id = $user_id;
        }
        $CandidateInfo->is_employeement_completed = 1;
        $CandidateInfo->are_you_fresher = $are_you_fresher;

        $CandidateInfo->save();

        return array('status' => true, 'message' => 'Employeement Check Save Successfully!');
    }
}
