<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone_number',
        'course_id',
        'message'
    ];

    // Optional: Relationship to see which course they asked about
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
