<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalHistory extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'medical_history';

    // Relaciones
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
