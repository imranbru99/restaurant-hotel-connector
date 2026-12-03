<?php

namespace App\Filament\DeskWidgets;

use App\Models\RestaurantHotelConnectorRecord;
use App\Models\RestaurantHotelConnectorParty;
use App\Models\RestaurantHotelConnectorCash;
use App\Models\RestaurantHotelConnectorCrew;
use App\Models\RestaurantHotelConnectorSupply;
use App\Models\RestaurantHotelConnectorDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Restaurant Hotel Connector', (string) RestaurantHotelConnectorRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Restaurant Hotel Connector', (string) RestaurantHotelConnectorParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowmill', (string) RestaurantHotelConnectorCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) RestaurantHotelConnectorCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Restaurant Hotel Connector', (string) RestaurantHotelConnectorSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowmill', (string) RestaurantHotelConnectorDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}
