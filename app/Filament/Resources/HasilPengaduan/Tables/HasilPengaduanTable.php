<?php

namespace App\Filament\Resources\HasilPengaduan\Tables;

use App\Models\SurveiPengaduan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HasilPengaduanTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Tanggal & Waktu')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('nama')
                    ->label('Nama Responden')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('usia')
                    ->label('Usia')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('jenis_kelamin')
                    ->label('Gender')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Laki-laki' => 'info',
                        'Perempuan' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('frekuensi_transportasi_laut')
                    ->label('Frekuensi Kapal')
                    ->toggleable(),

                TextColumn::make('pernah_menggunakan_web')
                    ->label('Pernah Pakai Web')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Ya' => 'success',
                        'Tidak' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('average_score')
                    ->label('Skor Total (1-5)')
                    ->state(fn (SurveiPengaduan $record): string => "★ {$record->average_score} / 5.0")
                    ->badge()
                    ->color(fn (SurveiPengaduan $record): string => match (true) {
                        $record->average_score >= 4.0 => 'success',
                        $record->average_score >= 3.0 => 'warning',
                        default => 'danger',
                    })
                    ->sortable(),

                TextColumn::make('saran_masukan')
                    ->label('Kritik / Pengaduan')
                    ->limit(35)
                    ->placeholder('(Tidak ada catatan)')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('usia')
                    ->label('Kategori Usia')
                    ->options([
                        '<20' => '< 20 Tahun',
                        '20-25' => '20 - 25 Tahun',
                        '26-30' => '26 - 30 Tahun',
                        '>30' => '> 30 Tahun',
                    ]),

                SelectFilter::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'Laki-laki' => 'Laki-laki',
                        'Perempuan' => 'Perempuan',
                    ]),

                SelectFilter::make('pernah_menggunakan_web')
                    ->label('Pernah Pakai Web')
                    ->options([
                        'Ya' => 'Ya (Sudah Pernah)',
                        'Tidak' => 'Tidak (Belum Pernah)',
                    ]),

                SelectFilter::make('frekuensi_transportasi_laut')
                    ->label('Frekuensi Transportasi Laut')
                    ->options([
                        'Sangat Jarang' => 'Sangat Jarang',
                        'Jarang' => 'Jarang',
                        'Cukup Sering' => 'Cukup Sering',
                        'Sering' => 'Sering',
                        'Sangat Sering' => 'Sangat Sering',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->label('Detail Jawaban'),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
