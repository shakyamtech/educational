<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; // Add this line to fix the red error on Student
use App\Http\Controllers\Controller; // Standard base controller import

class StudentVerificationController extends Controller
{
    public function verify($id)
    {
        // Find the student by their unique ID
        $student = Student::where('id', $id)->firstOrFail();

        return view('verification.show', compact('student'));
    }
}
