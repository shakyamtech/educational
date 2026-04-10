<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
 protected $fillable = [
    'course_id', // This links to the ID in your courses table
    'title',
    'video_url',
];

// Add this relationship function
public function course()
{
    return $this->belongsTo(Course::class);
}
}
