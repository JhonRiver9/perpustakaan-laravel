<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Catat Peminjaman Baru</h2></x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('borrows.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Siswa</label>
                        <select name="student_id" required class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->nis }} - {{ $student->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Buku (Yang Tersedia)</label>
                        <select name="book_id" required class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Pilih Buku --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}">{{ $book->nama }} ({{ $book->penulis }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                        <span class="text-xs text-gray-500">*Tanggal kembali akan otomatis diset 3 minggu dari tanggal ini.</span>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('borrows.index') }}" class="bg-gray-200 px-4 py-2 rounded">Batal</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Pinjaman</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>