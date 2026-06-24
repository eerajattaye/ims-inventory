<?php

namespace App\Filament\Widgets;

use App\Models\V1\WorkOrder;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SlaPerformanceWidget extends ChartWidget
{
    protected ?string $heading = 'SLA Performance (Last 30 Days)';
    protected static ?int $sort  = 5;
    protected int | string | array $columnSpan = 'full';
    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $data = WorkOrder::where('completed_at', '>=', now()->subDays(30))
            ->whereNotNull('completed_at')
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN completed_at <= sla_resolve_by THEN 1 ELSE 0 END) as met')
            )
            ->first();

        $met = $data->met ?? 0;
        $breached = $data->total - $met;

        return [
            'datasets' => [
                [
                    'label' => 'Work Orders',
                    'data' => [$met, $breached],
                    'backgroundColor' => ['#10b981', '#ef4444'],
                    'borderColor' => ['#059669', '#dc2626'],
                ],
            ],
            'labels' => ['Met SLA', 'Breached SLA'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
