<?php

namespace App\Filament\DeskWidgets;

use App\Models\StaffPerformancePropertyRecord;
use App\Models\StaffPerformancePropertyParty;
use App\Models\StaffPerformancePropertyCash;
use App\Models\StaffPerformancePropertyCrew;
use App\Models\StaffPerformancePropertySupply;
use App\Models\StaffPerformancePropertyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Staff Performance Property', (string) StaffPerformancePropertyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Staff Performance Property', (string) StaffPerformancePropertyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Beacontable', (string) StaffPerformancePropertyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) StaffPerformancePropertyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Staff Performance Property', (string) StaffPerformancePropertySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beacontable', (string) StaffPerformancePropertyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
