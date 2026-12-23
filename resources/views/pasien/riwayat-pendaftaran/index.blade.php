<x-layouts.app title="Riwayat Pendaftaran">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran
        </h2>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2 border">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">

                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Tanggal Jadwal</th>
                            <th class="px-6 py-4">Nama Poli</th>
                            <th class="px-6 py-4">Nama Dokter</th>
                            <th class="px-6 py-4">No. Antrean</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pendaftarans as $pendaftaran)
                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">
                                <div class="font-medium text-slate-700">
                                    {{ $pendaftaran->created_at?->format('d/m/Y') ?? '-' }}
                                </div>
                                <div class="text-xs text-slate-400">
                                    {{ $pendaftaran->jadwalPeriksa?->hari ?? '-' }},
                                    {{ substr($pendaftaran->jadwalPeriksa?->jam_mulai ?? '', 0, 5) }} -
                                    {{ substr($pendaftaran->jadwalPeriksa?->jam_selesai ?? '', 0, 5) }}
                                </div>
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $pendaftaran->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $pendaftaran->jadwalPeriksa?->dokter?->nama ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $pendaftaran->no_antrian }}
                            </td>

                            <td class="px-6 py-4">
                                @if($pendaftaran->periksas->isNotEmpty())
                                    <span class="badge bg-green-100 text-green-700 border border-green-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                        Sudah Diperiksa
                                    </span>
                                @else
                                    <span class="badge bg-amber-100 text-amber-700 border border-amber-200 rounded-lg px-3 py-1 text-xs font-semibold">
                                        Belum Diperiksa
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                @if($pendaftaran->periksas->isNotEmpty())
                                    <a href="{{ route('pasien.riwayat-pendaftaran.show', $pendaftaran) }}"
                                        class="btn btn-sm bg-blue-500 hover:bg-blue-600 text-white border-none rounded-lg px-4">
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-14 text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i class="fas fa-inbox text-3xl"></i>
                                    <span>Belum ada riwayat pendaftaran</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</x-layouts.app>
