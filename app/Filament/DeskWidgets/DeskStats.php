<?php

namespace App\Filament\DeskWidgets;

use App\Models\UserRolesAutoRecord;
use App\Models\UserRolesAutoParty;
use App\Models\UserRolesAutoCash;
use App\Models\UserRolesAutoCrew;
use App\Models\UserRolesAutoSupply;
use App\Models\UserRolesAutoDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('User Roles Auto', (string) UserRolesAutoRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · User Roles Auto', (string) UserRolesAutoParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live party rows')->color('primary'),            Stat::make('Money · Stonebarn', (string) UserRolesAutoCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Riyadh', (string) UserRolesAutoCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · User Roles Auto', (string) UserRolesAutoSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Stonebarn', (string) UserRolesAutoDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'SAR') . ' · live diary rows')->color('primary'),
        ];
    }
}
