<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
{

    // This is what makes the "1" turn into "0" and disappear
    // \App\Models\Student::where('is_read', 0)->update(['is_read' => 1]);

    // $students = \App\Models\Student::latest()->paginate(10);
    // return view('frontend.students', compact('students'));

// Fetch all students from the database
    // $students = \App\Models\Student::all();
     $query = Student::query();

    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $sort = $request->get('sort', 'latest');

    if ($sort === 'name_asc') {
        $query->orderBy('name', 'asc');
    } elseif ($sort === 'name_desc') {
        $query->orderBy('name', 'desc');
    } else {
        $query->latest();
    }

    $students = $query->paginate(12)->withQueryString();

    return view('frontend.students', compact('students', 'sort'));
}

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    return view('frontend.registration');
}

    /**
     * Store a newly created resource in storage.
     */
 public function store(Request $request)
{
    $validatedData = $request->validate([
        'name'            => 'required|string|max:255',
        'address'         => 'required|string|max:255',
        'dateofbirth'     => 'required|date|before:today',
        'phone'           => 'required|numeric|digits:10', // Standard Nepal Mobile length
        'qualification'   => 'required',
        'course'          => 'required',
        'class_time'      => 'required',
        'admissiondate'   => 'required|date',
        'roll'            => 'required',
        'guardian'        => 'required|string|max:255',
        'guardiancontact' => 'required|numeric',
        'photo'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // 2MB Max
    ], [
        // Custom Error Messages (Optional)
        'phone.digits' => 'The mobile number must be exactly 10 digits.',
        'photo.max'    => 'Student photo must be less than 200kb.',
    ]);

    // Handle File Upload
    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('students', 'public');
        $validatedData['photo'] = $path;
    }

    // Save to Database
    \App\Models\Student::create($validatedData);

    return redirect()->back()->with('success', 'Student registered successfully! Welcome to the institute.');
}
 // This brace must be the VERY LAST thing in the function
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function viewBill()
{
    // 1. Get the phone number from the logged-in User's profile
    $userPhone = auth()->user()->phone;

    // 2. Safety check: If the user hasn't set a phone number in their profile
    if (!$userPhone) {
        return view('student.view-bill', [
            'bills' => collect(),
            'error' => 'Please update your profile with your phone number to see your bills.'
        ]);
    }

    // 3. Find all registrations in the students table matching that phone
    $bills = \App\Models\Student::with('course')
                ->where('phone', $userPhone)
                ->get();

    return view('student.view-bill', compact('bills'));
}
}

