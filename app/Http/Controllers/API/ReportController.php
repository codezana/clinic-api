<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Patient;

class ReportController extends Controller
{
    public function summary()
    {
        // Total Patients
        $totalPatients = Patient::count();

        // Count by Status
        $statusCounts = Patient::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // Count by Gender
        $genderCounts = Patient::select('gender', DB::raw('COUNT(*) as count'))
            ->groupBy('gender')
            ->pluck('count', 'gender');

        // Patients Per Month (Last 6 Months)
        $patientsPerMonth = Patient::select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->pluck('count', 'month');

        return response()->json([
            'total_patients' => $totalPatients,
            'status_counts' => $statusCounts,
            'gender_counts' => $genderCounts,
            'patients_per_month' => $patientsPerMonth
        ]);
    }


    public function demographics()
    {
        // Age Distribution
        $ageGroups = [
            '0-10' => Patient::whereBetween('age', [0, 10])->count(),
            '11-20' => Patient::whereBetween('age', [11, 20])->count(),
            '21-30' => Patient::whereBetween('age', [21, 30])->count(),
            '31-40' => Patient::whereBetween('age', [31, 40])->count(),
            '41-50' => Patient::whereBetween('age', [41, 50])->count(),
            '51+' => Patient::where('age', '>', 50)->count(),
        ];

        // Gender Breakdown
        $genderCounts = Patient::select('gender', DB::raw('COUNT(*) as count'))
            ->groupBy('gender')
            ->pluck('count', 'gender');

        // Patients by Location
        $locationCounts = Patient::select('address', DB::raw('COUNT(*) as count'))
            ->groupBy('address')
            ->pluck('count', 'address');

        return response()->json([
            'age_distribution' => $ageGroups,
            'gender_counts' => $genderCounts,
            'patients_by_location' => $locationCounts
        ]);
    }

    public function patientActivity()
    {
        // Patients Registered by User
        $patientsByUser = Patient::select('user_id', DB::raw('COUNT(*) as count'))
            ->groupBy('user_id')
            ->pluck('count', 'user_id');

        // Daily Registrations (Last 30 Days)
        $dailyRegistrations = Patient::select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->pluck('count', 'date');

        // Weekly Registrations (Last 12 Weeks)
        $weeklyRegistrations = Patient::select(DB::raw('YEARWEEK(created_at) as week'), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subWeeks(12))
            ->groupBy('week')
            ->pluck('count', 'week');

        // Monthly Registrations (Last 12 Months)
        $monthlyRegistrations = Patient::select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('month')
            ->pluck('count', 'month');

        return response()->json([
            'patients_by_user' => $patientsByUser,
            'daily_registrations' => $dailyRegistrations,
            'weekly_registrations' => $weeklyRegistrations,
            'monthly_registrations' => $monthlyRegistrations,
        ]);
    }

    public function fileUploadReport()
    {
        $patientsWithFiles = Patient::whereNotNull('files')->get();

        $details = $patientsWithFiles->map(function ($patient) {
            return [
                'id' => $patient->id,
                'patient_code'=> $patient->patient_code,
                'full_name' => $patient->full_name,
                'age' => $patient->age,
                'gender' => $patient->gender,
                'phone_number' => $patient->phone_number,
                'address' => $patient->address,
                'status' => $patient->status,
                'files' => json_decode($patient->files),
                'end_date' => Carbon::parse($patient->updated_at)->format('d-m-Y'),
            ];
        });

        return response()->json($details);
    }



    public function contactReport()
    {
        $patientsWithPhone = Patient::whereNotNull('phone_number')->get(['full_name', 'phone_number']);

        return response()->json([
            'patients_with_phone' => $patientsWithPhone
        ]);
    }


}
