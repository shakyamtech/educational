<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    App\Providers\Filament\StudentPanelProvider::class, // Ensure 'App' is capitalized and it ends with ::class
];
