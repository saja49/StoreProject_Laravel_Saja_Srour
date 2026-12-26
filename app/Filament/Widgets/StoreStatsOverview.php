<?php

namespace App\Filament\Widgets;

use App\Models\Admin\Category;
use App\Models\Admin\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', Product::count())
                ->description('All products in store'),

            Stat::make('Total Categories', Category::count())
                ->description('All product categories'),

            Stat::make('Total Stock Quantity', (int) Product::sum('quantity'))
                ->description('Total items available'),

            Stat::make('Total Users', \App\Models\User::count()),
        ];
    }
}
