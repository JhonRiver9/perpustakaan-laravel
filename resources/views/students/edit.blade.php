<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Siswa: {{ $student->nama }}</h2></x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIS / NIM</label>
                        <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                        @error('nis') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $student->nama) }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                        <input type="text" name="kelas" value="{{ old('kelas', $student->kelas) }}" required class="w-full border-gray-300 rounded-md shadow-sm">
                    </div>
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('students.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded shadow hover:bg-gray-300">Batal</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700">Update Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>