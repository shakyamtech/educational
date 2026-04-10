<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Add this import
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;


class Student extends Model
{
protected $fillable = [
    'name', 'address', 'dateofbirth', 'phone', 'qualification',
    'course', 'admissiondate', 'roll', 'guardian', 'guardiancontact',
     'photo','uuid', 'reg_no', 'expiry_date', 'is_read','batch','paid_amount','total_amount',
];

public function user()
    {
        // Links the student to their login account via name or phone
        return $this->belongsTo(User::class, 'name', 'name');
    }

    public function videos()
    {
        // Links videos to students based on the course title
        return $this->hasMany(Video::class, 'course', 'course');
    }

    public function course()
    {
        // Assuming your Course model represents the 'main_courses' table
        // and 'title' matches the course name in your student record.
        return $this->belongsTo(Course::class, 'course', 'title');
    }

    public function course_rel(): BelongsTo
    {
        // Linking the 'course' column in students to 'title' in main_courses
        return $this->belongsTo(Course::class, 'course', 'title');
    }
public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
protected static function booted()
{
    static::creating(function ($student) {
        // 1. Generate unique UUID for QR Code
        if (empty($student->uuid)) {
            $student->uuid = (string) Str::uuid();
        }

        // 2. Generate Reg No (using your 'roll' or a custom format)
        // If you want it to look like MS-2026-001:
        if (empty($student->reg_no)) {
            $year = date('Y');
            $nextId = static::max('id') + 1;
            $student->reg_no = "MS-{$year}-" . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        }

        // 3. Auto-fill admissiondate if empty
        if (empty($student->admissiondate)) {
            $student->admissiondate = now();
        }


    });
}
    // app/Models/Student.php

        // public function getTotalAmount()
        // {
        //     // If you store courses as "Course1, Course2"
        //     $selectedCourses = explode(',', $this->course);

        //     // Map your prices here (Example prices in NPR)
        //     $prices = [
        //         'Accounting Tally Prime' => 5000,
        //         'Basic Computer Course' => 3000,
        //         'Diploma In Computer Application' => 12000,
        //         'Graphic Design' => 8000,
        //         // Add all your courses here...
        //     ];

        //     $total = 0;
        //     foreach ($selectedCourses as $name) {
        //         $total += $prices[trim($name)] ?? 0;
        //     }

        //     return $total;
        // }

}

