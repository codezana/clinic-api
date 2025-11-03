<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;

class AppointmentsController extends Controller
{

    //Toggle status of an patient
    public function status($id, Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,pending,approved,rejected'
        ]);

        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        $patient->status = $validated['status'];
        $patient->save();

        return response()->json(['message' => 'Successfully updated patient status']);
    }


    //Get all Appointments
    public function index()
    {
        $patients = Patient::where('status', 'new','pending')->get();
        return response()->json($patients);
    }
}
