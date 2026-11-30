<?php

namespace App\Filament\Pages;

use App\Services\ConversionFunnelService;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use UnitEnum;

class AnalisisCFA extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-chart-bar-square';
    protected static ?string $navigationLabel = 'Analisis Conversion Funnel';
    protected static ?string $title = '';
    protected static ?string $slug = 'analisis-cfa';
    protected static string | UnitEnum | null $navigationGroup = 'Kuesioner & Evaluasi';
    protected static ?int $navigationSort = 2;
    protected string $view = 'filament.pages.analisis-cfa';

    // Kosong = semua tanggal. Date picker diperbarui langsung lewat Livewire 4.
    public string $dateFrom = '';
    public string $dateTo = '';
    public string $threshold = '3.00';
    public string $awarenessBasis = 'all';

    public function resetDateRange(): void
    {
        $this->dateFrom = '';
        $this->dateTo = '';
    }

    protected function getViewData(): array
    {
        $invalidPeriod = $this->dateFrom !== ''
            && $this->dateTo !== ''
            && $this->dateFrom > $this->dateTo;

        // Tidak menampilkan angka yang keliru ketika rentang tanggal terbalik.
        $cfa = app(ConversionFunnelService::class)->analyze([
            'threshold' => (float) $this->threshold,
            'awarenessBasis' => $this->awarenessBasis,
            'dateFrom' => $invalidPeriod ? '9999-12-31' : $this->dateFrom,
            'dateTo' => $invalidPeriod ? '1000-01-01' : $this->dateTo,
        ]);

        $formatDate = static function (string $date): string {
            if ($date === '') {
                return '';
            }
            try {
                return CarbonImmutable::createFromFormat('!Y-m-d', $date)->format('d M Y');
            } catch (\Throwable) {
                return $date;
            }
        };

        if ($this->dateFrom === '' && $this->dateTo === '') {
            $periodLabel = 'Semua periode';
        } else {
            $periodLabel = ($this->dateFrom !== '' ? $formatDate($this->dateFrom) : 'Awal data')
                . ' – ' . ($this->dateTo !== '' ? $formatDate($this->dateTo) : 'Akhir data');
        }

        return [
            'cfa' => $cfa,
            'datePeriod' => $periodLabel,
            'invalidPeriod' => $invalidPeriod,
        ];
    }
}
