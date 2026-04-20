<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Dashboard Perpustakaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2 text-indigo-900">📈 Tren Peminjaman Harian</h3>
                    <div style="height: 350px; width: 100%;">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-red-500">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-red-700 mb-4 flex items-center gap-2">
                        ⚠️ Daftar Keterlambatan Pengembalian
                    </h3>
                    
                    @if($detailTerlambat->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-red-50 border-b-2 border-red-200 text-red-800">
                                        <th class="p-3">Nama Siswa</th>
                                        <th class="p-3">Judul Buku</th>
                                        <th class="p-3 text-center">Jatuh Tempo</th>
                                        <th class="p-3 text-right">Keterlambatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($detailTerlambat as $telat)
                                        @php
                                            $tglKembali = \Carbon\Carbon::parse($telat->tanggal_kembali);
                                            $sekarang = now();
                                            
                                            // Menghitung selisih jam agar lebih akurat
                                            $selisihJam = $tglKembali->diffInHours($sekarang);
                                            
                                            if ($selisihJam >= 24) {
                                                $statusTelat = floor($selisihJam / 24) . " Hari";
                                            } else {
                                                $statusTelat = $selisihJam . " Jam";
                                            }
                                        @endphp
                                        <tr class="border-b hover:bg-red-50 transition-colors">
                                            <td class="p-3 font-semibold text-gray-800">{{ $telat->student->nama }}</td>
                                            <td class="p-3 text-gray-600 italic">"{{ $telat->book->nama }}"</td>
                                            <td class="p-3 text-center text-gray-500">{{ $tglKembali->format('d M Y, H:i') }}</td>
                                            <td class="p-3 text-right">
                                                <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-sm font-bold shadow-sm">
                                                    Telat {{ $statusTelat }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="bg-green-50 text-green-700 p-8 rounded-xl text-center border-2 border-dashed border-green-200">
                            <span class="text-4xl mb-2 block">✅</span>
                            <p class="text-xl font-bold">Semua Aman!</p>
                            <p class="text-sm">Saat ini tidak ada siswa yang terlambat mengembalikan buku.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const ctx = document.getElementById('trendChart');
                const dataTrend = @json($trendPeminjaman);
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: Object.keys(dataTrend),
                        datasets: [{
                            label: 'Buku Dipinjam',
                            data: Object.values(dataTrend),
                            borderColor: '#4F46E5', // Indigo-600
                            backgroundColor: 'rgba(79, 70, 229, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#4F46E5',
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 7,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>