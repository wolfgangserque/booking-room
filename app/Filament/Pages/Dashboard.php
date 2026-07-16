<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Meeting Room Dashboard';
    
    protected string $view = 'filament.pages.dashboard';
}
