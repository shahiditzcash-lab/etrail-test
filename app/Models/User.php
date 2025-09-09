<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
        use HasApiTokens, HasFactory, Notifiable;


    protected $table = 'users'; // custom table

    protected $primaryKey = 'id';

    protected $fillable = [
        'id', 'name', 'password', 'role', 'status'
    ];

    protected $hidden = [
        'password'
    ];

    // Tell Laravel which column is the password
    public function getAuthPassword()
    {
        return $this->password;
    }


}