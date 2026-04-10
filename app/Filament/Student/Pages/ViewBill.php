<?php

namespace App\Filament\Student\Pages;

use App\Models\Course;
use App\Models\Student;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class ViewBill extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Bill / Payment';
    protected static ?string $title = 'My Course Bill';
    protected static string $view = 'filament.student.pages.view-bill';

    /**
     * This is the method the Blade file is looking for!
     */
    public function getBills(): Collection
    {
        return Student::with('course')->where('phone', Auth::user()->phone)->get();
    }

    public function downloadReceipt($billId)
    {
        $bill = Student::findOrFail($billId);
        $courseData = Course::where('title', $bill->course)->first();

        $total = $bill->total_amount ?? ($courseData->price ?? 0);
        $paid = $bill->paid_amount ?? 0;
        $due = $total - $paid;

        $pdf = Pdf::loadView('pdf.receipt', [
            'student' => $bill,
            'total' => $total,
            'paid' => $paid,
            'due' => $due,
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            "receipt-{$bill->reg_no}.pdf"
        );
    }
}
