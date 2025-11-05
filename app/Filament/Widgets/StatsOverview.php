<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use App\Models\Message;
use App\Models\Product;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', Product::count())
                ->description('Total produk yang tersedia')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),
            Stat::make('Total Categories', Category::count())
                ->description('Total kategori produk')
                ->descriptionIcon('heroicon-m-tag')
                ->color('info'),
            Stat::make('Total Testimonials', Testimonial::count())
                ->description('Total testimoni pelanggan')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),
            Stat::make('Total Messages', Message::count())
                ->description('Total pesan dari kontak')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('danger'),
        ];
    }
}
