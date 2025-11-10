<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CountryMaster extends Model {

    use HasFactory;

    protected $table = 'country_master'; // custom table

    public static function getCountryName($id) {

        $results = self::where('country_id', $id)->first();
        $country_name = '';
        if (!empty($results)) {
            $country_name = $results->country_name;
        }
        return $country_name;
    }
}
