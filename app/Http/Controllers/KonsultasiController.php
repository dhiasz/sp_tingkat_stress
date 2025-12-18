<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Diagnosa;
use Illuminate\Http\Request;

class KonsultasiController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')->get();
        return view('konsultasi.index', compact('gejalas'));
    }

    public function proses(Request $request)
    {
        $gejalas = Gejala::all();
        $facts = [];
        $cfFacts = [];

        foreach ($gejalas as $gejala) {
            $cfUser = (float) $request->input($gejala->kode_gejala, 0);

            if ($cfUser > 0) {
                $facts[$gejala->kode_gejala] = true;
                $cfFacts[$gejala->kode_gejala] = $cfUser * $gejala->cf_pakar;
            }
        }

    
        $rules = [
            ['if' => ['G1', 'G2'], 'then' => 'G3'],
            ['if' => ['G3', 'G4'], 'then' => 'G6'],
        ];

        
        foreach ($rules as $rule) {
            $match = true;
            $cfTemp = [];

            foreach ($rule['if'] as $kode) {
                if (!isset($facts[$kode])) {
                    $match = false;
                    break;
                }
                $cfTemp[] = $cfFacts[$kode];
            }

            if ($match) {
                $then = $rule['then'];

                if (!isset($facts[$then])) {
                    $facts[$then] = true;

                    $cfFacts[$then] = array_sum($cfTemp) / count($cfTemp);
                }
            }
        }


        $cfGabungan = 0;
        foreach ($cfFacts as $cf) {
            $cfGabungan = $cfGabungan + ($cf * (1 - $cfGabungan));
        }

        $cfGabungan = round($cfGabungan, 2);

        // 5️⃣ Tentukan diagnosa
        $diagnosa = Diagnosa::where('cf_min', '<=', $cfGabungan)
            ->where('cf_max', '>=', $cfGabungan)
            ->first();

        return view('konsultasi.hasil', compact(
            'cfGabungan',
            'diagnosa',
            'facts'
        ));
    }

}
