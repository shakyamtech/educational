<?php

namespace App\Filament\Resources\StudentResource\Pages;

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudent extends CreateRecord
{
    protected static string $resource = StudentResource::class;

    protected function afterCreate(): void
    {
        $student = $this->record;

        // 1. Format the phone number (Ensuring it starts with 977 for Nepal)
        $phone = preg_replace('/^0/', '', $student->phone);
        if (!str_starts_with($phone, '977')) {
            $phone = '977' . $phone;
        }

        // 2. Create the Welcome Message
        $message = "नमस्ते {$student->name}! \n\n" .
                   "Welcome to Microsoft Silverlight Institute. We are glad to have you in our {$student->course} course. \n" .
                   "Your Registration No: {$student->reg_no}\n\n" .
                   "Your Username: {$student->name}@msilverlight.com\n" .
                   "Your Password: {12345678}\n" .
                   "You can login here: https://msilverlight.com/login\n\n" .
                   "Please let us know if you have any questions. Happy learning!";

        // 3. Generate the WhatsApp Link
        $url = "https://wa.me/{$phone}?text=" . urlencode($message);

        // 4. Redirect the Admin to the WhatsApp link in a new tab
        $this->js("window.open('{$url}', '_blank')");
    }
}
