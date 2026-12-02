<?php

namespace App\Filament\Desk\TodayItemResource\Pages;

use App\Filament\Desk\TodayItemResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = TodayItemResource::class;
}
