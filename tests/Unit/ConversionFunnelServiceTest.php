<?php

use App\Services\ConversionFunnelService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

// Pest Unit default tidak mem-boot Laravel. Service menggunakan Eloquent,
// jadi tes perlu menggunakan Laravel TestCase.
uses(TestCase::class);

test('cfa service calculates CR and DR from 100 survey responses', function () {
    // Mencegah tes membuat/menghapus tabel di MySQL atau database nyata.
    // Konfigurasi testing ZainalTicket menggunakan SQLite in-memory.
    expect(config('database.default'))->toBe('sqlite');
    expect(config('database.connections.sqlite.database'))->toBe(':memory:');

    // Buat skema minimum yang diperlukan service HANYA dalam SQLite in-memory.
    // Tidak bergantung pada migration aplikasi yang mungkin belum lengkap.
    Schema::dropIfExists('survei_pengaduan');
    Schema::create('survei_pengaduan', function (Blueprint $table): void {
        $table->id();
        foreach (['a', 'i', 'c', 'v'] as $prefix) {
            for ($number = 1; $number <= 4; $number++) {
                $table->unsignedTinyInteger($prefix . $number);
            }
        }
        $table->timestamps();
    });

    // Profil responden (skala Likert 1-5; threshold 3,00):
    // 40 lolos semua tahap;
    // 20 lolos sampai Consideration;
    // 20 lolos sampai Interest;
    // 20 lolos hanya Awareness.
    // Maka: Awareness 100 -> Interest 80 -> Consideration 60 -> Conversion 40.
    $responses = [];
    $addResponses = function (int $number, int $awareness, int $interest, int $consideration, int $conversion) use (&$responses): void {
        for ($index = 0; $index < $number; $index++) {
            $row = ['created_at' => now(), 'updated_at' => now()];
            foreach (['a' => $awareness, 'i' => $interest, 'c' => $consideration, 'v' => $conversion] as $prefix => $score) {
                for ($item = 1; $item <= 4; $item++) {
                    $row[$prefix . $item] = $score;
                }
            }
            $responses[] = $row;
        }
    };

    $addResponses(40, 4, 4, 4, 4);
    $addResponses(20, 4, 4, 4, 2);
    $addResponses(20, 4, 4, 2, 2);
    $addResponses(20, 4, 2, 2, 2);

    // Batch kecil agar kompatibel dengan batas parameter SQLite versi lama.
    foreach (array_chunk($responses, 20) as $batch) {
        DB::table('survei_pengaduan')->insert($batch);
    }

    $result = app(ConversionFunnelService::class)->analyze([
        'threshold' => 3.00,
        'awarenessBasis' => 'all',
    ]);

    // Kunci output sesuai ConversionFunnelService.php, bukan versi simulasi lama.
    expect($result['dataset_mode'])->toBe('real');
    expect($result['total_semua'])->toBe(100);
    expect($result['total_valid'])->toBe(100);
    expect($result['invalid_count'])->toBe(0);
    expect($result['counts'])->toBe([
        'awareness' => 100,
        'interest' => 80,
        'consideration' => 60,
        'conversion' => 40,
    ]);

    $rows = collect($result['table_rows'])->keyBy('key');

    // Awareness adalah tahap awal, sehingga tidak memiliki CR/DR transisi.
    expect($rows['awareness']['cr_value'])->toBeNull();
    expect($rows['awareness']['dr_value'])->toBeNull();

    // Awareness -> Interest: CR = 80/100 = 80%, DR = 20%.
    expect($rows['interest']['cr_value'])->toBe(80.0);
    expect($rows['interest']['dr_value'])->toBe(20.0);

    // Interest -> Consideration: CR = 60/80 = 75%, DR = 25%.
    expect($rows['consideration']['cr_value'])->toBe(75.0);
    expect($rows['consideration']['dr_value'])->toBe(25.0);

    // Consideration -> Conversion: CR = 40/60 = 66,7%, DR = 33,3%.
    // Service dashboard membulatkan ke SATU desimal, bukan dua.
    expect($rows['conversion']['cr_value'])->toBe(66.7);
    expect($rows['conversion']['dr_value'])->toBe(33.3);

    // Konversi end-to-end dapat diperoleh dari persentase terhadap Awareness.
    expect($result['percentages']['conversion'])->toBe(40.0);

    // Drop-off tertinggi: Consideration -> Conversion.
    expect($result['bottleneck']['rate'])->toBe(33.3);
    expect($result['bottleneck']['title'])->toContain('Consideration → Conversion');
});
