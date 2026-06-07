<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Widgets\AccountWidget;

class Dashboard extends BaseDashboard
{
    public function getHeaderWidgets(): array
    {
        if (auth()->user()?->hasRole('student')) {
            return [
                \App\Filament\Widgets\StudentDashboardHeroWidget::class,
            ];
        }

        return [
            \App\Filament\Widgets\HeaderMiniCalendarWidget::class,
            AccountWidget::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        if (auth()->user()?->hasRole('student')) {
            return 1;
        }

        return ['sm' => 1, 'lg' => 2, 'xl' => 2];
    }

    public function getWidgets(): array
    {
        if (auth()->user()?->hasRole('student')) {
            return [
                \App\Filament\Widgets\StudentStudyProgressWidget::class,
            ];
        }

        return [
            \App\Filament\Widgets\AdminKpiStats::class,
            \App\Filament\Widgets\TasksCreatedCompletedChart::class,
            \App\Filament\Widgets\TasksByStatusChart::class,
            \App\Filament\Widgets\NewsPerDepartmentPie::class,
            \App\Filament\Widgets\OverdueTasksTable::class,
            \App\Filament\Widgets\UpcomingDeadlinesTable::class,
            \App\Filament\Widgets\ActivityTimelineWidget::class,
            \App\Filament\Widgets\WeeklyCalendarWidget::class,
        ];
    }

    public function getColumns(): int|array
    {
        return 1;
    }
}