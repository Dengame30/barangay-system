<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Household extends Model
{
    use HasFactory;

    protected $fillable = [
        'address',
        'house_number',
        'head_resident_id',
    ];

    // Relationships
    public function residents()
    {
        return $this->hasMany(Resident::class);
    }

    public function headResident()
    {
        return $this->belongsTo(Resident::class, 'head_resident_id');
    }
}