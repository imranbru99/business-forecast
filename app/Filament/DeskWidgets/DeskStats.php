<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessForecastRecord;
use App\Models\BusinessForecastParty;
use App\Models\BusinessForecastCash;
use App\Models\BusinessForecastCrew;
use App\Models\BusinessForecastSupply;
use App\Models\BusinessForecastDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Forecast', (string) BusinessForecastRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Forecast', (string) BusinessForecastParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Willowpoint', (string) BusinessForecastCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) BusinessForecastCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Forecast', (string) BusinessForecastSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Willowpoint', (string) BusinessForecastDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
