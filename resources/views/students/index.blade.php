<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Peserta Didik
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- HEADER + IMPORT -->
                <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
                    <h3 class="text-lg font-bold">Daftar Siswa</h3>
                    
                    <div class="flex flex-wrap items-center gap-3">
                        <!-- FORM IMPORT -->
                        <form action="{{ route('students.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2 bg-gray-50 p-2 rounded border">
                            @csrf
                            <input type="file" name="file" class="text-sm" required>
                            <button type="submit" class="bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700 text-sm">
                                📥 Import
                            </button>
                        </form>

                        <!-- TAMBAH -->
                        <a href="{{ route('students.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 text-sm">
                            + Tambah Siswa
                        </a>
                    </div>
                </div>

                <!-- TABEL -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-100 border-b-2">
                                <th class="p-3">NIS</th>
                                <th class="p-3">Nama Lengkap</th>
                                <th class="p-3">Kelas</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3 font-semibold">{{ $student->nis }}</td>
                                <td class="p-3">{{ $student->nama }}</td>
                                <td class="p-3">{{ $student->kelas }}</td>
                                <td class="p-3 flex gap-2">
                                    <a href="{{ route('students.edit', $student->id) }}" class="bg-yellow-400 text-xs px-3 py-1 rounded hover:bg-yellow-500">
                                        Edit
                                    </a>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 text-white text-xs px-3 py-1 rounded hover:bg-red-600">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-3 text-center text-gray-500">
                                    Belum ada data siswa.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <div class="mt-4">
                    {{ $students->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>