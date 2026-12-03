<?php

namespace App\Filament\DeskWidgets;

use App\Models\TaxTrackerConstructionRecord;
use App\Models\TaxTrackerConstructionParty;
use App\Models\TaxTrackerConstructionCash;
use App\Models\TaxTrackerConstructionCrew;
use App\Models\TaxTrackerConstructionSupply;
use App\Models\TaxTrackerConstructionDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Tax Tracker Construction', (string) TaxTrackerConstructionRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Tax Tracker Construction', (string) TaxTrackerConstructionParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowforge', (string) TaxTrackerConstructionCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Amsterdam', (string) TaxTrackerConstructionCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Tax Tracker Construction', (string) TaxTrackerConstructionSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowforge', (string) TaxTrackerConstructionDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
