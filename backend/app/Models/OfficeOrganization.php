<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfficeOrganization extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_id',
        'first_name',
        'middle_name',
        'last_name',
        'organization_id',
        'position',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function clearancesAsOffice()
    {
        return $this->hasMany(Clearance::class, 'organization_id');
    }

    public function clearancesAsSignatory()
    {
        return $this->hasMany(Clearance::class, 'signatory_id');
    }

    public function userClearances()
    {
        return $this->hasMany(UserClearance::class, 'signatory_id');
    }

    // Accessor for full name
    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }
}