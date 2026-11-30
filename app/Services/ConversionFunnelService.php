<?php

namespace App\Services;

use App\Models\SurveiPengaduan;

class ConversionFunnelService
{
    /**
     * Analisis funnel berbasis respons survei (bukan transaksi pemesanan aktual).
     * Setiap tahap memiliki 4 pertanyaan Likert. Responden valid harus mengisi 16 butir.
     * Mode funnel STRICT: Interest -> Consideration -> Conversion bersifat berjenjang.
     *
     * Opsi: threshold (default 3), awarenessBasis ('all' atau 'threshold'),
     * dateFrom dan dateTo (YYYY-MM-DD). Data selalu berasal dari database.
     */
    public function analyze(array $options = []): array
    {
        $threshold = max(1.0, min(5.0, (float) ($options['threshold'] ?? 3.0)));
        $awarenessBasis = ($options['awarenessBasis'] ?? 'all') === 'threshold' ? 'threshold' : 'all';
        $dateFrom = $this->validDate($options['dateFrom'] ?? null);
        $dateTo = $this->validDate($options['dateTo'] ?? null);

        $query = SurveiPengaduan::query();
        if ($dateFrom !== null) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo !== null) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Field lama c5/v5 sengaja tidak dipakai. Data sebelumnya tetap tersimpan.
        $questions = [
            'awareness' => ['a1', 'a2', 'a3', 'a4'],
            'interest' => ['i1', 'i2', 'i3', 'i4'],
            'consideration' => ['c1', 'c2', 'c3', 'c4'],
            'conversion' => ['v1', 'v2', 'v3', 'v4'],
        ];

        $all = $query->get();
        $totalAll = $all->count();

        // Jangan mengisi jawaban hilang dengan nilai 0; itu membuat skor bias.
        $valid = $all->filter(function ($respondent) use ($questions) {
            foreach ($questions as $fields) {
                foreach ($fields as $field) {
                    $value = $respondent->getRawOriginal($field);
                    if (!is_numeric($value) || (float) $value < 1 || (float) $value > 5 || floor((float) $value) !== (float) $value) {
                        return false;
                    }
                }
            }
            return true;
        });

        $totalValid = $valid->count();
        $counts = array_fill_keys(array_keys($questions), 0);
        $scoreSums = array_fill_keys(array_keys($questions), 0.0);

        foreach ($valid as $respondent) {
            $scores = [];
            foreach ($questions as $stage => $fields) {
                $sum = 0.0;
                foreach ($fields as $field) {
                    $sum += (float) $respondent->getRawOriginal($field);
                }
                $scores[$stage] = $sum / count($fields);
                $scoreSums[$stage] += $scores[$stage];
            }

            $passAwareness = $awarenessBasis === 'all' || $scores['awareness'] >= $threshold;
            $passInterest = $passAwareness && $scores['interest'] >= $threshold;
            $passConsideration = $passInterest && $scores['consideration'] >= $threshold;
            $passConversion = $passConsideration && $scores['conversion'] >= $threshold;

            $counts['awareness'] += (int) $passAwareness;
            $counts['interest'] += (int) $passInterest;
            $counts['consideration'] += (int) $passConsideration;
            $counts['conversion'] += (int) $passConversion;
        }

        $averages = [];
        foreach ($scoreSums as $stage => $sum) {
            $averages[$stage] = $totalValid > 0 ? round($sum / $totalValid, 2) : null;
        }

        $stages = [
            'awareness' => ['label' => 'Awareness', 'color' => '#2563eb'],
            'interest' => ['label' => 'Interest', 'color' => '#38a5ee'],
            'consideration' => ['label' => 'Consideration', 'color' => '#43b581'],
            'conversion' => ['label' => 'Conversion', 'color' => '#f5aa25'],
        ];
        $table = [];
        $previous = null;
        $maxDrop = null;
        $previousStage = null;

