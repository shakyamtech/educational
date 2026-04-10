<?php

namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller {
    // 1. Show the daily list for the Teacher/Admin
    public function index() {
        $students = Student::all(); // You can filter by class_time here later
        $today = now()->toDateString();
        return view('admin.attendance.index', compact('students', 'today'));
    }

    // 2. The logic to mark attendance (used by both QR and Manual button)
       public function mark(Request $request, $id)
{
    // 1. GPS Check (Geofencing)
    // 📍 Microsoft Silverlight Institute (Lagankhel, Patan)
    $officeLat = 27.6670;
    $officeLng = 85.3210;


    $studentLat = $request->lat;
    $studentLng = $request->lng;

    // If the student's phone doesn't send GPS, block the request
    if (!$studentLat || !$studentLng) {
        return back()->with('error', 'GPS location is required. Please enable location services on your phone.');
    }

    // Calculate distance in Kilometers using Haversine formula
    $theta = $officeLng - $studentLng;
    $dist = sin(deg2rad($officeLat)) * sin(deg2rad($studentLat)) +  cos(deg2rad($officeLat)) * cos(deg2rad($studentLat)) * cos(deg2rad($theta));
    $dist = acos(max(-1, min(1, $dist)));
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $distanceInKm = $miles * 1.609344;

    // ⛔ Block if further than 100 meters (0.1 KM)
    if ($distanceInKm > 0.9) {
    return back()->with('error', "Too far! You are at: $studentLat, $studentLng. Distance: " . round($distanceInKm * 1000) . " meters.");
}

    // 2. Attendance & Late Logic
    $student = \App\Models\Student::findOrFail($id);
    $currentTime = now();
    $status = 'Present';

    if ($student->class_time) {
        $startTime = \Carbon\Carbon::parse($student->class_time);
        // Mark as Late if more than 15 minutes past class start time
        if ($currentTime->greaterThan($startTime->addMinutes(15))) {
            $status = 'Late';
        }
    }

    \App\Models\Attendance::updateOrCreate(
        ['student_id' => $student->id, 'attendance_date' => now()->toDateString()],
        ['check_in_time' => $currentTime->toTimeString(), 'status' => $status]
    );

    return back()->with('success', "Success! You are marked as {$status}.");
}
}
