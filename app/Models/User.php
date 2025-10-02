<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users'; // Ensure Laravel knows the correct table name
    protected $primaryKey = 'id'; // Define the custom primary key
    public $incrementing = true; // If the primary key is auto-incrementing
    protected $keyType = 'int'; // Set the primary key type

    protected $fillable = [
       'username', 'first_name', 'middle_name', 'last_name', 'email', 'password', 'user_role', 
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isProgramHead()
    {
        return $this->user_role === 'program_head';
    }
    public function student()
    {
        return $this->hasOne(Student::class, 'user_id');
    }
    

}

