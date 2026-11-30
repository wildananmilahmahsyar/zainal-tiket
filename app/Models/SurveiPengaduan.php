<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveiPengaduan extends Model
{
    use HasFactory;

    protected $table = 'survei_pengaduan';

    protected $guarded = ['id'];

    protected $appends = [
        'average_score',
        'awareness_score',
        'interest_score',
        'consideration_score',
        'conversion_score',
    ];

    /**
     * Rata-rata Skor Awareness (4 pertanyaan).
     */
    public function getAwarenessScoreAttribute(): float
    {
        $sum = ($this->a1 ?? 0) + ($this->a2 ?? 0) + ($this->a3 ?? 0) + ($this->a4 ?? 0);
        return round($sum / 4, 2);
    }

    /**
     * Rata-rata Skor Interest (4 pertanyaan).
     */
    public function getInterestScoreAttribute(): float
    {
        $sum = ($this->i1 ?? 0) + ($this->i2 ?? 0) + ($this->i3 ?? 0) + ($this->i4 ?? 0);
        return round($sum / 4, 2);
    }

    /**
     * Rata-rata Skor Consideration (4 pertanyaan).
     */
    public function getConsiderationScoreAttribute(): float
    {
        $sum = ($this->c1 ?? 0) + ($this->c2 ?? 0) + ($this->c3 ?? 0) + ($this->c4 ?? 0);
        return round($sum / 4, 2);
    }

    /**
     * Rata-rata Skor Conversion (4 pertanyaan).
     */
    public function getConversionScoreAttribute(): float
    {
        $sum = ($this->v1 ?? 0) + ($this->v2 ?? 0) + ($this->v3 ?? 0) + ($this->v4 ?? 0);
        return round($sum / 4, 2);
    }

    /**
     * Rata-rata Skor Total Keseluruhan (16 pertanyaan).
     */
    public function getAverageScoreAttribute(): float
    {
        $total = ($this->a1 ?? 0) + ($this->a2 ?? 0) + ($this->a3 ?? 0) + ($this->a4 ?? 0)
            + ($this->i1 ?? 0) + ($this->i2 ?? 0) + ($this->i3 ?? 0) + ($this->i4 ?? 0)
            + ($this->c1 ?? 0) + ($this->c2 ?? 0) + ($this->c3 ?? 0) + ($this->c4 ?? 0)
            + ($this->v1 ?? 0) + ($this->v2 ?? 0) + ($this->v3 ?? 0) + ($this->v4 ?? 0);

        return round($total / 16, 2);
    }

    /**
     * Kamus Pertanyaan Kuesioner: 4 pertanyaan per tahap.
     * Disinkronkan dengan formulir kuesioner Blade.
     */
    public static function getQuestionList(): array
    {
        return [
            'awareness' => [
                'stage' => 'Tahap Awareness (Kesadaran Merek/Layanan)',
                'questions' => [
                    'a1' => 'Saya mengetahui website Agen Zainal Group sebagai platform resmi pemesanan tiket kapal laut.',
                    'a2' => 'Informasi mengenai website Agen Zainal Group mudah ditemukan dan diakses melalui internet / media sosial.',
                    'a3' => 'Tampilan visual dan informasi awal di halaman website Agen Zainal Group menarik perhatian saya sejak pertama kali melihatnya.',
                    'a4' => 'Saya mengetahui bahwa website Agen Zainal Group dapat digunakan untuk memperoleh informasi mengenai pemesanan tiket kapal laut.',
                ],
            ],
            'interest' => [
                'stage' => 'Tahap Interest (Ketertarikan Layanan)',
                'questions' => [
                    'i1' => 'Rute pelabuhan, jadwal keberangkatan, dan nama kapal yang disajikan di website sangat jelas dan informatif.',
                    'i2' => 'Saya tertarik memanfaatkan kemudahan reservasi tiket secara daring (online) melalui website Agen Zainal Group.',
                    'i3' => 'Fitur pencarian jadwal tiket kapal di website Agen Zainal Group praktis dan mudah dipahami.',
                    'i4' => 'Pemesanan tiket melalui website ini dirasakan lebih menghemat waktu dibanding membeli tiket fisik di pelabuhan.',
                ],
            ],
            'consideration' => [
                'stage' => 'Tahap Consideration (Pertimbangan & Keyakinan)',
                'questions' => [
                    'c1' => 'Website Agen Zainal Group memberikan rasa aman dan terpercaya dalam proses transaksi pemesanan tiket.',
                    'c2' => 'Pilihan kelas layanan (Reguler/Eksekutif) dan kategori kendaraan yang tersedia sudah lengkap sesuai kebutuhan saya.',
                    'c3' => 'Informasi tarif dan transparansi harga tiket yang tertera di website sangat jelas tanpa biaya tersembunyi.',
                    'c4' => 'Kecepatan akses dan responsivitas website Agen Zainal Group membuat saya nyaman saat memilih jadwal tiket.',
                ],
            ],
            'conversion' => [
                'stage' => 'Tahap Conversion (Tindakan & Loyalitas)',
                'questions' => [
                    'v1' => 'Proses pengisian data penumpang hingga pemesanan tiket di website Agen Zainal Group sangat mudah dan cepat.',
                    'v2' => 'Sistem pemesanan dan penerbitan bukti tiket atau kode booking berfungsi dengan baik dan dapat diandalkan.',
                    'v3' => 'Saya berencana untuk kembali menggunakan website Agen Zainal Group untuk perjalanan kapal berikutnya.',
                    'v4' => 'Saya bersedia merekomendasikan website pemesanan tiket Agen Zainal Group kepada keluarga, rekan, atau teman.',
                ],
            ],
        ];
    }

    /**
     * Label Skala Likert.
     */
    public static function getLikertLabel(int $val): string
    {
        return match ($val) {
            1 => 'Sangat Tidak Setuju (1)',
            2 => 'Tidak Setuju (2)',
            3 => 'Netral (3)',
            4 => 'Setuju (4)',
            5 => 'Sangat Setuju (5)',
            default => (string) $val,
        };
    }
}
