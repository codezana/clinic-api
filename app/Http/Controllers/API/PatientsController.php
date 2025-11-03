<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\{Patient, MedicalHistory, VitalSigns};
use Illuminate\Support\Facades\Storage;

class PatientsController extends Controller
{
    /**
     * Display a listing of all patients with medical history and vital signs.
     */
    public function index()
    {
        $patients = Patient::all();

        //if doesn't exist
        if ($patients->isEmpty()) {
            return response()->json(['error' => 'No patients found'], 404);
        }

        $details = $patients->map(function ($patient) {
            return [
                'id' => $patient->id,
                'patient_code' => $patient->patient_code,
                'full_name' => $patient->full_name,
                'age' => $patient->age,
                'gender' => $patient->gender,
                'phone_number' => $patient->phone_number,
                'address' => $patient->address,
                'status' => $patient->status,
                'username' => $patient->user->name
            ];
        });

        return response()->json($details);
    }


    /**
     * Display a specific patient with medical history and vital signs.
     */
    public function show($id)
    {
        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        $details = [
            'id' => $patient->id,
            'patient_code' => $patient->patient_code,
            'full_name' => $patient->full_name,
            'age' => $patient->age,
            'gender' => $patient->gender,
            'phone_number' => $patient->phone_number,
            'address' => $patient->address,
            'status' => $patient->status,
            'username' => $patient->user->name,
        ];

        return response()->json($details);
    }

    /**
     * Store a newly created patient along with medical history and vital signs.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string',
            'age' => 'required|numeric',
            'gender' => 'required|string',
            'phone_number' => 'required|string',
            'address' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Create patient
            $patient = Patient::create([
                'user_id' => auth()->user()->id,
                'patient_code' => sprintf('%04d', Patient::count() + 1),
                'full_name' => $request->full_name,
                'age' => $request->age,
                'gender' => $request->gender,
                'phone_number' => $request->phone_number,
                'address' => $request->address
            ]);

            return response()->json(['message' => 'Patient created successfully'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create patient', 'details' => $e->getMessage()], 500);
        }
    }



    /**
     * Update an existing patient’s details along with medical history and vital signs.
     */
    public function update(Request $request, $id)
    {
        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'full_name' => 'string',
            'age' => 'numeric',
            'gender' => 'string',
            'phone_number' => 'string',
            'address' => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            // Update patient
            $patient->update($request->only(['full_name', 'age', 'gender', 'phone_number', 'address']));

            return response()->json(['message' => 'Patient updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update patient', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove a patient and related records.
     */
    public function destroy($id)
    {
        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        // Define patient folder path
        $patientFolder = "uploads/{$patient->patient_code}";

        // Delete associated files and folder
        if (Storage::disk('public')->exists($patientFolder)) {
            Storage::disk('public')->deleteDirectory($patientFolder);
        }

        $patient->delete();

        // After delete, re-index patient codes sequentially
        $patients = Patient::orderBy('patient_code')->get();
        $patientCode = 1;
        foreach ($patients as $patient) {
            $patient->patient_code = str_pad($patientCode, 4, '0', STR_PAD_LEFT);
            $patient->save();
            $patientCode++;
        }

        return response()->json(['message' => 'Patient deleted successfully']);
    }


   public function oneView($id)
   {
       $patient = Patient::find($id);
       if (!$patient) {
           return response()->json(['error' => 'Patient not found'], 404);
       }
       $details = [
        'id' => $patient->id,
        'patient_code' => $patient->patient_code,
        'full_name' => $patient->full_name,
        'age' => $patient->age,
        'gender' => $patient->gender,
        'phone_number' => $patient->phone_number,
        'address' => $patient->address,
        'status' => $patient->status,
        'username' => $patient->user->name,
        'has_diabetes' => optional($patient->medicalHistory)->has_diabetes ?? null,
        'has_hypertension' => optional($patient->medicalHistory)->has_hypertension ?? null,
        'has_heart_disease' => optional($patient->medicalHistory)->has_heart_disease ?? null,
        'has_allergies' => optional($patient->medicalHistory)->has_allergies ?? null,
        'allergy_details' => optional($patient->medicalHistory)->allergy_details ?? null,
        'current_medications' => optional($patient->medicalHistory)->current_medications ?? null,
        'temperature' => optional($patient->vitalSigns)->temperature ?? null,
        'blood_pressure' => optional($patient->vitalSigns)->blood_pressure ?? null,
        'heart_rate' => optional($patient->vitalSigns)->heart_rate ?? null,
        'oxygen_saturation' => optional($patient->vitalSigns)->oxygen_saturation ?? null,
        'weight' => optional($patient->vitalSigns)->weight ?? null,
        'height' => optional($patient->vitalSigns)->height ?? null,
        'files' => json_decode($patient->files, true) ?? null,
    ];

       return response()->json($details);
   }


}
