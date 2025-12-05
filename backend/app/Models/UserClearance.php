<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserClearance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'student_school_id',
        'clearance_period_id',
        'clearance_id',
        'organization_id',
        'requirement_name',
        'signatory_id',
        'signatory_position',
        'status',
        'remarks',
        'date_signed',
    ];

    protected $casts = [
        'date_signed' => 'datetime',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function clearancePeriod()
    {
        return $this->belongsTo(ClearancePeriod::class);
    }

    public function clearance()
    {
        return $this->belongsTo(Clearance::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function signatory()
    {
        return $this->belongsTo(OfficeOrganization::class, 'signatory_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSigned($query)
    {
        return $query->where('status', 'signed');
    }

    public function scopeDeficient($query)
    {
        return $query->where('status', 'deficient');
    }

    public function scopeDone($query)
    {
        return $query->where('status', 'done');
    }
}