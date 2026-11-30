<?php

namespace App\Filament\Resources\Schedules\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('ship_id')
                ->label('Kapal')
                ->relationship('ship', 'name')
                ->searchable()
                ->preload()
                ->required(),

            Select::make('route_id')
                ->label('Rute')
                ->relationship('route', 'departure_port')
                ->searchable()
                ->preload()
                ->required(),

            DateTimePicker::make('departure_time')
                ->label('Keberangkatan')
                ->required(),

            ...self::fareSections(),
        ]);
    }

    /**
     * Dipakai juga dalam Relation Manager kapal agar kedua form selalu konsisten.
     * Harga lama tetap dipakai untuk REGULER. Dua kolom Eksekutif harus sama-sama
     * terisi atau sama-sama NULL (kelas tidak ditawarkan).
     */
    public static function fareSections(): array
    {
        return [
            Section::make('Tarif Kelas Reguler')
                ->description('Harga tiket lama tetap digunakan sebagai tarif Reguler.')
                ->schema([
                    TextInput::make('price_adult')
                        ->label('Dewasa (Rp)')
                        ->numeric()
                        ->minValue(0)
                        ->required(),
                    TextInput::make('price_baby')
                        ->label('Bayi (Rp)')
                        ->numeric()
                        ->minValue(0)
                        ->required(),
                ])->columns(2),

            Section::make('Tarif Kelas Eksekutif (Opsional)')
                ->description('Isi kedua tarif jika kelas Eksekutif tersedia. Kosongkan keduanya jika tidak tersedia.')
                ->schema([
                    TextInput::make('price_executive_adult')
                        ->label('Dewasa Eksekutif (Rp)')
                        ->numeric()
                        ->minValue(0)
                        ->required(fn (Get $get): bool => filled($get('price_executive_baby'))),
                    TextInput::make('price_executive_baby')
                        ->label('Bayi Eksekutif (Rp)')
                        ->numeric()
                        ->minValue(0)
                        ->required(fn (Get $get): bool => filled($get('price_executive_adult'))),
                ])->columns(2),
        ];
    }
}
