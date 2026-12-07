<?php

namespace App\Filament\Widgets;

use App\Models\Application;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CmsStatsOverview extends BaseWidget
{
    protected static ?int $sort = -1;

    protected function getStats(): array
    {
        return [
            Stat::make('Produk', Product::count())->description('Total produk di katalog')->icon('heroicon-o-cube'),
            Stat::make('Kategori', ProductCategory::count())->description('Kategori produk')->icon('heroicon-o-rectangle-stack'),
            Stat::make('Aplikasi', Application::count())->description('Konten aplikasi')->icon('heroicon-o-building-office'),
            Stat::make('Varian', ProductVariant::count())->description('Varian produk')->icon('heroicon-o-cube-transparent'),
        ];
    }
}
