<?php

namespace App\Filament\Resources\Ships\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ShipForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama Kapal')
                ->required()
                ->maxLength(255),

            TextInput::make('capacity')
                ->label('Kapasitas Penumpang')
                ->numeric()
                ->minValue(0)
                ->required()
                ->suffix('Orang'),

            TextInput::make('ship_type')
                ->label('Jenis Kapal (Opsional)')
                ->placeholder('Contoh: Kapal penumpang, Ro-Ro, feri')
                ->maxLength(100),

            Toggle::make('supports_vehicles')
                ->label('Dapat mengangkut kendaraan?')
                ->helperText('Aktifkan hanya setelah memastikan kapal tersebut menerima kendaraan. Tarifnya diatur per jadwal.')
                ->default(false),

            FileUpload::make('image')
                ->label('Foto Kapal')
                ->image()
                ->directory('ships-photos')
                ->imageEditor()
                ->columnSpanFull(),
        ]);
    }
}
