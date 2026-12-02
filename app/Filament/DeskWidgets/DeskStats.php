<?php

namespace App\Filament\DeskWidgets;

use App\Models\TodayItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Today', (string) TodayItem::query()->count())
                ->description('Todayonly records')
                ->color('primary'),
        ];
    }
}
