<?php

namespace App\Filament\Widgets;

use App\Models\Reservation;
use Filament\Widgets\ChartWidget;

class ReservationsChart extends ChartWidget
{
    protected ?string $heading = 'Reservations par statut';

    protected function getData(): array
    {
        return 
        
            $data = Reservation::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'datasets' => [
                [
                    'label' => 'Réservations',
                    'data' => $data->values(),
                    'backgroundColor' => ['#fbbf24', '#22c55e', '#ef4444', '#94a3b8', '#64748b'],
                ],
            ],
            'labels' => $data->keys(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
