<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleComplianceRecord;
use App\Models\WholesaleComplianceParty;
use App\Models\WholesaleComplianceCash;
use App\Models\WholesaleComplianceCrew;
use App\Models\WholesaleComplianceSupply;
use App\Models\WholesaleComplianceDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Compliance', (string) WholesaleComplianceRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Compliance', (string) WholesaleComplianceParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live party rows')->color('primary'),            Stat::make('Money · Pebblebarn', (string) WholesaleComplianceCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Medellin', (string) WholesaleComplianceCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Compliance', (string) WholesaleComplianceSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pebblebarn', (string) WholesaleComplianceDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'COP') . ' · live diary rows')->color('primary'),
        ];
    }
}
