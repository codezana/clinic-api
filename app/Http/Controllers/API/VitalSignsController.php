<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\VitalSigns;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VitalSignsController extends Controller
{
     /**
     * Display a listing of all vitalsigns with medical history and vital signs.
     */
    public function index()
    {
        $vitalsigns = VitalSigns::all();

        //if doesn't exist
        if ($vitalsigns->isEmpty()) {
            return response()->json(['error' => 'No VitalSigns found'], 404);
        }

        $details = $vitalsigns->map(function ($vitalsign) {
            return [
                'id' => $vitalsign->id,
                'patient_id' => $vitalsign->patient_id,
                'temperature' => $vitalsign->temperature,
                'blood_pressure' => $vitalsign->blood_pressure,
                'heart_rate' => $vitalsign->heart_rate,
                'oxygen_saturation' => $vitalsign->oxygen_saturation,
                'weight' => $vitalsign->weight,
                'height' => $vitalsign->height
            ];
        });

        return response()->json($details);
    }


    /**
     * Display a specific vitalsign with medical history and vital signs.
     */
    public function show($id)
    {
        $vitalsign = VitalSigns::find($id);
        if (!$vitalsign) {
            return response()->json(['error' => 'VitalSign not found'], 404);
        }

        $details = [
            'id' => $vitalsign->id,
            'patient_id' => $vitalsign->patient_id,
            'temperature' => $vitalsign->temperature,
            'blood_pressure' => $vitalsign->blood_pressure,
            'heart_rate' => $vitalsign->heart_rate,
            'oxygen_saturation' => $vitalsign->oxygen_saturation,
            'weight' => $vitalsign->weight,
            'height' => $vitalsign->height
        ];

        return response()->json($details);
    }

    /**
     * Store a newly created vitalsign along with medical history and vital signs.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'temperature' => 'nullable|numeric',
            'blood_pressure' => 'nullable|string',
            'heart_rate' => 'nullable|integer',
            'oxygen_saturation' => 'nullable|integer',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {

            // Create vital signs
            VitalSigns::create([
                'patient_id' => $request->patient_id,
                'temperature' => $request->temperature,
                'blood_pressure' => $request->blood_pressure,
                'heart_rate' => $request->heart_rate,
                'oxygen_saturation' => $request->oxygen_saturation,
                'weight' => $request->weight,
                'height' => $request->height
            ]);

    
            return response()->json(['message' => 'VitalSign created successfully'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create VitalSign', 'details' => $e->getMessage()], 500);
        }
    }



    /**
     * Update an existing vitalsign’s details along with medical history and vital signs.
     */
    public function update(Request $request, $id)
    {
        $vitalsign = VitalSigns::find($id);
        if (!$vitalsign) {
            return response()->json(['error' => 'VitalSign not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'patient_id' => 'required|exists:patients,id',
            'temperature' => 'nullable|numeric',
            'blood_pressure' => 'nullable|string',
            'heart_rate' => 'nullable|integer',
            'oxygen_saturation' => 'nullable|integer',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
 
            // Update vital signs
            $vitalsign->update($request->only([
                'temperature',
                'blood_pressure',
                'heart_rate',
                'oxygen_saturation',
                'weight',
                'height'
            ]));

            return response()->json(['message' => 'VitalSign updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to update VitalSign', 'details' => $e->getMessage()], 500);
        }
    }

    /**
     * Remove a vitalsign and related records.
     */
    public function destroy($id)
    {
        $vitalsign = VitalSigns::find($id);
        if (!$vitalsign) {
            return response()->json(['error' => 'VitalSign not found'], 404);
        }

        $vitalsign->delete();
        return response()->json(['message' => 'VitalSign deleted successfully']);
    }
}
