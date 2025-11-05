<?php

namespace App\Filament\Widgets;

use App\Models\Testimonial;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentTestimonials extends BaseWidget
{
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Testimonial::query()->latest('time')->limit(5)
            )
            ->columns([
                Tables\Columns\ImageColumn::make('profile_photo_url')
                    ->label('Foto')
                    ->circular()
                    ->defaultImageUrl(fn ($record) => 'https://ui-avatars.com/api/?name=' . urlencode($record->author_name) . '&color=7F9CF5&background=EBF4FF')
                    ->size(40),
                Tables\Columns\TextColumn::make('author_name')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn (int $state): string => str_repeat('⭐', $state))
                    ->sortable(),
                Tables\Columns\TextColumn::make('text')
                    ->label('Testimoni')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),
                Tables\Columns\TextColumn::make('time')
                    ->label('Tanggal')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('time', 'desc')
            ->heading('Testimoni Terbaru')
            ->description('5 testimoni pelanggan terbaru');
    }
}
