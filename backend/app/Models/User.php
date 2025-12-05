<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'school_id',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    // Relationships
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function officeOrganization()
    {
        return $this->hasOne(OfficeOrganization::class);
    }

    public function userClearances()
    {
        return $this->hasMany(UserClearance::class, 'student_id');
    }
}