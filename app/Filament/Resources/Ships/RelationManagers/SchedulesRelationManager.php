<?php

namespace App\Filament\Resources\Ships\RelationManagers;

use App\Filament\Resources\Schedules\Schemas\ScheduleForm;
use App\Models\Route as SailingRoute;
use App\Models\Schedule;
use App\Models\ScheduleVehiclePrice;
use App\Models\VehicleCategory;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SchedulesRelationManager extends RelationManager
{
    protected static string $relationship = 'schedules';

    protected static ?string $title = 'Rute, Jadwal, Kelas Layanan & Tarif Kendaraan';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            // ship_id otomatis terisi melalui relasi kapal yang sedang dibuka.
            Select::make('route_id')
                ->label('Rute Pelayaran')
                ->relationship(name: 'route', titleAttribute: 'departure_port')
                ->getOptionLabelFromRecordUsing(
                    fn (SailingRoute $record): string =>
                        "{$record->departure_port} → {$record->arrival_port}"
                )
                ->searchable()
                ->preload()
                ->createOptionForm([
                    TextInput::make('departure_port')
                        ->label('Pelabuhan Asal')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('arrival_port')
                        ->label('Pelabuhan Tujuan')
                        ->required()
                        ->maxLength(255),
                ])
                ->required(),

            DateTimePicker::make('departure_time')
                ->label('Tanggal & Jam Keberangkatan')
                ->required(),

            ...ScheduleForm::fareSections(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('departure_time')
            ->defaultSort('departure_time')
            ->columns([
                TextColumn::make('route.departure_port')
                    ->label('Pelabuhan Asal'),
                TextColumn::make('route.arrival_port')
                    ->label('Pelabuhan Tujuan'),
                TextColumn::make('departure_time')
                    ->label('Keberangkatan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('price_adult')
                    ->label('Reguler Dewasa')
                    ->formatStateUsing(fn ($state): string => self::rupiah($state)),
                TextColumn::make('price_executive_adult')
                    ->label('Eksekutif Dewasa')
                    ->formatStateUsing(
                        fn ($state): string => $state === null ? 'Tidak tersedia' : self::rupiah($state)
                    ),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Jadwal Kapal'),
            ])
            ->recordActions([
                EditAction::make()->label('Edit Jadwal & Kelas'),
                Action::make('manage_vehicle_prices')
                    ->label('Tarif Kendaraan')
                    ->icon('heroicon-o-truck')
                    // Tombol muncul jika kemampuan angkut kendaraan sudah dikonfirmasi di data kapal.
                    ->visible(fn (Schedule $record): bool => (bool) $record->ship?->supports_vehicles)
                    ->slideOver()
                    ->modalHeading('Atur Tarif Kendaraan per Jadwal')
                    ->modalDescription('Harga di bawah berlaku untuk jadwal ini. Menghapus baris tarif akan menonaktifkan kategori tersebut untuk pemesanan berikutnya.')
                    ->fillForm(function (Schedule $record): array {
                        $prices = $record->vehiclePrices()
                            ->whereHas('vehicleCategory', fn ($query) =>
                                $query->whereRaw('LOWER(name) <> ?', ['pejalan kaki'])
                            )
                            ->orderBy('vehicle_category_id')
                            ->get()
                            ->map(fn (ScheduleVehiclePrice $item): array => [
                                'vehicle_category_id' => (string) $item->vehicle_category_id,
                                'price' => (string) $item->price,
                            ])
                            ->all();

                        return ['vehicle_prices' => $prices];
                    })
                    ->schema([
                        Repeater::make('vehicle_prices')
                            ->label('Kategori kendaraan yang dilayani')
                            ->defaultItems(0)
                            ->addActionLabel('Tambah Kategori Kendaraan')
                            ->schema([
                                Select::make('vehicle_category_id')
                                    ->label('Kategori Kendaraan')
                                    ->options(fn (): array => VehicleCategory::query()
                                        ->whereRaw('LOWER(name) <> ?', ['pejalan kaki'])
                                        ->orderBy('name')
                                        ->pluck('name', 'id')
                                        ->all())
                                    ->searchable()
                                    ->required()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                                TextInput::make('price')
                                    ->label('Tarif Kendaraan (Rp)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->required(),
                            ])
                            ->columns(2),
                    ])
                    ->action(function (Schedule $record, array $data): void {
                        $rows = array_values($data['vehicle_prices'] ?? []);
                        $validCategoryIds = VehicleCategory::query()
                            ->whereRaw('LOWER(name) <> ?', ['pejalan kaki'])
                            ->pluck('id')
                            ->map(fn ($id): int => (int) $id)
                            ->all();

                        $selectedIds = [];
                        foreach ($rows as $row) {
                            $categoryId = (int) ($row['vehicle_category_id'] ?? 0);
                            $price = $row['price'] ?? null;

                            if (! in_array($categoryId, $validCategoryIds, true)
                                || in_array($categoryId, $selectedIds, true)
                                || ! is_numeric($price)
                                || (float) $price < 0
                            ) {
                                throw ValidationException::withMessages([
                                    'vehicle_prices' => 'Pastikan kategori kendaraan tidak ganda dan tarifnya valid.',
                                ]);
                            }

                            $selectedIds[] = $categoryId;
                        }

                        DB::transaction(function () use ($record, $rows, $selectedIds, $validCategoryIds): void {
                            // Perbarui tarif yang dipilih; tetap pakai jadwal yang sedang diedit.
                            foreach ($rows as $row) {
                                $categoryId = (int) $row['vehicle_category_id'];
                                $existing = $record->vehiclePrices()
                                    ->where('vehicle_category_id', $categoryId)
                                    ->orderBy('id')
                                    ->first();

                                if ($existing) {
                                    $existing->update(['price' => $row['price']]);
                                    // Bersihkan duplikasi historis kategori ini pada jadwal yang sama.
                                    $record->vehiclePrices()
                                        ->where('vehicle_category_id', $categoryId)
                                        ->where('id', '!=', $existing->id)
                                        ->delete();
                                } else {
                                    $record->vehiclePrices()->create([
                                        'vehicle_category_id' => $categoryId,
                                        'price' => $row['price'],
                                    ]);
                                }
                            }

                            // Hanya hapus baris kategori kendaraan yang tidak lagi dipilih.
                            // Jangan sentuh kategori "Pejalan Kaki" lama (harga 0) dari migration.
                            $toRemove = $record->vehiclePrices()
                                ->whereIn('vehicle_category_id', $validCategoryIds);

                            if ($selectedIds !== []) {
                                $toRemove->whereNotIn('vehicle_category_id', $selectedIds);
                            }

                            $toRemove->delete();
                        });

                        Notification::make()
                            ->title('Tarif kendaraan berhasil diperbarui')
                            ->success()
                            ->send();
                    }),
            ]);
        // Tidak ada DeleteAction untuk jadwal, karena jadwal mungkin sudah digunakan oleh booking.
    }

    private static function rupiah(mixed $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
