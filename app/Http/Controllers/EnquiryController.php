<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course; // Make sure to import your Course model
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        // 1. Get the ID from the URL (?course_id=...)
        $selectedCourseId = $request->query('course_id');

        // 2. Fetch all courses for the dropdown
        $courses = Course::all();

        return view('frontend.enquiry', compact('courses', 'selectedCourseId'));
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'full_name' => 'required|string|max:255',
        'email'     => 'required|email',
        'phone'     => 'nullable|string',
        'course_id' => 'required|exists:courses,id',
        'message'   => 'nullable|string',
    ]);

    Enquiry::create([
        'full_name'    => $data['full_name'],
        'email'         => $data['email'],
        'phone_number'  => $data['phone'],
        'course_id'    => $data['course_id'],
        'message'       => $data['message'],
    ]);

    return redirect('/')->with('success', 'Thank you! We will contact you soon about the course and Timings.');
}
}
