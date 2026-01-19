<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $totalCategories = Category::count();
        $activeCategories = Category::where('is_active', true)->count();
        $totalValue = Product::where('is_active', true)->sum('price');
        $avgPrice = Product::where('is_active', true)->avg('price');

        return [
            Stat::make('Total Products', $totalProducts)
                ->description($activeProducts . ' active')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5]),

            Stat::make('Total Categories', $totalCategories)
                ->description($activeCategories . ' active')
                ->descriptionIcon('heroicon-m-folder')
                ->color('info'),

            Stat::make('Average Product Price', '₹' . number_format($avgPrice ?? 0, 2))
                ->description('Total inventory value: ₹' . number_format($totalValue, 2))
                ->descriptionIcon('heroicon-m-currency-rupee')
                ->color('warning'),

            Stat::make('Active Products', $activeProducts)
                ->description(round(($activeProducts / max($totalProducts, 1)) * 100, 1) . '% of total')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}
