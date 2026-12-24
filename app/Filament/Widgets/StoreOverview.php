<?php

namespace App\Filament\Widgets;

use App\Models\Admin\Category;
use App\Models\Admin\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', Product::count())
                ->description('Total number of products')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),

            Stat::make('Total Categories', Category::count())
                ->description('Total number of categories')
                ->descriptionIcon('heroicon-m-tag')
                ->color('success'),

            Stat::make('Total Quantity', Product::sum('quantity'))
                ->description('Total available product quantity')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),

            Stat::make(
                'Low Stock Products',
                Product::where('quantity', '<=', 5)->count()
            )
                ->description('Products with quantity of 5 or less')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),

            Stat::make(
                'Average Price',
                number_format((float) Product::avg('price'), 2) . ' USD'
            )
                ->description('Average price of all products')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('warning'),
        ];
    }

}
