<?php

namespace App\Filament\Resources\HasilPengaduan\Pages;

use App\Filament\Resources\HasilPengaduan\HasilPengaduanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ViewRecord;

class ViewHasilPengaduan extends ViewRecord
{
    protected static string $resource = HasilPengaduanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
