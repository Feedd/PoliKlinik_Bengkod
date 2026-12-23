<x-layouts.app title="Detail Pemeriksaan">

    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat-pendaftaran.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">
            Detail Pemeriksaan
        </h2>
    </div>

    <div class="w-full flex flex-col gap-5">

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Informasi Pemeriksaan</h3>
                </div>
                <div class="px-6 py-5 flex flex-col gap-3 text-sm">
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Nama Pasien</span>
                        <span class="text-slate-800 font-semibold">{{ auth()->user()->nama }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Nama Poli</span>
                        <span class="text-slate-800">
                            {{ $pendaftaran->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Nama Dokter</span>
                        <span class="text-slate-800">
                            {{ $pendaftaran->jadwalPeriksa?->dokter?->nama ?? '-' }}
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Tanggal Jadwal</span>
                        <span class="text-slate-800">
                            {{ $pendaftaran->created_at?->format('d/m/Y') ?? '-' }}
                            ({{ $pendaftaran->jadwalPeriksa?->hari ?? '-' }},
                            {{ substr($pendaftaran->jadwalPeriksa?->jam_mulai ?? '', 0, 5) }} -
                            {{ substr($pendaftaran->jadwalPeriksa?->jam_selesai ?? '', 0, 5) }})
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">No. Antrean</span>
                        <span class="text-slate-800">{{ $pendaftaran->no_antrian }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Tanggal Periksa</span>
                        <span class="text-slate-800">
                            {{ $periksa->tgl_periksa ? \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') : '-' }}
                        </span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-36 text-slate-500 font-medium">Status</span>
                        <span class="badge bg-green-100 text-green-700 border border-green-200 rounded-lg px-3 py-1 text-xs font-semibold">
                            Sudah Diperiksa
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Catatan Dokter</h3>
                </div>
                <div class="px-6 py-5 text-sm text-slate-600">
                    {{ $periksa->catatan ?: 'Tidak ada catatan' }}
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800">Obat yang Diresepkan</h3>
                    <span class="text-sm text-slate-500">
                        Jumlah Obat: {{ $periksa->detailPeriksas->count() }}
                    </span>
                </div>

                @if($periksa->detailPeriksas->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">#</th>
                                <th class="px-6 py-4">Nama Obat</th>
                                <th class="px-6 py-4">Kemasan</th>
                                <th class="px-6 py-4">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($periksa->detailPeriksas as $index => $detail)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-slate-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $detail->obat?->nama_obat ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-500">
                                    {{ $detail->obat?->kemasan ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-500">
                                    @if($detail->obat)
                                        Rp {{ number_format($detail->obat->harga, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="px-6 py-5 text-sm text-slate-400">
                    Tidak ada obat yang diresepkan
                </div>
                @endif
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body px-6 py-5 flex items-center justify-between">
                <span class="font-bold text-slate-700">Total Biaya Periksa</span>
                <span class="text-2xl font-bold text-[#2d4499]">
                    Rp {{ number_format($periksa->biaya_periksa ?? 0, 0, ',', '.') }}
                </span>
            </div>
        </div>

    </div>

</x-layouts.app>
