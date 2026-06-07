<?php

namespace App\Filament\Widgets;

use App\Models\Application;
use App\Models\Program;
use App\Models\Instructor;
use App\Models\ExamSchedule;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Yeni Başvurular', Application::where('status', 'new')->count())
                ->description('İşlem bekleyen ön kayıtlar')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color('warning'),
            Stat::make('Toplam Başvuru', Application::count())
                ->description('Tüm zamanlar')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
            Stat::make('Aktif Program', Program::where('is_active', true)->count())
                ->description('Yayında olan programlar')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('success'),
            Stat::make('Yaklaşan Deneme', ExamSchedule::upcoming()->count())
                ->description('Planlanan deneme sınavları')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('primary'),
        ];
    }
}
