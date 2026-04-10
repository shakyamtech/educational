<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\Carousel;
use App\Models\Video;
use App\Models\ContactUs;
use App\Models\Course;
use App\Models\MainCourse;
use App\Models\Teacher;
use Illuminate\Http\Request;

class PageController extends Controller
{
   public function home()
{

    $teachers = \App\Models\Teacher::limit(4)->get();
    $carousels = \App\Models\Carousel::all();
    $courses = \App\Models\Course::all();

    return view('frontend.home', compact('carousels', 'courses', 'teachers'));
}

public function courseDetails($identifier)
{
    // This looks for a match in ID OR Slug. If both fail, it gives a 404.
    $course = \App\Models\Course::where('id', $identifier)
                ->orWhere('slug', $identifier)
                ->firstOrFail();

    // Corrected spelling of curriculums
    $curriculums = \App\Models\Curriculam::where('course_id', $course->id)
                    ->orderBy('id', 'asc')
                    ->get();

    $relatedCourses = \App\Models\Course::where('id', '!=', $course->id)->limit(3)->get();

    return view('frontend.course', compact('course', 'curriculums', 'relatedCourses'));
}

    public function course($id)
{
    // Fetch the course and its related teacher
    $course = Course::with('teacher','curriculams')->findOrFail($id);

    // Fetch curriculum items belonging to this specific course
    $curriculums = \App\Models\Curriculam::where('course_id', $id)
        ->orderBy('id', 'asc')
        ->get();

    // Fetch a few other courses for the "You make like" sidebar
    $relatedCourses = Course::where('id', '!=', $id)->limit(3)->get();

    return view('frontend.course', compact('course', 'curriculums', 'relatedCourses'));
}

     public function aboutus()
    {
        $teachers = Teacher::all();
        $aboutus = AboutUs::all();
        return view('frontend.aboutus',compact('aboutus','teachers'));
    }
 public function maincourse(Request $request)
{
    $query = Course::query();

    // 1. Keep your existing search logic
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // 2. Add Sort Logic while keeping 'id' asc as default
    $sort = $request->get('sort');

    if ($sort === 'name_asc') {
        $query->orderBy('title', 'asc');
    } else {
        // This ensures they stay in the order you created them (Basic first)
        $query->orderBy('id', 'asc');
    }

    $courses = $query->paginate(15)->withQueryString();

    return view('frontend.maincourse', compact('courses'));
}


    public function storeContact(Request $request)
    {
    // 1. Validation
        $request->validate([
        'name'    => 'required|string|max:255',
        'address'  => 'required|string|max:500',
        'subject' => 'nullable|string|max:255',
        'phone'   => 'nullable|string|max:20',
        'message' => 'required',
    ]);

    // 2. Save to Database
    ContactUs::create([
        'name'    => $request->name,
        'address'   => $request->address,
        'subject' => $request->subject,
        'phone'   => $request->phone,
        'message' => $request->message,
    ]);

    // 3. Success Redirect
    return redirect()->back()->with('success', 'Your message has been sent successfully!');
}
}
