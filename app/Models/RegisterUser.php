<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // <-- Important
use Illuminate\Notifications\Notifiable;

class RegisterUser extends Authenticatable
{
    use Notifiable;

    protected $table = 'tbl_register_user'; // custom table

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id', 'user_name', 'user_email', 'user_mobile', 'user_password', 'status','status'
    ];

    protected $hidden = [
        'password'
    ];

    // Tell Laravel which column is the password
    public function getAuthPassword()
    {
        return $this->password;
    }

    // Optional: If you want to use email login
    public function getAuthIdentifierName()
    {
        return 'admin_email_id';
    }
}