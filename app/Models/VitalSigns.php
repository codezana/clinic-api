<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VitalSigns extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
