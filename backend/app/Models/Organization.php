<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'org_role',
        'org_type',
    ];

    // Relationships
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function officeOrganizations()
    {
        return $this->hasMany(OfficeOrganization::class);
    }

    public function clearances()
    {
        return $this->hasMany(Clearance::class);
    }

    public function userClearances()
    {
        return $this->hasMany(UserClearance::class);
    }
}