        foreach ($stages as $key => $details) {
            $count = $counts[$key];
            $cr = ($previous !== null && $previous > 0)
                ? round(($count / $previous) * 100, 1)
                : null;

            $dr = ($previous !== null && $previous > 0)
                ? round((($previous - $count) / $previous) * 100, 1)
                : null;

            $table[] = [
                'key' => $key,
                'stage' => $details['label'],
                'color' => $details['color'],
                'count' => $count,
                'cr' => $cr === null ? '—' : $this->percent($cr),
                'dr' => $dr === null ? '—' : $this->percent($dr),
                'cr_value' => $cr,
                'dr_value' => $dr,
            ];

            
            if ($previousStage !== null && $dr !== null && ($maxDrop === null || $dr > $maxDrop['rate'])) {
                $maxDrop = [
                    'from' => $stages[$previousStage]['label'],
                    'to' => $details['label'],
                    'rate' => $dr,
                    'count' => $previous - $count,
                ];
            }
            $previous = $count;
            $previousStage = $key;
        }

        $percentages = [];
        foreach ($counts as $key => $count) {
            $percentages[$key] = $counts['awareness'] > 0
                ? round(100 * $count / $counts['awareness'], 1)
                : 0.0;
        }

        $bottleneck = $maxDrop === null
            ? [
                'title' => 'Belum ada drop-off yang dapat dihitung',
                'desc' => 'Diperlukan responden yang mencapai tahap sebelumnya untuk menghitung penurunan.',
                'rate' => null,
            ]
            : [
                'title' => $maxDrop['from'] . ' → ' . $maxDrop['to'] . ' (' . $this->percent($maxDrop['rate']) . ')',
                'desc' => $maxDrop['count'] . ' responden yang memenuhi kriteria tahap ' . $maxDrop['from'] . ' tidak memenuhi kriteria tahap ' . $maxDrop['to'] . ' berdasarkan ambang skor.', 'rate' => $maxDrop['rate'],
            ];

        $minStage = null;
        foreach ($averages as $stage => $average) {
            if ($average !== null && ($minStage === null || $average < $averages[$minStage])) {
                $minStage = $stage;
            }
        }

        $summary = [];
        if ($totalValid === 0) {
            $summary[] = 'Belum ada respons lengkap (16 butir) pada periode ini. Data contoh tidak ditampilkan.';
            if ($totalAll > 0) {
                $summary[] = $totalAll . ' respons pada periode ini belum memenuhi kelengkapan 16 butir, termasuk a4.';
            }
        } else {
            $summary[] = $maxDrop === null
                ? 'Belum ada perpindahan tahap yang dapat dihitung untuk menentukan penurunan terbesar.'
                : 'Penurunan terbesar terjadi pada ' . $maxDrop['from'] . ' → ' . $maxDrop['to'] . ' sebesar ' . $this->percent($maxDrop['rate']) . '.';
            $summary[] = $minStage === null
                ? 'Belum tersedia nilai rata-rata skor.'
                : 'Skor rata-rata terendah adalah ' . $stages[$minStage]['label'] . ' (' . number_format($averages[$minStage], 2, ',', '.') . '/5).';
            $summary[] = 'Sebanyak ' . $totalValid . ' dari ' . $totalAll . ' respons dalam periode ini lengkap. Nilai Conversion menggambarkan skor kuesioner, bukan transaksi tiket aktual.';
        }

        return [
            'dataset_mode' => 'real',
            'total_valid' => $totalValid,
            'total_semua' => $totalAll,
            'invalid_count' => $totalAll - $totalValid,
            'threshold' => $threshold,
            'counts' => $counts,
            'percentages' => $percentages,
            'average_scores' => $averages,
            'table_rows' => $table,
            'bottleneck' => $bottleneck,
            'summary' => $summary,
        ];
    }

    private function percent(float $value): string
    {
        // Buat 80% (bukan 80,0%) jika bulat; 76,5% jika pecahan.
        return str_replace('.', ',', rtrim(rtrim(number_format($value, 1, '.', ''), '0'), '.')) . '%';
    }

    private function validDate(mixed $value): ?string
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }
        [$year, $month, $day] = array_map('intval', explode('-', $value));
        return checkdate($month, $day, $year) ? $value : null;
    }
}
