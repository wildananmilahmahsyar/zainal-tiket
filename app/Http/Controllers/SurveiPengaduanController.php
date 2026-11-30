<?php

namespace App\Http\Controllers;

use App\Models\SurveiPengaduan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SurveiPengaduanController extends Controller
{
    /**
     * Menyimpan respons kuesioner dan pengaduan pengguna.
     * Setiap tahap penilaian (Awareness, Interest, Consideration, Conversion)
     * memiliki 4 pertanyaan.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            // Identitas Responden
            'nama' => 'required|string|max:255',
            'usia' => 'required|string|in:<20,20-25,26-30,>30',
            'jenis_kelamin' => 'required|string|in:Laki-laki,Perempuan',
            'frekuensi_transportasi_laut' => 'required|string|in:Sangat Jarang,Jarang,Cukup Sering,Sering,Sangat Sering',
            'pernah_menggunakan_web' => 'required|string|in:Ya,Tidak',

            // Langkah 2: Awareness (4 pertanyaan)
            'a1' => 'required|integer|between:1,5',
            'a2' => 'required|integer|between:1,5',
            'a3' => 'required|integer|between:1,5',
            'a4' => 'required|integer|between:1,5',

            // Langkah 3: Interest (4 pertanyaan)
            'i1' => 'required|integer|between:1,5',
            'i2' => 'required|integer|between:1,5',
            'i3' => 'required|integer|between:1,5',
            'i4' => 'required|integer|between:1,5',

            // Langkah 4: Consideration (4 pertanyaan)
            'c1' => 'required|integer|between:1,5',
            'c2' => 'required|integer|between:1,5',
            'c3' => 'required|integer|between:1,5',
            'c4' => 'required|integer|between:1,5',

            // Langkah 5: Conversion (4 pertanyaan)
            'v1' => 'required|integer|between:1,5',
            'v2' => 'required|integer|between:1,5',
            'v3' => 'required|integer|between:1,5',
            'v4' => 'required|integer|between:1,5',

            // Pengaduan dan saran tetap opsional
            'saran_masukan' => 'nullable|string|max:3000',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'usia.required' => 'Pilih kategori usia Anda.',
            'jenis_kelamin.required' => 'Pilih jenis kelamin Anda.',
            'frekuensi_transportasi_laut.required' => 'Pilih frekuensi penggunaan transportasi laut.',
            'pernah_menggunakan_web.required' => 'Tentukan apakah Anda pernah menggunakan website ini.',
            '*.between' => 'Skala penilaian harus antara 1 sampai 5.',
        ]);

        $survei = SurveiPengaduan::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas partisipasi dan masukan Anda! Data kuesioner Anda telah berhasil kami simpan.',
            'id' => $survei->id,
        ]);
    }
}
