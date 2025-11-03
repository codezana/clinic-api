<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\{
    HomeController,
    AuthController,
    PatientsController,
    PatientFileController,
    AppointmentsController,
    MedicalController,
    VitalSignsController,
    ReportController
};

Route::middleware('json')->group(function () {

    // Auth
    Route::post('login', [AuthController::class, 'login']);

    //View Patient Files
    Route::get('view-files/{id}/{filename}', [PatientFileController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('logout', [AuthController::class, 'logout']);

        // User
        Route::get('user', [AuthController::class, 'index']);
        Route::get('user/{id}', [AuthController::class, 'show']);
        Route::put('user/{id}', [AuthController::class, 'update']);
        Route::post('store', [AuthController::class, 'store']);
        Route::delete('user/{id}', [AuthController::class, 'destroy']);
        Route::post('reset', [AuthController::class, 'resetPassword']);



        // Home
        Route::get('home', [HomeController::class, 'index']);


        // Patients
        Route::apiResource('patients', PatientsController::class);


        // add Appointments by toggle status of a patient
        Route::patch('patients/{id}/status', [AppointmentsController::class, 'status']);
        Route::get('appointments', [AppointmentsController::class, 'index']);


        // Patient Files
      
        Route::post('patient-files/{id}', [PatientFileController::class, 'updatefile']);

        // Patient Files Delete by name or path
        Route::delete('patient-files/{id}/{fileName}', [PatientFileController::class, 'destroy']);

        // Medical History
        Route::apiResource('medical', MedicalController::class);

        // Vital Signs
        Route::apiResource('vital', VitalSignsController::class);


        // One View Patient
        Route::get('view/{id}', [PatientsController::class, 'oneView']);

        // Reports
        Route::get('reports/summary', [ReportController::class, 'summary']);
        Route::get('reports/demographics', [ReportController::class, 'demographics']);
        Route::get('reports/activity', [ReportController::class, 'patientActivity']);
        Route::get('reports/file-uploads', [ReportController::class, 'fileUploadReport']);
        Route::get('reports/contact', [ReportController::class, 'contactReport']);
    });
});
