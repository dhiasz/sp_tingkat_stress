
<div class="max-w-3xl mx-auto p-6 bg-white rounded shadow">

    <h2 class="text-xl font-bold mb-4">Hasil Konsultasi</h2>

    <p class="mb-2">
        <strong>Nilai CF Akhir:</strong> {{ $cfGabungan }}
    </p>

    @if ($diagnosa)
        <p class="mb-2">
            <strong>Diagnosa:</strong> {{ $diagnosa->nama_diagnosa }}
        </p>
        <p class="mb-4">
            <strong>Saran:</strong> {{ $diagnosa->saran }}
        </p>
    @endif

</div>

