<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManufacturingGrowthRecord;
use App\Models\ManufacturingGrowthParty;
use App\Models\ManufacturingGrowthCash;
use App\Models\ManufacturingGrowthCrew;
use App\Models\ManufacturingGrowthSupply;
use App\Models\ManufacturingGrowthDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manufacturing Growth', (string) ManufacturingGrowthRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manufacturing Growth', (string) ManufacturingGrowthParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live party rows')->color('primary'),            Stat::make('Money · Sablehouse', (string) ManufacturingGrowthCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Buenos Aires', (string) ManufacturingGrowthCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manufacturing Growth', (string) ManufacturingGrowthSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Sablehouse', (string) ManufacturingGrowthDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ARS') . ' · live diary rows')->color('primary'),
        ];
    }
}
