<?php

namespace App\Filament\DeskWidgets;

use App\Models\Conversion;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Convert', (string) Conversion::query()->count())
                ->description('Unitdesk records')
                ->color('primary'),
        ];
    }
}
