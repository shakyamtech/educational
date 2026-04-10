<?php

namespace App\Filament\Student\Resources\StudentVideoResource\Widgets;

use App\Models\Video;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class StudentVideos extends Widget
{
    protected static string $view = 'filament.student.resources.video-resource.widgets.student-videos';

  protected function getViewData(): array
{
    $user = Auth::user();

    // Get all the IDs of courses this specific student is enrolled in
    $enrolledCourseIds = $user->courses->pluck('id')->toArray();

    return [
        // Show videos if they belong to ANY of the student's courses
        'videos' => \App\Models\Video::whereIn('course_id', $enrolledCourseIds)
            ->latest()
            ->get(),
        'student' => $user,
    ];
}
}
