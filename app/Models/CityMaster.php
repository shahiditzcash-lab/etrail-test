<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CityMaster extends Model {

    use HasFactory;

    protected $table = 'city_master'; // custom table

     public static function getCityName($id) {

        $results = self::where('city_id', $id)->first();
        $name = '';
        if (!empty($results)) {
            $name = $results->city_name;
        }
        return $name;
    }

}
