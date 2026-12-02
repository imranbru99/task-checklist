<?php

namespace App\Filament\DeskWidgets;

use App\Models\CheckStep;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Checks', (string) CheckStep::query()->count())
                ->description('Checkpad records')
                ->color('primary'),
        ];
    }
}
