<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StateMaster extends Model {

    use HasFactory;

    protected $table = 'state_master'; // custom table


     public static function getStateName($id) {

        $results = self::where('state_id', $id)->first();
        $name = '';
        if (!empty($results)) {
            $name = $results->state_name;
        }
        return $name;
    }
}
