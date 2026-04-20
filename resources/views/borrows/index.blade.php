<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Riwayat Peminjaman
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <!-- HEADER + BUTTON -->
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Data Peminjaman</h3>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('borrows.pdf') }}"
                           class="bg-red-500 text-white px-4 py-2 rounded shadow hover:bg-red-600 text-sm">
                           📄 Export PDF
                        </a>

                        <a href="{{ route('borrows.excel') }}"
                           class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 text-sm">
                           📊 Export Excel
                        </a>

                        <a href="{{ route('borrows.create') }}"
                           class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 text-sm">
                           + Catat Peminjaman
                        </a>
                    </div>
                </div>

                <!-- SUCCESS MESSAGE -->
                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700 border-b-2 text-gray-700 dark:text-gray-200">
                                <th class="p-3">Peminjam</th>
                                <th class="p-3">Buku</th>
                                <th class="p-3">Tgl Pinjam</th>
                                <th class="p-3">Tenggat</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="text-gray-700 dark:text-gray-200">
                            @forelse($borrows as $borrow)

                                @php
                                    $isOverdue = $borrow->status == 'dipinjam' &&
                                    \Carbon\Carbon::parse($borrow->tanggal_kembali)->isPast();
                                @endphp

                                <tr class="border-b 
                                    {{ $isOverdue ? 'bg-red-50 text-red-800' : 'hover:bg-gray-50 dark:hover:bg-gray-700' }}">

                                    <td class="p-3">{{ $borrow->student->nama }}</td>

                                    <td class="p-3 font-semibold">
                                        {{ $borrow->book->nama }}
                                    </td>

                                    <td class="p-3">
                                        {{ \Carbon\Carbon::parse($borrow->tanggal_pinjam)->format('d M Y') }}
                                    </td>

                                    <td class="p-3 font-bold">
                                        {{ \Carbon\Carbon::parse($borrow->tanggal_kembali)->format('d M Y') }}
                                    </td>

                                    <td class="p-3">
                                        @if($borrow->status == 'dikembalikan')
                                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded">
                                                Dikembalikan
                                            </span>

                                        @elseif($isOverdue)
                                            <span class="bg-red-200 text-red-800 text-xs px-2 py-1 rounded font-bold">
                                                Terlambat 
                                                ({{ \Carbon\Carbon::parse($borrow->tanggal_kembali)->diffForHumans() }})
                                            </span>

                                        @else
                                            <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">
                                                Dipinjam
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-3">
                                        @if($borrow->status == 'dipinjam')
                                            <form action="{{ route('borrows.update', $borrow->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin buku sudah dikembalikan?');">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                    class="bg-green-500 text-white text-xs px-3 py-1 rounded hover:bg-green-600">
                                                    Kembalikan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center p-4 text-gray-500">
                                        Belum ada data peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="mt-4">
                    {{ $borrows->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>