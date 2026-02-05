<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('News', \App\Models\News::count())
                ->description('Total news articles')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('primary'),
            Stat::make('Vacancies', \App\Models\Vacancy::count())
                ->description('Active vacancies')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('success'),
            Stat::make('Projects', \App\Models\Project::count())
                ->description('Total projects')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('warning'),
            Stat::make('Team Members', \App\Models\TeamMember::count())
                ->description('Total team members')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
            Stat::make('Applications', \App\Models\Application::count())
                ->description('Total applications')
                ->descriptionIcon('heroicon-m-inbox')
                ->color('danger'),
        ];
    }
}
