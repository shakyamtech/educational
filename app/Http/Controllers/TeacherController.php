<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
// Example Controller Logic
public function index(Request $request)
{
    $query = Teacher::query();

    // Search logic
    if ($request->has('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // Default Sorting to keep MD at the top (Change 'id' to your preferred column)
    if ($request->sort == 'name_asc') {
        $query->orderBy('name', 'asc');
    } else {
        // This ensures the order matches your original database entry (MD first)
        $query->orderBy('id', 'asc');
    }

    $teachers = $query->paginate(8);
    return view('frontend.teachers', compact('teachers'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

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
}
