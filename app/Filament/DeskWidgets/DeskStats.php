<?php

namespace App\Filament\DeskWidgets;

use App\Models\ChatLog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Chats', (string) ChatLog::query()->count())
                ->description('Chatlog records')
                ->color('primary'),
        ];
    }
}
