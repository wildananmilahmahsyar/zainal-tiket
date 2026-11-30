<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use App\Models\Schedule;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    /**
     * Mengambil data jadwal satu kali per ID dalam satu request.
     * Tidak mengharuskan perubahan pada model Booking yang sudah ada.
     */
    private static function scheduleFor(Booking $booking): ?Schedule
    {
        static $cache = [];

        $id = $booking->schedule_id;

        if (!$id) {
            return null;
        }

        $key = (int) $id;

        if (!array_key_exists($key, $cache)) {
            $cache[$key] = Schedule::query()
                ->with(['ship', 'route'])
                ->find($key);
        }

        return $cache[$key];
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('booking_code')
                    ->label('Kode Booking')
                    ->weight('bold')
                    ->searchable()
                    ->copyable()
                    ->placeholder('—'),

                TextColumn::make('customer_name')
                    ->label('Pemesan')
                    ->limit(28)
                    ->placeholder('—'),

                TextColumn::make('ship_display')
                    ->label('Kapal')
                    ->state(fn (Booking $record): string =>
                        self::scheduleFor($record)?->ship?->name ?? 'Kapal tidak tersedia'
                    ),

                TextColumn::make('route_display')
                    ->label('Rute')
                    ->state(function (Booking $record): string {
                        $route = self::scheduleFor($record)?->route;

                        return $route
                            ? "{$route->departure_port} → {$route->arrival_port}"
                            : 'Rute tidak tersedia';
                    })
                    ->wrap(),

                TextColumn::make('departure_display')
                    ->label('Keberangkatan')
                    ->state(function (Booking $record): string {
                        $time = self::scheduleFor($record)?->getRawOriginal('departure_time');

                        // Datetime jadwal pada project ini disimpan sebagai waktu lokal (WITA).
                        return $time
                            ? \Carbon\Carbon::parse($time)->format('d M Y, H:i') . ' WITA'
                            : '—';
                    }),

                TextColumn::make('ticket_class')
                    ->label('Kelas')
                    ->formatStateUsing(fn ($state): string => $state
                        ? ucfirst((string) $state)
                        : '—'
                    )
                    ->badge(),

                TextColumn::make('passenger_count')
                    ->label('Penumpang')
                    ->numeric()
                    ->alignCenter(),

                TextColumn::make('total_price')
                    ->label('Total')
                    ->formatStateUsing(fn ($state): string =>
                        'Rp ' . number_format((float) $state, 0, ',', '.')
                    )
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'pending_payment', 'pending' => 'Menunggu Pembayaran',
                        'paid', 'confirmed' => 'Lunas',
                        'expired' => 'Kedaluwarsa',
                        'cancelled', 'canceled' => 'Dibatalkan',
                        default => $state ? ucwords(str_replace('_', ' ', (string) $state)) : '—',
                    })
                    ->color(fn ($state): string => match ($state) {
                        'paid', 'confirmed' => 'success',
                        'pending_payment', 'pending' => 'warning',
                        'expired', 'cancelled', 'canceled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending_payment' => 'Menunggu Pembayaran',
                        'paid' => 'Lunas',
                        'confirmed' => 'Dikonfirmasi',
                        'expired' => 'Kedaluwarsa',
                        'cancelled' => 'Dibatalkan',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->label('View'),
                EditAction::make()->label('Edit'),
            ])
            ->emptyStateHeading('Belum ada pemesanan')
            ->emptyStateDescription('Daftar akan terisi setelah pengguna membuat booking.');
    }
}
