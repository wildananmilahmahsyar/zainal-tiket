<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use App\Models\Booking;
use Carbon\Carbon;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ViewBooking extends ViewRecord
{
    protected static string $resource = BookingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }

    /**
     * Booking demo menyimpan nama penumpang di bookings.passenger_manifest.
     * Relation Manager "Passengers" bawaan hanya membaca tabel passengers,
     * sehingga akan menampilkan "No passengers" walaupun manifest terisi.
     * Untuk sementara panel relasi disembunyikan; daftarnya ada di infolist.
     */
    protected function getAllRelationManagers(): array
    {
        return [];
    }

    /** @return array<int, array{number: string, name: string}> */
    private static function passengerRows(Booking $booking): array
    {
        $manifest = $booking->passenger_manifest;

        if (is_string($manifest)) {
            $manifest = json_decode($manifest, true);
        }

        if (!is_array($manifest)) {
            $manifest = [];
        }

        $rows = [];
        foreach ($manifest as $value) {
            // Mendukung format ["Nama 1", "Nama 2"] dari controller demo,
            // sekaligus format [{"name": "Nama 1"}] jika ada data lama.
            $name = is_array($value) ? ($value['name'] ?? null) : $value;
            if (!is_string($name) || trim($name) === '') {
                continue;
            }

            $rows[] = [
                'number' => (string) (count($rows) + 1),
                'name' => trim($name),
            ];
        }

        return $rows;
    }

    private static function departureLabel(Booking $booking): string
    {
        $raw = $booking->schedule?->getRawOriginal('departure_time');

        if (!$raw) {
            return 'Jadwal tidak ditemukan';
        }

        // Jadwal keberangkatan pada project disimpan sebagai waktu lokal WITA.
        return Carbon::parse((string) $raw, 'Asia/Makassar')->format('d M Y, H:i') . ' WITA';
    }

    private static function statusLabel(?string $status): string
    {
        return match ($status) {
            'pending_payment', 'pending' => 'Menunggu Pembayaran',
            'paid', 'confirmed' => 'Lunas',
            'expired' => 'Kedaluwarsa',
            'cancelled', 'canceled' => 'Dibatalkan',
            default => $status ? ucwords(str_replace('_', ' ', $status)) : '—',
        };
    }

    private static function paymentMethodLabel(?string $method): string
    {
        return match ($method) {
            'bank_demo' => 'Virtual Account (Simulasi)',
            'qris_demo' => 'QRIS (Simulasi)',
            'transfer_demo' => 'Transfer Bank (Simulasi)',
            default => $method ?: '—',
        };
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Pemesanan')
                ->description('Ringkasan booking yang dibuat pelanggan.')
                ->schema([
                    TextEntry::make('booking_code')
                        ->label('Kode Booking')
                        ->weight('bold')
                        ->copyable(),

                    TextEntry::make('status')
                        ->label('Status Pembayaran')
                        ->badge()
                        ->formatStateUsing(fn (?string $state): string => self::statusLabel($state))
                        ->color(fn (?string $state): string => match ($state) {
                            'paid', 'confirmed' => 'success',
                            'pending_payment', 'pending' => 'warning',
                            'expired', 'cancelled', 'canceled' => 'danger',
                            default => 'gray',
                        }),

                    TextEntry::make('total_price')
                        ->label('Total Pembayaran')
                        ->state(fn (Booking $record): string =>
                            'Rp ' . number_format((float) $record->total_price, 0, ',', '.')
                        ),

                    TextEntry::make('customer_name')
                        ->label('Nama Pemesan')
                        ->placeholder('—'),

                    TextEntry::make('customer_phone')
                        ->label('Nomor HP Pemesan')
                        ->placeholder('—'),

                    TextEntry::make('created_at')
                        ->label('Waktu Pemesanan')
                        ->dateTime('d M Y, H:i')
                        ->placeholder('—'),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Section::make('Detail Perjalanan')
                ->schema([
                    TextEntry::make('ship_name')
                        ->label('Kapal')
                        ->state(fn (Booking $record): string =>
                            $record->schedule?->ship?->name ?? 'Kapal tidak ditemukan'
                        ),

                    TextEntry::make('departure_route')
                        ->label('Rute Pelayaran')
                        ->state(function (Booking $record): string {
                            $route = $record->schedule?->route;

                            return $route
                                ? "{$route->departure_port} → {$route->arrival_port}"
                                : 'Rute tidak ditemukan';
                        }),

                    TextEntry::make('departure_datetime')
                        ->label('Tanggal & Jam Keberangkatan')
                        ->state(fn (Booking $record): string => self::departureLabel($record)),

                    TextEntry::make('ticket_class')
                        ->label('Kelas Tiket')
                        ->formatStateUsing(fn (?string $state): string => $state ? ucfirst($state) : '—'),

                    TextEntry::make('travel_type')
                        ->label('Jenis Pengguna Jasa')
                        ->formatStateUsing(fn (?string $state): string => match ($state) {
                            'pejalan' => 'Pejalan Kaki',
                            'kendaraan' => 'Membawa Kendaraan',
                            default => $state ?: '—',
                        }),

                    TextEntry::make('passenger_count')
                        ->label('Jumlah Penumpang')
                        ->state(fn (Booking $record): string =>
                            (string) ($record->passenger_count ?? count(self::passengerRows($record)))
                        ),

                    TextEntry::make('vehicle_category_label')
                        ->label('Kategori Kendaraan')
                        ->state(fn (Booking $record): string =>
                            $record->vehicleCategory?->name ?? '—'
                        )
                        ->visible(fn (Booking $record): bool => $record->travel_type === 'kendaraan'),

                    TextEntry::make('license_plate')
                        ->label('Nomor Polisi')
                        ->placeholder('—')
                        ->visible(fn (Booking $record): bool => $record->travel_type === 'kendaraan'),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Section::make('Daftar Penumpang')
                ->description('Nama-nama diambil dari passenger_manifest yang disimpan pada saat checkout.')
                ->schema([
                    RepeatableEntry::make('passenger_list')
                        ->label('Nama Penumpang')
                        ->state(fn (Booking $record): array => self::passengerRows($record))
                        ->table([
                            TableColumn::make('No.'),
                            TableColumn::make('Nama Penumpang'),
                        ])
                        ->schema([
                            TextEntry::make('number')->label('No.'),
                            TextEntry::make('name')->label('Nama Penumpang'),
                        ])
                        ->columnSpanFull(),

                    TextEntry::make('empty_passenger_notice')
                        ->label('Keterangan')
                        ->state('Manifest penumpang tidak tersedia untuk booking ini.')
                        ->visible(fn (Booking $record): bool => count(self::passengerRows($record)) === 0)
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),

            Section::make('Detail Pembayaran')
                ->schema([
                    TextEntry::make('payment_method_display')
                        ->label('Metode Pembayaran')
                        ->state(fn (Booking $record): string =>
                            self::paymentMethodLabel($record->payment_method)
                        ),

                    TextEntry::make('payment_code')
                        ->label('Kode Pembayaran')
                        ->placeholder('Belum tersedia')
                        ->copyable(),

                    TextEntry::make('payment_due_at')
                        ->label('Batas Pembayaran')
                        ->dateTime('d M Y, H:i')
                        ->placeholder('Tidak ditetapkan'),

                    TextEntry::make('paid_at')
                        ->label('Waktu Pembayaran Berhasil')
                        ->dateTime('d M Y, H:i')
                        ->placeholder('Belum dibayar'),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}
