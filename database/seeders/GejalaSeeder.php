<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gejala;

class GejalaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_gejala' => 'G1',
                'nama_gejala' => 'Sering merasa lelah berlebihan',
                'jenis_gejala' => 'Fisik',
                'cf_pakar' => 0.70
            ],
            [
                'kode_gejala' => 'G2',
                'nama_gejala' => 'Sulit berkonsentrasi',
                'jenis_gejala' => 'Kognitif',
                'cf_pakar' => 0.60
            ],
            [
                'kode_gejala' => 'G3',
                'nama_gejala' => 'Cemas memikirkan pekerjaan',
                'jenis_gejala' => 'Psikologis',
                'cf_pakar' => 0.80
            ],
            [
                'kode_gejala' => 'G4',
                'nama_gejala' => 'Sulit tidur / Insomnia',
                'jenis_gejala' => 'Fisik',
                'cf_pakar' => 0.80
            ],
            [
                'kode_gejala' => 'G5',
                'nama_gejala' => 'Penurunan produktivitas',
                'jenis_gejala' => 'Kognitif',
                'cf_pakar' => 0.75
            ],
            [
                'kode_gejala' => 'G6',
                'nama_gejala' => 'Tidak bersemangat bekerja',
                'jenis_gejala' => 'Psikologis',
                'cf_pakar' => 0.70
            ],
            [
                'kode_gejala' => 'G7',
                'nama_gejala' => 'Merasa putus asa / hilang kontrol',
                'jenis_gejala' => 'Psikologis',
                'cf_pakar' => 0.85
            ],
            [
                'kode_gejala' => 'G8',
                'nama_gejala' => 'Mudah marah atau emosional',
                'jenis_gejala' => 'Psikologis',
                'cf_pakar' => 0.75
            ],
            [
                'kode_gejala' => 'G9',
                'nama_gejala' => 'Sakit kepala atau tegang pada leher dan bahu',
                'jenis_gejala' => 'Fisik',
                'cf_pakar' => 0.65
            ],
            [
                'kode_gejala' => 'G10',
                'nama_gejala' => 'Menarik diri dari lingkungan kerja',
                'jenis_gejala' => 'Sosial',
                'cf_pakar' => 0.80
            ],
        ];

        foreach ($data as $item) {
            Gejala::updateOrCreate(
                ['kode_gejala' => $item['kode_gejala']],
                $item
            );
        }
    }
}
