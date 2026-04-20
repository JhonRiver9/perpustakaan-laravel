<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Buku: {{ $book->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('books.update', $book->id) }}" method="POST">
                    @csrf
                    @method('PUT') 

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
                            <input type="text" name="nama" value="{{ old('nama', $book->nama) }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                            <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Buku</label>
                            <select name="jenis" required class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="Fiksi" {{ $book->jenis == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                                <option value="Non-Fiksi" {{ $book->jenis == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                                <option value="Pelajaran" {{ $book->jenis == 'Pelajaran' ? 'selected' : '' }}>Pelajaran</option>
                                <option value="Referensi" {{ $book->jenis == 'Referensi' ? 'selected' : '' }}>Referensi</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Buku</label>
                            <select name="kondisi" required class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="baik" {{ $book->kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
                                <option value="sedang" {{ $book->kondisi == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="rusak" {{ $book->kondisi == 'rusak' ? 'selected' : '' }}>Rusak</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Ketersediaan</label>
                            <select name="status" required class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="tersedia" {{ $book->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="dipinjam" {{ $book->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sinopsis</label>
                        <textarea name="sinopsis" rows="4" class="w-full border-gray-300 rounded-md shadow-sm">{{ old('sinopsis', $book->sinopsis) }}</textarea>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('books.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded shadow hover:bg-gray-300">Batal</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">Update Data</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>