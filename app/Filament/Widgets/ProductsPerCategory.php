<?php

namespace App\Filament\Widgets;

use App\Models\Admin\Category;
use Filament\Widgets\ChartWidget;

class ProductsPerCategory extends ChartWidget
{
protected static ?int $sort = 2;
    protected ?string $heading = 'Products per Category';

    protected function getData(): array
    {
        $categories = Category::withCount('products')->get();

        return [
            'datasets' => [
                [
                    'label' => 'Number of Products',
                    'data' => $categories->pluck('products_count')->toArray(),
                ],
            ],
            'labels' => $categories->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
