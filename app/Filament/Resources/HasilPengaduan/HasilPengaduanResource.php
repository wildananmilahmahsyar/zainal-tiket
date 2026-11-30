<?php

namespace App\Filament\Resources\HasilPengaduan;

use App\Filament\Resources\HasilPengaduan\Pages\ListHasilPengaduans;
use App\Filament\Resources\HasilPengaduan\Pages\ViewHasilPengaduan;
use App\Filament\Resources\HasilPengaduan\Schemas\HasilPengaduanInfolist;
use App\Filament\Resources\HasilPengaduan\Tables\HasilPengaduanTable;
use App\Models\SurveiPengaduan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class HasilPengaduanResource extends Resource
{
    protected static ?string $model = SurveiPengaduan::class;

    protected static ?string $slug = 'hasil-pengaduan';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Kuesioner';

    protected static string|\UnitEnum|null $navigationGroup = 'Kuesioner & Evaluasi';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Respons Kuesioner';

    protected static ?string $pluralModelLabel = 'Hasil Kuesioner';

    protected static ?string $recordTitleAttribute = 'nama';

    public static function infolist(Schema $schema): Schema
    {
        return HasilPengaduanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HasilPengaduanTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHasilPengaduans::route('/'),
            'view' => ViewHasilPengaduan::route('/{record}'),
        ];
    }
}
