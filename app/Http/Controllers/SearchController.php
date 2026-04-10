<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course; // Make sure your Course model exists

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');

        // This searches for the text in the title or description of your courses
        $results = Course::where('title', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->latest() // This puts the most recent courses at the top
            ->get();

        return view('search-results', [
            'courses' => $results,
            'query' => $query
        ]);
    }
}
