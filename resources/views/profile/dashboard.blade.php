<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard PerpusApp') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($overdues->count() > 0)
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                    <p class="font-bold">Peringatan Keterlambatan!</p>
                    <p>Terdapat {{ $overdues->count() }} buku yang telah melewati batas waktu pengembalian.</p>
                </div>
            @endif

            @if($reminders->count() > 0)
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 mb-6 rounded shadow-sm">
                    <p class="font-bold">Info Pengingat</p>
                    <p>{{ $reminders->count() }} peminjaman akan jatuh tempo dalam waktu kurang dari 1 minggu.</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">Statistik Peminjaman per Kelas</h3>
                    
                    <div style="height: 350px; width: 100%;">
                        <canvas id="borrowChart"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const ctx = document.getElementById('borrowChart');
                
                // Mengambil data dari Controller
                const dataFromController = @json($borrowByClass);
                
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        // Nama-nama kelas
                        labels: Object.keys(dataFromController),
                        datasets: [{
                            label: 'Jumlah Buku Dipinjam',
                            // Jumlah peminjaman per kelas
                            data: Object.values(dataFromController),
                            backgroundColor: 'rgba(59, 130, 246, 0.5)', // Warna Biru Tailwind
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 1,
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1 } // Memaksa angka bulat (1, 2, 3)
                            }
                        }
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>