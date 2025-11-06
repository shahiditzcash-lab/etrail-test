<?php

use App\Models\WebTripBookingVisitors;
use App\Models\CommentHistory;
use Illuminate\Support\Facades\Session;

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

function getPermissionCategoryCandidate() {

    $user_id = Auth::user()->id;

    $user_profile = getCurrentUserProfile();
    $getPermissionModule = [];

    if (Session::has('getPermissionModule')) {
        $getPermissionModule = Session::get('getPermissionModule');
    } else {
        if ($user_profile->pricing_type == 2) {
            $getPermissionModule = App\Models\InitiateCheck::join('client_checks_packages', 'client_checks_packages.id', '=', 'initiate_check.case_check_ids')
                            ->join('case_check_masters', 'case_check_masters.id', '=', 'client_checks_packages.case_check_masters_id')
                            ->where('initiate_check.user_id', $user_id)
                            ->select('case_check_masters.*')
                            ->groupBy('case_check_masters.category_name')
                            ->get()->pluck('category_name')->toArray();
        }
        if ($user_profile->pricing_type == 1) {
            $pricing_plan_id = $user_profile->pricing_plan_id;

            $getPermissionModule = App\Models\CasePackageAccess::where('case_package_id', $pricing_plan_id)
                            ->join('case_check_masters', 'case_check_masters.id', '=', 'case_package_access.case_check_masters_id')
                            ->select('case_check_masters.*')
                            ->groupBy('case_check_masters.category_name')
                            ->get()->pluck('category_name')->toArray();
        }
        Session::put('getPermissionModule', $getPermissionModule);
    }


    return $getPermissionModule;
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
    /* $results = array(
      1 => 'Package',
      2 => 'Check',
      3 => 'Multiple Package',
      4 => 'Package + Check'
      ); */
    $results = array(
        1 => 'Package',
        2 => 'Check',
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

function SalaryCurrency() {
    $results = array(
        "AED" => "United Arab Emirates Dirham (AED)",
        "AFN" => "Afghan Afghani (AFN)",
        "ALL" => "Albanian Lek (ALL)",
        "AMD" => "Armenian Dram (AMD)",
        "ANG" => "Netherlands Antillean Guilder (ANG)",
        "AOA" => "Angolan Kwanza (AOA)",
        "ARS" => "Argentine Peso (ARS)",
        "AUD" => "Australian Dollar (AUD)",
        "AWG" => "Aruban Florin (AWG)",
        "AZN" => "Azerbaijani Manat (AZN)",
        "BAM" => "Bosnia and Herzegovina Convertible Mark (BAM)",
        "BBD" => "Barbadian Dollar (BBD)",
        "BDT" => "Bangladeshi Taka (BDT)",
        "BGN" => "Bulgarian Lev (BGN)",
        "BHD" => "Bahraini Dinar (BHD)",
        "BIF" => "Burundian Franc (BIF)",
        "BMD" => "Bermudian Dollar (BMD)",
        "BND" => "Brunei Dollar (BND)",
        "BOB" => "Bolivian Boliviano (BOB)",
        "BRL" => "Brazilian Real (BRL)",
        "BSD" => "Bahamian Dollar (BSD)",
        "BTN" => "Bhutanese Ngultrum (BTN)",
        "BWP" => "Botswana Pula (BWP)",
        "BYN" => "Belarusian Ruble (BYN)",
        "BZD" => "Belize Dollar (BZD)",
        "CAD" => "Canadian Dollar (CAD)",
        "CDF" => "Congolese Franc (CDF)",
        "CHF" => "Swiss Franc (CHF)",
        "CLP" => "Chilean Peso (CLP)",
        "CNY" => "Chinese Yuan (CNY)",
        "COP" => "Colombian Peso (COP)",
        "CRC" => "Costa Rican Colón (CRC)",
        "CUP" => "Cuban Peso (CUP)",
        "CVE" => "Cape Verdean Escudo (CVE)",
        "CZK" => "Czech Koruna (CZK)",
        "DJF" => "Djiboutian Franc (DJF)",
        "DKK" => "Danish Krone (DKK)",
        "DOP" => "Dominican Peso (DOP)",
        "DZD" => "Algerian Dinar (DZD)",
        "EGP" => "Egyptian Pound (EGP)",
        "ERN" => "Eritrean Nakfa (ERN)",
        "ETB" => "Ethiopian Birr (ETB)",
        "EUR" => "Euro (EUR)",
        "FJD" => "Fijian Dollar (FJD)",
        "FKP" => "Falkland Islands Pound (FKP)",
        "FOK" => "Faroese Króna (FOK)",
        "GBP" => "British Pound Sterling (GBP)",
        "GEL" => "Georgian Lari (GEL)",
        "GGP" => "Guernsey Pound (GGP)",
        "GHS" => "Ghanaian Cedi (GHS)",
        "GIP" => "Gibraltar Pound (GIP)",
        "GMD" => "Gambian Dalasi (GMD)",
        "GNF" => "Guinean Franc (GNF)",
        "GTQ" => "Guatemalan Quetzal (GTQ)",
        "GYD" => "Guyanese Dollar (GYD)",
        "HKD" => "Hong Kong Dollar (HKD)",
        "HNL" => "Honduran Lempira (HNL)",
        "HRK" => "Croatian Kuna (HRK)",
        "HTG" => "Haitian Gourde (HTG)",
        "HUF" => "Hungarian Forint (HUF)",
        "IDR" => "Indonesian Rupiah (IDR)",
        "ILS" => "Israeli New Shekel (ILS)",
        "IMP" => "Isle of Man Pound (IMP)",
        "INR" => "Indian Rupee (INR)",
        "IQD" => "Iraqi Dinar (IQD)",
        "IRR" => "Iranian Rial (IRR)",
        "ISK" => "Icelandic Króna (ISK)",
        "JEP" => "Jersey Pound (JEP)",
        "JMD" => "Jamaican Dollar (JMD)",
        "JOD" => "Jordanian Dinar (JOD)",
        "JPY" => "Japanese Yen (JPY)",
        "KES" => "Kenyan Shilling (KES)",
        "KGS" => "Kyrgyzstani Som (KGS)",
        "KHR" => "Cambodian Riel (KHR)",
        "KID" => "Kiribati Dollar (KID)",
        "KMF" => "Comorian Franc (KMF)",
        "KRW" => "South Korean Won (KRW)",
        "KWD" => "Kuwaiti Dinar (KWD)",
        "KYD" => "Cayman Islands Dollar (KYD)",
        "KZT" => "Kazakhstani Tenge (KZT)",
        "LAK" => "Lao Kip (LAK)",
        "LBP" => "Lebanese Pound (LBP)",
        "LKR" => "Sri Lankan Rupee (LKR)",
        "LRD" => "Liberian Dollar (LRD)",
        "LSL" => "Lesotho Loti (LSL)",
        "LYD" => "Libyan Dinar (LYD)",
        "MAD" => "Moroccan Dirham (MAD)",
        "MDL" => "Moldovan Leu (MDL)",
        "MGA" => "Malagasy Ariary (MGA)",
        "MKD" => "Macedonian Denar (MKD)",
        "MMK" => "Myanmar Kyat (MMK)",
        "MNT" => "Mongolian Tugrik (MNT)",
        "MOP" => "Macanese Pataca (MOP)",
        "MRU" => "Mauritanian Ouguiya (MRU)",
        "MUR" => "Mauritian Rupee (MUR)",
        "MVR" => "Maldivian Rufiyaa (MVR)",
        "MWK" => "Malawian Kwacha (MWK)",
        "MXN" => "Mexican Peso (MXN)",
        "MYR" => "Malaysian Ringgit (MYR)",
        "MZN" => "Mozambican Metical (MZN)",
        "NAD" => "Namibian Dollar (NAD)",
        "NGN" => "Nigerian Naira (NGN)",
        "NIO" => "Nicaraguan Córdoba (NIO)",
        "NOK" => "Norwegian Krone (NOK)",
        "NPR" => "Nepalese Rupee (NPR)",
        "NZD" => "New Zealand Dollar (NZD)",
        "OMR" => "Omani Rial (OMR)",
        "PAB" => "Panamanian Balboa (PAB)",
        "PEN" => "Peruvian Nuevo Sol (PEN)",
        "PGK" => "Papua New Guinean Kina (PGK)",
        "PHP" => "Philippine Peso (PHP)",
        "PKR" => "Pakistani Rupee (PKR)",
        "PLN" => "Polish Zloty (PLN)",
        "PYG" => "Paraguayan Guarani (PYG)",
        "QAR" => "Qatari Riyal (QAR)",
        "RON" => "Romanian Leu (RON)",
        "RSD" => "Serbian Dinar (RSD)",
        "RUB" => "Russian Ruble (RUB)",
        "RWF" => "Rwandan Franc (RWF)",
        "SAR" => "Saudi Riyal (SAR)",
        "SBD" => "Solomon Islands Dollar (SBD)",
        "SCR" => "Seychellois Rupee (SCR)",
        "SDG" => "Sudanese Pound (SDG)",
        "SEK" => "Swedish Krona (SEK)",
        "SGD" => "Singapore Dollar (SGD)",
        "SHP" => "Saint Helena Pound (SHP)",
        "SLL" => "Sierra Leonean Leone (SLL)",
        "SOS" => "Somali Shilling (SOS)",
        "SRD" => "Surinamese Dollar (SRD)",
        "SSP" => "South Sudanese Pound (SSP)",
        "STN" => "São Tomé and Príncipe Dobra (STN)",
        "SYP" => "Syrian Pound (SYP)",
        "SZL" => "Swazi Lilangeni (SZL)",
        "THB" => "Thai Baht (THB)",
        "TJS" => "Tajikistani Somoni (TJS)",
        "TMT" => "Turkmenistani Manat (TMT)",
        "TND" => "Tunisian Dinar (TND)",
        "TOP" => "Tongan Pa'anga (TOP)",
        "TRY" => "Turkish Lira (TRY)",
        "TTD" => "Trinidad and Tobago Dollar (TTD)",
        "TVD" => "Tuvaluan Dollar (TVD)",
        "TWD" => "New Taiwan Dollar (TWD)",
        "TZS" => "Tanzanian Shilling (TZS)",
        "UAH" => "Ukrainian Hryvnia (UAH)",
        "UGX" => "Ugandan Shilling (UGX)",
        "USD" => "United States Dollar (USD)",
        "UYU" => "Uruguayan Peso (UYU)",
        "UZS" => "Uzbekistan Som (UZS)",
        "VES" => "Venezuelan Bolívar (VES)",
        "VND" => "Vietnamese Dong (VND)",
        "VUV" => "Vanuatu Vatu (VUV)",
        "WST" => "Samoan Tala (WST)",
        "XAF" => "CFA Franc BEAC (XAF)",
        "XCD" => "East Caribbean Dollar (XCD)",
        "XDR" => "Special Drawing Rights (XDR)",
        "XOF" => "CFA Franc BCEAO (XOF)",
        "XPF" => "CFP Franc (XPF)",
        "YER" => "Yemeni Rial (YER)",
        "ZAR" => "South African Rand (ZAR)",
        "ZMW" => "Zambian Kwacha (ZMW)",
        "ZWL" => "Zimbabwean Dollar (ZWL)"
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
