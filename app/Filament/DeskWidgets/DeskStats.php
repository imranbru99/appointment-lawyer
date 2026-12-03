<?php

namespace App\Filament\DeskWidgets;

use App\Models\AppointmentLawyerRecord;
use App\Models\AppointmentLawyerParty;
use App\Models\AppointmentLawyerCash;
use App\Models\AppointmentLawyerCrew;
use App\Models\AppointmentLawyerSupply;
use App\Models\AppointmentLawyerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Appointment Lawyer', (string) AppointmentLawyerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Appointment Lawyer', (string) AppointmentLawyerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumengate', (string) AppointmentLawyerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Austin', (string) AppointmentLawyerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Appointment Lawyer', (string) AppointmentLawyerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumengate', (string) AppointmentLawyerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live diary rows')->color('primary'),
        ];
    }
}
