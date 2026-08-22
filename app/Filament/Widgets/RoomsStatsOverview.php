<?php

namespace App\Filament\Widgets;
use App\Models\Room;
use App\Models\Reservation;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RoomsStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Chambres', Room::count())
                ->description('Total des chambres')
                ->color('primary'),

            Stat::make('Disponibles', Room::where('status', 'disponible')->count())
                ->description('Chambres libres')
                ->color('success'),

            Stat::make('Occupées', Room::where('status', 'occupee')->count())
                ->description('Chambres occupées')
                ->color('danger'),

            Stat::make('Réservations du jour', Reservation::whereDate('check_in', today())->count())
                ->description('Arrivées aujourd\'hui')
                ->color('warning'),
              
            
            Stat::make('Chiffre d\'affaires', number_format(
                Reservation::whereIn('status', ['confirmee', 'terminee'])->sum('total_price')
            ) . ' FCFA')
                ->description('Total confirmé + terminé')
                ->color('success'),

            Stat::make('Nouveaux clients', User::whereMonth('created_at', now()->month)->count())
                ->description('Ce mois-ci')
                ->color('primary'),
        ];
    }
}
