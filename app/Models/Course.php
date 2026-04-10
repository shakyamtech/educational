<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Review; // Add this too while you are at it


class Course extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'duration',         // Add this
        'lectures_count',   // Add this
        'quizzes_count',    // Add this
        'student_limit',    // Add this
        'price',            // Add this
        'teacher_id',        // Ensure this is here for the relationship
        'likes',
    ];



public function students()
{
    // We match the 'title' of the Course to the 'course' name written in the Student record
    return $this->hasMany(Student::class, 'course', 'title');
}


    public function curriculams(): HasMany
    {
        return $this->hasMany(Curriculam::class);
    }

    public function teacher() {
    return $this->belongsTo(Teacher::class);
    }

    public function reviews()
    {
        // This tells Laravel that a Course can have many Reviews
        return $this->hasMany(Review::class);
    }



protected static function boot()
{
    parent::boot();

    // This automatically creates a slug whenever a course is created
    static::creating(function ($course) {
        if (empty($course->slug)) {
            $course->slug = Str::slug($course->title);
        }
    });

    // Optional: This updates the slug if you change the course title later
    static::updating(function ($course) {
        if ($course->isDirty('title')) {
            $course->slug = Str::slug($course->title);
        }
    });
}

public function users()
{
    // This connects the course to the students via the pivot table
    return $this->belongsToMany(User::class);
}

public function videos()
{
    return $this->hasMany(Video::class);
}
}
