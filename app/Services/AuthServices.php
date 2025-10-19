<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
// ------------ Model ------------------
use App\Models\User;
use Auth;

class AuthServices {

    /**
     * {@inheritDoc}
     */
    public function checkLoginRole($validator, $request) {

        $credentials = [
            'email' => $request->email,
            'password' => $request->password // Important: use 'password' here
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $redirect_url = url('/dashboard');
            if (Auth::user()->role == 1) {
                $redirect_url = url('/admin/dashboard');
            }
            if (Auth::user()->role == 3) {
                $redirect_url = url('/client/dashboard');
            }

            return [
                'status' => true,
                'message' => 'Login successful',
                'redirect_url' => $redirect_url
            ];
        } else {
            return [
                'status' => false,
                'message' => 'Email or Password incorrect! Please Try again!',
                'redirect_url' => ''
            ];
        }
        /*
          // Validate inputs
          $credentials = [
          'admin_email_id' => $request->email,
          'admin_password' => $request->password
          ];

          $admin = Admin::where($credentials)->first();

          if (!empty($admin)) {
          $request->session()->regenerate();
          // Store user details in session
          session([
          'id' => $admin->id,
          'admin_id' => $admin->admin_id,
          'email' => $admin->admin_email_id,
          'name' => $admin->admin_name,
          'mobile' => $admin->admin_mobile,
          'role' => 'Admin' // if role column exists
          ]);
          return [
          'status' => true,
          'message' => 'Login successful',
          'redirect_url' => url('/dashboard')
          ];
          } else {
          return [
          'status' => false,
          'message' => 'Email or Password incorrect! Please Try again!',
          'redirect_url' => ''
          ];
          } */
    }

    public function checkCandidateLoginRole($validator, $request) {

        $credentials = [
            'username' => $request->username,
            'password' => $request->password // Important: use 'password' here
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $redirect_url = url('/candidate');
            return [
                'status' => true,
                'message' => 'Login successful',
                'redirect_url' => $redirect_url
            ];
        } else {
            return [
                'status' => false,
                'message' => 'Email or Password incorrect! Please Try again!',
                'redirect_url' => ''
            ];
        }
        /*
          // Validate inputs
          $credentials = [
          'admin_email_id' => $request->email,
          'admin_password' => $request->password
          ];

          $admin = Admin::where($credentials)->first();

          if (!empty($admin)) {
          $request->session()->regenerate();
          // Store user details in session
          session([
          'id' => $admin->id,
          'admin_id' => $admin->admin_id,
          'email' => $admin->admin_email_id,
          'name' => $admin->admin_name,
          'mobile' => $admin->admin_mobile,
          'role' => 'Admin' // if role column exists
          ]);
          return [
          'status' => true,
          'message' => 'Login successful',
          'redirect_url' => url('/dashboard')
          ];
          } else {
          return [
          'status' => false,
          'message' => 'Email or Password incorrect! Please Try again!',
          'redirect_url' => ''
          ];
          } */
    }

}
