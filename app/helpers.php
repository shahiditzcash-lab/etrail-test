<?php

use App\Models\WebTripBookingVisitors;
use App\Models\CommentHistory;

function random_code($character) {
    /* $characters = 'abcdefghijklmnopqrstuvwxy0123456789zABCDEFGHIJKLMNOPQRSTUVWXYZ';
      $randomString = '';

      for ($i = 0; $i < $character; $i++) {
      $index = rand(0, strlen($characters) - 1);
      $randomString .= $characters[$index];
      }
      return $randomString;
     */
    return "password";
}

function date_convert($date, $format) {
    return \Carbon\Carbon::createFromFormat('Y-m-d', $date)->format($format);
}

function IndiaDateStandardFormat($date) {
    return date('d-M-Y', strtotime($date));
}

function IndiaDateTimeStandardFormat($date) {
    return date('d/m/Y H:i:s', strtotime($date));
}

function current_date() {
    return date('Y-m-d');
}

function UTCtoLocalDateFormat($utc, $is_date_only) {
    // Create a new DateTime object in UTC timezone
    $utcDate = new DateTime($utc, new DateTimeZone("UTC"));

    // Convert to Asia/Kolkata timezone
    $utcDate->setTimezone(new DateTimeZone("Asia/Kolkata"));

    // Return formatted date string
    $dateTime = IndiaDateTimeStandardFormat($utcDate->format("Y-m-d H:i:s"));
    if ($is_date_only == 1) {
        $dateTime = IndiaDateStandardFormat($utcDate->format("Y-m-d"));
    }
    return $dateTime;
}

function encrypt_data($simple_string) {

    $ciphering = "AES-128-CTR";
    $iv_length = openssl_cipher_iv_length($ciphering);
    $options = 0;
    $encryption_iv = '1234567891011121';
    $encryption_key = "GeeksforGeeks";
    $encryption = openssl_encrypt($simple_string, $ciphering,
            $encryption_key, $options, $encryption_iv);

    return $encryption;
}

function decrypt_data($encryption) {
    $ciphering = "AES-128-CTR";
    $decryption_iv = '1234567891011121';
    $decryption_key = "GeeksforGeeks";
    $options = 0;
    $decryption = openssl_decrypt($encryption, $ciphering,
            $decryption_key, $options, $decryption_iv);

    return $decryption;
}

function getCurrentUser() {
//    $user = Auth::guard('admin')->user();
    $user = Auth::user();

    if ($user->role == 1) {
        $user->role = "Admin";
    }
    if ($user->role == 2) {
        $user->role = "User";
    }
    if ($user->role == 3) {
        $user->role = "Client";
    }

    /* $loginData = array();
      if (!empty($user)) {
      $loginData = array(
      'id' => $user->id,
      'admin_id' => $user->admin_id,
      'name' => $user->admin_name,
      'email' => $user->admin_email_id,
      'mobile' => $user->admin_mobile,
      'role' => "Admin"
      );
      } */

    return $user;
}

function getCurrentUserProfile() {

    $user_id = Auth::user()->id;

    $user = App\Models\User::join('users_profile', 'users_profile.user_id', '=', 'users.id')->where('users.id', $user_id)
            ->select(
                    'users.username',
                    'users.name',
                    'users.email',
                    'users.mobile',
                    'users.address',
                    'users.profile_image',
                    'users.country_id',
                    'users.state_id',
                    'users.city_id',
                    'users.pincode',
                    'users.user_type',
                    'users.gender',
                    'users.role',
                    'users.created_by',
                    'users_profile.*',
                    'users.mobile AS user_profile_mobile',
                    'users.id'
            )
            ->first();

    return $user;
}

function LegalIdentity() {
    $results = array(
        1 => 'Ltd',
        2 => 'Pvt.Ltd',
        3 => 'Proprietorship',
        4 => 'Partnership', 'LLP'
    );
    return $results;
}

function ClientIndustry() {
    $results = array(
        1 => 'IT',
        2 => 'Pvt.Ltd',
        3 => 'Proprietorship',
        4 => 'Partnership',
        5 => 'LLP'
    );
    return $results;
}

function PricingType() {
    $results = array(
        1 => 'Package',
        2 => 'Check',
        3 => 'Multiple Package',
        4 => 'Package + Check'
    );
    return $results;
}

function Qualification() {
    $results = array(
        1 => "10th/Secondary/Metrics",
        2 => "12th/Senior Secondary",
        3 => "Graduation",
        4 => "Post Graduation Diploma",
        5 => "Post Graduate",
        6 => "Doctorate"
    );
    return $results;
}

function University() {
    $results = array(
        1 => "IEC University",
        2 => "Arni University",
        3 => "APG (Alakh Prakash Goyal) Shimla University",
        4 => "Baddi University of Emerging Sciences and Technologies",
        5 => "Bahra University",
        6 => "Central University of Himachal Pradesh",
        7 => "Chitkara University",
        8 => "Chaudhary Sarwan Kumar Himachal Pradesh Krishi Vishvavidyalaya",
        9 => "Dr. Yashwant Singh Parmar University of Horticulture and Forestry",
        10 => "Eternal University",
        11 => "Himachal Pradesh Technical University",
        12 => "Himachal Pradesh University",
        13 => "Jaypee University of Information Technology",
        14 => "Maharishi Markandeshwar University Solan",
        15 => "Manav Bharti University",
        16 => "Shoolini University of Biotechnology and Management Sciences",
        17 => "Sri Sai University",
        18 => "Indian Institute of Technology Mandi",
        19 => "APG (Alakh Prakash Goyal) Shimla University, Shimla (The Queen of Hills), Himachal Pradesh",
        20 => "Abhilashi University, Mandi Distt. Mandi",
        21 => "others"
    );
    return $results;
}

function ModeVerification() {
    $results = array(
        1 => 'Verbal',
        2 => 'Written'
    );
    return $results;
}

function compressImage($sourcePath, $destinationPath, $extension, $quality = 20) {
    // Check if the file is an image
    $check = getimagesize($sourcePath);
    if ($check === false) {
        return false; // Not an image
    }

    // Allowed extensions
    $allowedExt = ['jpg', 'jpeg', 'png'];
    if (!in_array(strtolower($extension), $allowedExt)) {
        return false; // Invalid extension
    }

    // Create image resource based on extension
    switch (strtolower($extension)) {
        case 'png':
            $image = imagecreatefrompng($sourcePath);
            break;
        case 'jpg':
        case 'jpeg':
            $image = imagecreatefromjpeg($sourcePath);
            break;
    }

    // Save as JPEG with given quality
    imagejpeg($image, $destinationPath, $quality);

    // Free memory
    imagedestroy($image);

    return true;
}
