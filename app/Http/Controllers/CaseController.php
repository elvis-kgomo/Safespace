<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Incident; // Updated to use the correct model
use Illuminate\Support\Str;

class CaseController extends Controller
{
    public function store(Request $request)
    {
        // Step 1: Generate the case number before saving the record.
        $caseNumber = 'CASE-' . Str::upper(Str::random(8));

        // Step 2: Create the record with the initial data and the new case number.
        // We now perform the entire save in a single, atomic operation.
        $case = Incident::create([
            'case_number' => $caseNumber,
            'full_name' => $request->input('full_name'),
            'description' => $request->input('description'),
            'reporter_email' => $request->input('reporter_email'),
            'phone_number' => $request->input('phoneNumber'),
            'image_path' => $request->input('image_path'),
            // Add other fields as needed
        ]);

        // Step 3: Return a JSON response.
        return response()->json([
            'message' => 'Case created successfully',
            'case' => $case,
        ]);
    }
}
