<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'birthdate',
        'gender',
        'civil_status',
        'address',
        'contact_number',
        'household_id',
    ];

    protected $casts = [
        'birthdate' => 'date',
    ];

    // Relationships
    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function complaintsFiled()
    {
        return $this->hasMany(Blotter::class, 'complainant_id');
    }

    public function complaintsAgainst()
    {
        return $this->hasMany(Blotter::class, 'respondent_id');
    }

    // Accessor
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}