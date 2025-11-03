<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Patient, MedicalHistory, VitalSigns, PatientFile};

class HomeController extends Controller
{
    public function index()
    {
        // Total Patients
        $totalPatients = Patient::count();

        // Patients with medical conditions
        $patientsWithDiabetes = MedicalHistory::where('has_diabetes', true)->count();
        $patientsWithHypertension = MedicalHistory::where('has_hypertension', true)->count();
        $patientsWithHeartDisease = MedicalHistory::where('has_heart_disease', true)->count();

        // Average vital signs
        $averageTemperature = VitalSigns::avg('temperature');
        $averageHeartRate = VitalSigns::avg('heart_rate');
        
        return response()->json([
            'total_patients' => $totalPatients,
            'patients_with_diabetes' => $patientsWithDiabetes,
            'patients_with_hypertension' => $patientsWithHypertension,
            'patients_with_heart_disease' => $patientsWithHeartDisease,
            'average_temperature' => number_format($averageTemperature, 2),
            'average_heart_rate' => number_format($averageHeartRate, 2),
        ]);
    }
}
