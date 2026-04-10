<?php

namespace App\Filament\Student\Resources\StudentVideoResource\Pages;

use App\Filament\Student\Resources\StudentVideoResource; // Check this line!
use Filament\Resources\Pages\ListRecords;

class ListStudentVideos extends ListRecords
{
    protected static string $resource = StudentVideoResource::class;
}
