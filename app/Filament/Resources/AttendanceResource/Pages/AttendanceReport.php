<?php

namespace App\Filament\Resources\AttendanceResource\Pages;

use App\Filament\Resources\AttendanceResource;
use App\Models\Student;
use Filament\Resources\Pages\Page;

class AttendanceReport extends Page
{
    protected static string $resource = AttendanceResource::class;

    protected static string $view = 'filament.resources.attendance-resource.pages.attendance-report';

    public $reportData;

    public function mount()
    {
        $this->reportData = Student::with(['attendances' => function($query) {
            $query->whereMonth('attendance_date', now()->month);
        }])->get()->map(function ($student) {
            $totalDays = \App\Models\Attendance::whereMonth('attendance_date', now()->month)
                ->distinct('attendance_date')
                ->count();
            $present = $student->attendances->where('status', 'Present')->count();
            $late = $student->attendances->where('status', 'Late')->count();

            return [
                'name' => $student->name,
                'roll' => $student->roll,
                'present' => $present,
                'late' => $late,
                'absent' => max(0, $totalDays - ($present + $late)),
                'percentage' => $totalDays > 0 ? round((($present + $late) / $totalDays) * 100) : 0,
            ];
        });
    }
}
