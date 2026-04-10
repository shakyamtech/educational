<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    public function course() {
    return $this->belongsTo(Course::class);
}
    // app/Models/Review.php
protected $fillable = ['course_id', 'user_id', 'rating', 'comment', 'first_name', 'last_name'];

}
