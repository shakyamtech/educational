<?php

namespace App\Filament\Student\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Student\Resources\VideoResource\Widgets\StudentVideos;

class Dashboard extends BaseDashboard
{
    public function getHeaderWidgets(): array
    {
        return [
            StudentVideos::class,
        ];
    }
}
