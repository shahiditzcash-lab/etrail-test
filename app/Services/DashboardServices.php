<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
//*************Model****************************
use App\Models\UserProfile;
use App\Models\Admin;
use App\Models\ManageCaseRegister;
use App\Models\CandidatePercentage;
use Auth;

class DashboardServices {

    /**
     * {@inheritDoc}
     */
    public function NewCases($request) {
        $total = ManageCaseRegister::whereIn('status', [0, 2, 3])->where('final_form_submit', 1)->count();
        return array('status' => true, 'total' => $total);
    }

    public function SaveSignature($request) {
        $users = getCurrentUser();
        $user_id = $users->id;
        $user_profile = UserProfile::where('user_id', $user_id)->first();

        $user_profile->signature_type = $request->type_signature_name;
        $user_profile->draw_signature = $request->draw_signature;

        if ($request->hasFile('signature_file')) {

            if (!empty($user_profile->signature_file)) {
                try {
                    unlink(public_path("uploads/" . $user_profile->signature_file));
                } catch (\Exception $e) {

                }
            }
            $file = $request->file('signature_file');
            $filename = time() . rand(111, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/signature'), $filename);

            $user_profile->signature_file = 'signature/' . $filename;
        }
        $user_profile->save();

        $CandidatePercentage = CandidatePercentage::where('user_id', $user_id)->where('module_name', 'Signature')->first();
        $CandidatePercentage->completed_percetage = 100;
        $CandidatePercentage->save();

        return array('status' => true, 'message' => 'Signature Saved successfully!');
    }
}
