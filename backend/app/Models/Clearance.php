<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clearance extends Model
{
    use HasFactory;

    protected $fillable = [
        'clearance_period_id',
        'organization_id',
        'requirement_name',
        'requirement_description',
        'signatory_id',
        'signatory_position',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function clearancePeriod()
    {
        return $this->belongsTo(ClearancePeriod::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function signatory()
    {
        return $this->belongsTo(OfficeOrganization::class, 'signatory_id');
    }

    public function userClearances()
    {
        return $this->hasMany(UserClearance::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}