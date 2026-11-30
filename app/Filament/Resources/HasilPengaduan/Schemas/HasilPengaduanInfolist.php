<?php

namespace App\Filament\Resources\HasilPengaduan\Schemas;

use App\Models\SurveiPengaduan;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HasilPengaduanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $formatLikert = fn ($state): string => match ((int) $state) {
            1 => '1 - Sangat Tidak Setuju',
            2 => '2 - Tidak Setuju',
            3 => '3 - Netral',
            4 => '4 - Setuju',
            5 => '5 - Sangat Setuju',
            default => '-',
        };

        $colorLikert = fn ($state): string => match ((int) $state) {
            1 => 'danger',
            2 => 'warning',
            3 => 'gray',
            4 => 'info',
            5 => 'success',
            default => 'gray',
        };

        return $schema
            ->components([
                // 1. Profil Responden
                Section::make('Identitas & Profil Responden')
                    ->description('Data diri dan riwayat mobilitas laut responden.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('nama')
                                ->label('Nama Lengkap')
                                ->weight('bold'),

                            TextEntry::make('usia')
                                ->label('Kategori Usia')
                                ->badge()
                                ->color('gray'),

                            TextEntry::make('jenis_kelamin')
                                ->label('Jenis Kelamin')
                                ->badge()
                                ->color(fn ($state): string => $state === 'Laki-laki' ? 'info' : 'danger'),

                            TextEntry::make('frekuensi_transportasi_laut')
                                ->label('Frekuensi Transportasi Laut')
                                ->badge()
                                ->color('secondary'),

                            TextEntry::make('pernah_menggunakan_web')
                                ->label('Pernah Menggunakan Web?')
                                ->badge()
                                ->color(fn ($state): string => $state === 'Ya' ? 'success' : 'warning'),

                            TextEntry::make('created_at')
                                ->label('Waktu Submit Kuesioner')
                                ->dateTime('d F Y, H:i:s'),
                        ]),
                    ]),

                // 2. Ringkasan Skor Evaluasi
                Section::make('Ringkasan Skor Rata-rata Responden')
                    ->description('Rangkuman evaluasi kepuasan per tahap (Skala 1 - 5).')
                    ->icon('heroicon-o-chart-bar')
                    ->schema([
                        Grid::make(5)->schema([
                            TextEntry::make('average_score')
                                ->label('Skor Total')
                                ->state(fn (SurveiPengaduan $record): string => "★ {$record->average_score} / 5.0")
                                ->badge()
                                ->color(fn (SurveiPengaduan $record): string => match (true) {
                                    $record->average_score >= 4.0 => 'success',
                                    $record->average_score >= 3.0 => 'warning',
                                    default => 'danger',
                                }),

                            TextEntry::make('awareness_score')
                                ->label('Awareness')
                                ->state(fn (SurveiPengaduan $record): string => "{$record->awareness_score} / 5.0")
                                ->badge()
                                ->color('info'),

                            TextEntry::make('interest_score')
                                ->label('Interest')
                                ->state(fn (SurveiPengaduan $record): string => "{$record->interest_score} / 5.0")
                                ->badge()
                                ->color('info'),

                            TextEntry::make('consideration_score')
                                ->label('Consideration')
                                ->state(fn (SurveiPengaduan $record): string => "{$record->consideration_score} / 5.0")
                                ->badge()
                                ->color('info'),

                            TextEntry::make('conversion_score')
                                ->label('Conversion')
                                ->state(fn (SurveiPengaduan $record): string => "{$record->conversion_score} / 5.0")
                                ->badge()
                                ->color('info'),
                        ]),
                    ]),

                // 3. Tahap 1: Awareness (4 Pertanyaan)
                Section::make('Tahap 1: Awareness (Kesadaran Layanan)')
                    ->description('Tingkat pengetahuan responden terhadap keberadaan dan citra website Agen Zainal Group.')
                    ->icon('heroicon-o-megaphone')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('a1')
                            ->label('1. Saya mengetahui website Agen Zainal Group sebagai platform resmi pemesanan tiket kapal laut.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('a2')
                            ->label('2. Informasi mengenai website Agen Zainal Group mudah ditemukan dan diakses melalui internet / media sosial.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('a3')
                            ->label('3. Tampilan visual dan informasi awal di halaman website Agen Zainal Group menarik perhatian saya sejak pertama kali melihatnya.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('a4')
                            ->label('4. Saya mengetahui bahwa website Agen Zainal Group dapat digunakan untuk memperoleh informasi mengenai pemesanan tiket kapal laut.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),
                    ]),

                // 4. Tahap 2: Interest (4 Pertanyaan)
                Section::make('Tahap 2: Interest (Ketertarikan Layanan)')
                    ->description('Minat responden terhadap fitur jadwal, rute, dan kemudahan pemesanan daring.')
                    ->icon('heroicon-o-heart')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('i1')
                            ->label('1. Rute pelabuhan, jadwal keberangkatan, dan kapal yang disajikan di website sangat jelas dan informatif.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('i2')
                            ->label('2. Saya tertarik memanfaatkan kemudahan reservasi tiket secara daring (online) melalui website Agen Zainal Group.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('i3')
                            ->label('3. Fitur pencarian tiket kapal di website Agen Zainal Group praktis dan mudah dipahami alurnya.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('i4')
                            ->label('4. Pemesanan tiket secara daring melalui website ini dirasakan lebih menghemat waktu dibanding membeli di pelabuhan fisik.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),
                    ]),

                // 5. Tahap 3: Consideration (4 Pertanyaan)
                Section::make('Tahap 3: Consideration (Pertimbangan & Keyakinan)')
                    ->description('Keyakinan, rasa aman bertransaksi, dan kelengkapan pilihan armada kapal.')
                    ->icon('heroicon-o-scale')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('c1')
                            ->label('1. Website Agen Zainal Group memberikan rasa aman dan kepercayaan tinggi dalam melakukan transaksi pemesanan.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('c2')
                            ->label('2. Pilihan kelas layanan (Reguler/Eksekutif) dan kategori penumpang/kendaraan sudah lengkap sesuai kebutuhan.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('c3')
                            ->label('3. Informasi tarif dan transparansi harga tiket yang tertera di website sangat jelas tanpa biaya tersembunyi.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('c4')
                            ->label('4. Kecepatan akses dan responsivitas website Agen Zainal Group membuat saya nyaman saat memilih tiket.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),
                    ]),

                // 6. Tahap 4: Conversion (4 Pertanyaan)
                Section::make('Tahap 4: Conversion (Tindakan & Rekomendasi)')
                    ->description('Tindakan pemesanan, loyalitas untuk kembali memesan, dan rekomendasi ke pihak lain.')
                    ->icon('heroicon-o-trophy')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('v1')
                            ->label('1. Proses pengisian data penumpang hingga konfirmasi pemesanan di website berlangsung sangat mudah dan cepat.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('v2')
                            ->label('2. Sistem pemesanan dan penerbitan bukti tiket atau kode booking berfungsi dengan baik dan dapat diandalkan.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('v3')
                            ->label('3. Saya memutuskan untuk kembali menggunakan website Agen Zainal Group saat melakukan perjalanan kapal berikutnya.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),

                        TextEntry::make('v4')
                            ->label('4. Saya bersedia merekomendasikan website pemesanan tiket Agen Zainal Group kepada keluarga, rekan, atau teman.')
                            ->formatStateUsing($formatLikert)
                            ->badge()
                            ->color($colorLikert),
                    ]),

                // 7. Kritik, Saran, dan Pengaduan Terbuka
                Section::make('Kritik, Saran & Pengaduan Responden')
                    ->description('Masukan terbuka atau keluhan yang disampaikan oleh responden.')
                    ->icon('heroicon-o-chat-bubble-bottom-center-text')
                    ->schema([
                        TextEntry::make('saran_masukan')
                            ->label('Catatan Masukan / Pengaduan')
                            ->placeholder('Responden tidak meninggalkan kritik/saran khusus.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
