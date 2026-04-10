<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Curriculam extends Model
{
    /**
     * Get the course that owns the Curriculam
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
