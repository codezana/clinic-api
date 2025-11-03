<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PatientFileController extends Controller
{
  // 🔹 Upload & Update Patient Files
  public function updateFile(Request $request, $id)
  {
    Log::info('Files:', ['files' => $request->file('files')]);
    $patient = Patient::find($id);

      if (!$patient) {
          return response()->json(['message' => 'Patient not found'], 404);
      }

      // Validate uploaded files
      $validatedData = $request->validate([
          'files' => 'nullable|array',
          'files.*' => 'nullable|file|mimes:pdf,jpeg,png,jpg,gif,svg'
      ]);

      $patientFolder = "uploads/{$patient->patient_code}";

      // Ensure directory exists
      if (!Storage::disk('public')->exists($patientFolder)) {
          Storage::disk('public')->makeDirectory($patientFolder);
      }

      $normalizeFilename = function ($filename) {
          return preg_replace('/[^a-zA-Z0-9._-]/', '_', strtolower($filename));
      };

      // Retrieve existing files from JSON
      $existingFiles = json_decode($patient->files, true) ?? [];

      $uploadedFiles = [];
      if ($request->hasFile('files')) {
          foreach ($request->file('files') as $file) {
              $normalizedFilename = $normalizeFilename($file->getClientOriginalName());

              // Check if the file already exists
              $exists = collect($existingFiles)->firstWhere('filename', $normalizedFilename);

              if (!$exists) {
                  $path = $file->storeAs($patientFolder, $normalizedFilename, 'public');

                  $uploadedFiles[] = [
                      'filename' => $path,
                      'uploaded_at' => now()->toDateTimeString(),
                      'uploader' => auth()->user()->name
                  ];
              }
          }
      }else {
          return response()->json(['error' => 'No files uploaded'], 400);
      }

      // Merge old and new files & update database
      $patient->files = !empty($uploadedFiles) ? json_encode(array_merge($existingFiles, $uploadedFiles)) : null;
      $patient->save();

      return response()->json(['success' => 'Files uploaded successfully', 'data' => $patient]);
  }

  // 🔹 View File (With Dynamic Content Type)
  public function show($id, $filename)
  {
      $patient = Patient::find($id);
      if (!$patient) {
          return response()->json(['message' => 'Patient not found'], 404);
      }

      $filePath = "uploads/{$patient->patient_code}/{$filename}";

      if (!Storage::disk('public')->exists($filePath)) {
          return response()->json(['message' => 'File not found'], 404);
      }

      $file = Storage::disk('public')->get($filePath);
      $mimeType = Storage::disk('public')->mimeType($filePath);

      return response($file, 200)->header('Content-Type', $mimeType);
  }

  // 🔹 Delete File
  public function destroy($id, $fileName)
  {
      $patient = Patient::find($id);
      if (!$patient) {
          return response()->json(['message' => 'Patient not found'], 404);
      }

      $files = json_decode($patient->files, true) ?? [];
      $patientFolder = "uploads/{$patient->patient_code}";
      $filePath = "{$patientFolder}/{$fileName}";

      // Remove file from JSON storage
      $updatedFiles = array_filter($files, fn($f) => basename($f['filename']) !== $fileName);

      // Delete file from storage
      if (Storage::disk('public')->exists($filePath)) {
          Storage::disk('public')->delete($filePath);
      }

      // Update database with new file list
      $patient->files = empty($updatedFiles) ? null : json_encode(array_values($updatedFiles));
      $patient->save();

      return response()->json(['message' => 'File deleted successfully']);
  }
    
    
    
}
