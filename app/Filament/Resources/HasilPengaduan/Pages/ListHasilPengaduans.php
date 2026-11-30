<?php

namespace App\Filament\Resources\HasilPengaduan\Pages;

use App\Filament\Pages\AnalisisCFA;
use App\Filament\Resources\HasilPengaduan\HasilPengaduanResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListHasilPengaduans extends ListRecords
{
    protected static string $resource = HasilPengaduanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('buka_cfa')
                ->label('Buka Analisis CFA (Funnel)')
                ->icon('heroicon-o-funnel')
                ->color('primary')
                ->url(fn (): string => AnalisisCFA::getUrl()),
        ];
    }
}
