<?php

namespace App\Filament\Resources\Ships\Tables;

use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ShipsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->circular(), // Membuat thumbnail berbentuk bulat

                TextColumn::make('name')
                    ->label('Nama Kapal')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('capacity')
                    ->label('Kapasitas')
                    ->sortable()
                    ->suffix(' Orang'),

                TextColumn::make('created_at')
                    ->label('Daftar Sejak')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ]);
    }
}