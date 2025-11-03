<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\MedicalHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MedicalController extends Controller
{
      /**
     * Display a listing of all Medicals with medical history and vital signs.
     */
    public function index()
    {
        $medicals = MedicalHistory::all();

        //if doesn't exist
        if ($medicals->isEmpty()) {
            return response()->json(['error' => 'No Medicals found'], 404);
        }

        $details = $medicals->map(function ($medical) {
            return [
                'id' => $medical->id,
                'has_diabetes' => $medical->has_diabetes,
                'has_hypertension' => $medical->has_hypertension,
                'has_heart_disease' => $medical->has_heart_disease,
                'has_allergies' => $medical->has_allergies,
                'allergy_details' => $medical->allergy_details,
                'current_medications' => $medical->current_medications,
            ];
        });

        return response()->json($details);
    }


    /**
     * Display a specific Medical with medical history and vital signs.
     */
    public function show($id)
    {
        $medical = MedicalHistory::find($id);
        if (!$medical) {
            return response()->json(['error' => 'Medical not found'], 404);
        }

        $details = [
            'id' => $medical->id,
            'has_diabetes' => $medical->has_diabetes,
            'has_hypertension' => $medical->has_hypertension,
            'has_heart_disease' => $medical->has_heart_disease,
            'has_allergies' => $medical->has_allergies,
            'allergy_details' => $medical->allergy_details,
            'current_medications' => $medical->current_medications,
        ];

        return response()->json($details);
    }

    /**
     * Store a newly created Medical along with medical history and vital signs.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'has_diabetes' => 'boolean',
            'has_hypertension' => 'boolean',
            'has_heart_disease' => 'boolean',
            'has_allergies' => 'boolean',
            'allergy_details' => 'nullable|string',
            'current_medications' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {

            // Create vital signs
            MedicalHistory::create([
                'patient_id' => $request->patient_id,
                'has_diabetes' => $request->has_diabetes ?? false,
                'has_hypertension' => $request->has_hypertension ?? false,
                'has_heart_disease' => $request->has_heart_disease ?? false,
                'has_allergies' => $request->has_allergies ?? false,
                'allergy_details' => $request->allergy_details,
                'current_medications' => $request->current_medications
            ]);

    
            return response()->json(['message' => 'Medical created successfully'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create Medical', 'details' => $e->getMessage()], 500);
        }
    }



    /**
     * Update an existing Medical’s details along with medical history and vital signs.
     */
    public function update(Request $request, $id)
    {
        $medical = MedicalHistory::find($id);
        if (!$medical) {
            return response()->json(['error' => 'Medical not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'has_diabetes' => 'boolean',
            'has_hypertension' => 'boolean',
            'has_heart_disease' => 'boolean',
            'has_allergies' => 'boolean',
            'allergy_details' => 'nullable|string',
            'current_medications' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
 
            // Update vital signs
            $medical->update($request->only([
                'has_diabetes',
                'has_hypertension',
                'has_heart_disease',
                'has_allergies',
                'allergy_details',
                'current_medications'
            ]));

            return response()->json(['message' => 'Medical updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update Medical', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove a Medical and related records.
     */
    public function destroy($id)
    {
        $medical = MedicalHistory::find($id);
        if (!$medical) {
            return response()->json(['error' => 'Medical not found'], 404);
        }

        $medical->delete();
        return response()->json(['message' => 'Medical deleted successfully']);
    }
}
