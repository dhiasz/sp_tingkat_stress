<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Diagnosa;

class DiagnosaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_diagnosa' => 'D0',
                'nama_diagnosa' => 'Tidak Mengalami Stres Kerja',
                'cf_min' => 0.00,
                'cf_max' => 0.19,
                'saran' => 'Tidak diperlukan tindakan khusus. Pertahankan kondisi kerja yang sehat.'
            ],
            [
                'kode_diagnosa' => 'D1',
                'nama_diagnosa' => 'Stres Rendah',
                'cf_min' => 0.20,
                'cf_max' => 0.40,
                'saran' => 'Lakukan relaksasi ringan dan manajemen waktu.'
            ],
            [
                'kode_diagnosa' => 'D2',
                'nama_diagnosa' => 'Stres Sedang',
                'cf_min' => 0.41,
                'cf_max' => 0.60,
                'saran' => 'Atur beban kerja dan gunakan teknik coping.'
            ],
            [
                'kode_diagnosa' => 'D3',
                'nama_diagnosa' => 'Stres Tinggi',
                'cf_min' => 0.61,
                'cf_max' => 0.79,
                'saran' => 'Pertimbangkan konseling dan ambil waktu istirahat.'
            ],
            [
                'kode_diagnosa' => 'D4',
                'nama_diagnosa' => 'Burnout / Stres Sangat Tinggi',
                'cf_min' => 0.80,
                'cf_max' => 1.00,
                'saran' => 'Cari bantuan profesional dan lakukan evaluasi kerja.'
            ],
        ];

        foreach ($data as $item) {
            Diagnosa::updateOrCreate(
                ['kode_diagnosa' => $item['kode_diagnosa']],
                $item
            );
        }
    }
}
