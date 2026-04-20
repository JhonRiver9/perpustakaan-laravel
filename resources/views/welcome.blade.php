<x-library-layout>
    <x-slot name="title">
        Beranda Perpustakaan Sekolah - Jendela Duniamu | PerpusApp
    </x-slot>

    <!-- HEADER -->
    <header class="bg-gradient-to-r from-[#5a3b2e] to-[#3e2723] text-amber-50 py-16 text-center rounded-3xl shadow-2xl mb-12 border-4 border-[#2d1b16] mx-6">
        
        <h2 class="text-5xl font-serif font-bold mb-6 tracking-tight">
            Temukan Jendela Duniamu
        </h2>

        <p class="text-lg mb-10 text-amber-200 max-w-2xl mx-auto">
            Jelajahi ribuan koleksi buku kami. Cari berdasarkan judul atau jenis buku favoritmu.
        </p>
        
        <form action="{{ route('beranda') }}" method="GET" 
            class="max-w-3xl mx-auto flex flex-col md:flex-row gap-4 items-center justify-center px-6">

            <!-- INPUT -->
            <input 
                type="text" 
                name="search" 
                placeholder="Masukkan judul buku yang ingin Anda cari" 
                value="{{ request('search') }}"
                class="w-full md:w-2/3 px-6 py-3 rounded-full text-stone-900 shadow-lg focus:ring-4 focus:ring-amber-400 outline-none"
            >

            <!-- SELECT -->
            <select 
                name="jenis" 
                class="px-6 py-3 rounded-full text-stone-900 shadow-lg bg-white focus:ring-4 focus:ring-amber-400">
                <option value="">Semua Jenis</option>
                <option value="Fiksi" {{ request('jenis') == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                <option value="Non-Fiksi" {{ request('jenis') == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                <option value="Novel" {{ request('jenis') == 'Novel' ? 'selected' : '' }}>Novel</option>
                <option value="Komik" {{ request('jenis') == 'Komik' ? 'selected' : '' }}>Komik</option>
                <option value="Pelajaran" {{ request('jenis') == 'Pelajaran' ? 'selected' : '' }}>Pelajaran</option>
                <option value="Biografi" {{ request('jenis') == 'Biografi' ? 'selected' : '' }}>Biografi</option>
                <option value="Referensi" {{ request('jenis') == 'Referensi' ? 'selected' : '' }}>Referensi</option>
            </select>

            <!-- BUTTON -->
            <button 
                type="submit"
                class="bg-amber-500 text-[#3e2723] font-bold px-10 py-3 rounded-full shadow-xl hover:bg-amber-400 transition">
                Cari Buku
            </button>

        </form>

    </header>

    <!-- LIST BUKU -->
    <main class="px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            
            @forelse($books as $book)
                <div class="bg-white rounded-3xl shadow-lg p-6 border hover:-translate-y-2 transition duration-300">
                    
                    <h3 class="font-bold text-xl text-[#3e2723] mb-2">
                        {{ $book->nama }}
                    </h3>

                    <p class="text-sm text-gray-600 mb-2">
                        {{ $book->penulis }}
                    </p>

                    <span class="text-xs bg-amber-200 text-amber-900 px-3 py-1 rounded-full">
                        {{ $book->jenis }}
                    </span>

                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 py-10">
                    Tidak ada buku ditemukan
                </div>
            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="mt-10">
            {{ $books->links() }}
        </div>
    </main>

</x-library-layout>