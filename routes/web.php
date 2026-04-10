<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StudentVerificationController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;


// Ensure this uses {slug} to match your link
// Change {slug} or {id} to {identifier}
Route::get('/courses/{identifier}', [PageController::class, 'courseDetails'])->name('course.details');

Route::get('/search', [SearchController::class, 'index'])->name('search');

// The Master List for you
Route::get('/admin/attendance', [AttendanceController::class, 'index'])->name('attendance.index')->middleware('auth');

// The Action (Manual or QR)
Route::post('/attendance/mark/{id}', [AttendanceController::class, 'mark'])->name('attendance.mark');


// If using ID (number)
Route::get('/verify/student/{id}', [StudentVerificationController::class, 'verify'])->name('student.verify');




Route::get('/preview-id/{id}', function ($id) {
    $student = \App\Models\Student::findOrFail($id);
    // Change 'students.id-card' to 'frontend.id_card'
    return view('frontend.id_card', compact('student'));
});

Route::post('/course/{id}/like', function ($id) {
    $course = App\Models\Course::findOrFail($id);
    $course->increment('likes');
    return back();
})->name('course.like');

Route::post('/course/{course}/review', [ReviewController::class, 'store'])->name('reviews.store');

Route::get('/dashboard', [App\Http\Controllers\Frontend\PageController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/',[PageController::class,'home'])->name('home');
Route::get('/course/{id}',[PageController::class,'course'])->name('course');
Route::get('/aboutus',[PageController::class,'aboutus'])->name('aboutus');

Route::get('/maincourse',[PageController::class,'maincourse'])->name('maincourse');

// ifincase
Route::get('/courses-list', [PageController::class, 'maincourse'])->name('courses.index');
Route::get('/contactus',[PageController::class,'contactus'])->name('contactus');
Route::post('/contact-us', [PageController::class, 'storeContact'])->name('contact.store');
Route::get('/admission/registration', [StudentController::class, 'create'])->name('students.registration');
Route::resource('students', StudentController::class);




use App\Http\Controllers\EnquiryController;

// The page where the user sees the form
Route::get('/enquiry', [EnquiryController::class, 'index'])->name('enquiry');

// The action that happens when they click 'Submit'
Route::post('/enquiry', [EnquiryController::class, 'store'])->name('enquiry.store');


Route::resource('/shop',ShopController::class)->names('shop');

// Replace line 23 with this if you only want to display teachers:
Route::get('/our-teachers', [TeacherController::class, 'index'])->name('teachers.index');

Route::post('/logout', function () {
    Auth::logout();

    return redirect('/');
})->name('logout');




