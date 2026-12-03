<?php

namespace App\Filament\DeskWidgets;

use App\Models\FileSharingSalonRecord;
use App\Models\FileSharingSalonParty;
use App\Models\FileSharingSalonCash;
use App\Models\FileSharingSalonCrew;
use App\Models\FileSharingSalonSupply;
use App\Models\FileSharingSalonDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('File Sharing Salon', (string) FileSharingSalonRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · File Sharing Salon', (string) FileSharingSalonParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumenloft', (string) FileSharingSalonCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) FileSharingSalonCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · File Sharing Salon', (string) FileSharingSalonSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumenloft', (string) FileSharingSalonDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
