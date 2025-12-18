<form method="POST" action="{{ route('konsultasi.proses') }}">
    @csrf

    @foreach ($gejalas as $gejala)
        <div class="mb-6 p-4 border rounded">
            <p class="mb-3 font-semibold">
                {{ $gejala->kode_gejala }}.
                Apakah Anda {{ strtolower($gejala->nama_gejala) }}?
            </p>

            @php
                $skala = [
                            ['nilai' => 0.00, 'label' => 'Tidak Mengalami'],
                            ['nilai' => 0.25, 'label' => 'Jarang Mengalami'],
                            ['nilai' => 0.50, 'label' => 'Cukup Sering'],
                            ['nilai' => 0.75, 'label' => 'Sering Mengalami'],
                            ['nilai' => 1.00, 'label' => 'Sangat Sering Mengalami'],
                        ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                @foreach ($skala as $item)
                    <label class="flex items-center gap-2 p-2 border rounded cursor-pointer hover:bg-gray-100">
                        <input
                            type="radio"
                            name="{{ $gejala->kode_gejala }}"
                            value="{{ $item['nilai'] }}"
                            required
                        >
                        <span>{{ $item['label'] }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    @endforeach

    <div class="text-center mt-6">
        <button
            type="submit"
            class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
        >
            Proses Diagnosa
        </button>
    </div>
</form>
