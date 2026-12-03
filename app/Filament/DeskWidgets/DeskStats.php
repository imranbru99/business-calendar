<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessCalendarRecord;
use App\Models\BusinessCalendarParty;
use App\Models\BusinessCalendarCash;
use App\Models\BusinessCalendarCrew;
use App\Models\BusinessCalendarSupply;
use App\Models\BusinessCalendarDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Calendar', (string) BusinessCalendarRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Calendar', (string) BusinessCalendarParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanternpoint', (string) BusinessCalendarCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lisbon', (string) BusinessCalendarCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Calendar', (string) BusinessCalendarSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanternpoint', (string) BusinessCalendarDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
