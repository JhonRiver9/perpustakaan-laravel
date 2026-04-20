<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Manajemen Data Buku
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- HEADER + IMPORT -->
                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">

                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                        Daftar Buku
                    </h3>

                    <div class="flex flex-wrap gap-3 items-center">

                        <!-- IMPORT EXCEL -->
                        <form action="{{ route('books.import') }}" method="POST" enctype="multipart/form-data"
                            class="flex items-center gap-2 bg-gray-50 dark:bg-gray-700 p-2 rounded border">

                            @csrf

                            <input type="file" name="file"
                                class="text-sm text-gray-600 dark:text-gray-200
                                file:mr-3 file:py-2 file:px-3 file:rounded file:border-0
                                file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700
                                hover:file:bg-blue-100"
                                required>

                            <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 text-sm">
                                📥 Import
                            </button>
                        </form>

                        <!-- TAMBAH BUKU -->
                        <a href="{{ route('books.create') }}"
                           class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 text-sm">
                            + Tambah Buku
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
                            <tr class="bg-gray-100 dark:bg-gray-700 border-b-2">
                                <th class="p-3">Judul Buku</th>
                                <th class="p-3">Penulis</th>
                                <th class="p-3">Jenis</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="text-gray-700 dark:text-gray-200">
                            @forelse($books as $book)
                                <tr class="border-b hover:bg-gray-50 dark:hover:bg-gray-700">

                                    <td class="p-3 font-semibold">
                                        {{ $book->nama }}
                                    </td>

                                    <td class="p-3">
                                        {{ $book->penulis }}
                                    </td>

                                    <td class="p-3">
                                        {{ $book->jenis }}
                                    </td>

                                    <td class="p-3">
                                        <span class="px-2 py-1 text-xs font-bold rounded
                                            {{ $book->status == 'tersedia'
                                                ? 'bg-green-100 text-green-700'
                                                : 'bg-red-100 text-red-700' }}">
                                            {{ strtoupper($book->status) }}
                                        </span>
                                    </td>

                                    <td class="p-3 flex items-center gap-2">

                                        <a href="{{ route('books.edit', $book->id) }}"
                                           class="bg-yellow-400 text-yellow-900 text-xs px-3 py-1 rounded hover:bg-yellow-500">
                                            Edit
                                        </a>

                                        <form action="{{ route('books.destroy', $book->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus buku ini?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="bg-red-500 text-white text-xs px-3 py-1 rounded hover:bg-red-600">
                                                Hapus
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-3 text-center text-gray-500">
                                        Belum ada data buku.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="mt-4">
                    {{ $books->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>