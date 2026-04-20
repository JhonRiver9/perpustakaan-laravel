<x-library-layout>
    <x-slot name="title">Detail Buku Selengkapnya: {{ $book->nama }} - PerpusApp</x-slot>

    <div class="mb-10 flex justify-start">
        <a href="{{ route('beranda') }}" class="text-brown-800 hover:text-brown-950 font-semibold flex items-center gap-2 group transition">
            <span class="group-hover:-translate-x-1 transition-transform">&larr;</span>
            Kembali Jelajahi Koleksi
        </a>
    </div>

    <div class="bg-orange-50 rounded-3xl shadow-2xl p-8 md:p-12 border border-stone-200 grid grid-cols-1 md:grid-cols-3 gap-12">
        
        <div class="md:col-span-1 md:border-r md:border-stone-200 md:pr-10 flex flex-col items-center md:items-start text-center md:text-left">
            
            <div class="w-48 h-64 bg-brown-700 rounded-lg shadow-xl mb-8 flex items-center justify-center border-4 border-brown-900 text-amber-100 font-serif text-3xl font-bold p-4 shadow-inner">
                {{ $book->nama }}
            </div>
            
            <h1 class="font-serif font-bold text-4xl text-brown-950 mb-3 leading-tight">{{ $book->nama }}</h1>
            <p class="text-xl text-stone-700 mb-6">Karya <span class="font-semibold text-stone-900">{{ $book->penulis }}</span></p>
            
            <div class="flex flex-wrap gap-2 justify-center md:justify-start mb-10">
                <span class="text-sm bg-stone-200 text-stone-700 px-4 py-2 rounded-full font-medium tracking-wide">{{ strtoupper($book->jenis) }}</span>
                <span class="text-sm font-mono bg-amber-200 text-amber-900 px-4 py-2 rounded-full shadow-inner">Tahun: {{ $book->tahun_terbit }}</span>
            </div>

            <div class="w-full bg-white p-6 rounded-xl shadow-inner border border-stone-100 space-y-4 text-base">
                <div class="flex justify-between items-center pb-3 border-b border-stone-100">
                    <span class="text-stone-600">Kondisi Buku:</span>
                    <span class="font-semibold text-stone-900 capitalize">{{ $book->kondisi }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-stone-600">Ketersediaan:</span>
                    <span class="font-bold tracking-wider px-3 py-1 rounded-md text-sm {{ $book->status == 'tersedia' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ strtoupper($book->status) }}
                    </span>
                </div>
            </div>
            
            @if($book->status == 'tersedia')
                <button class="mt-12 w-full bg-amber-600 text-white font-bold py-4 rounded-xl hover:bg-amber-700 shadow-lg transition text-lg group">
                    Ajukan Peminjaman
                </button>
            @endif
        </div>

        <div class="md:col-span-2 space-y-10">
            <h2 class="font-serif font-bold text-3xl text-brown-950 mb-8 pb-4 border-b-2 border-amber-300">Sinopsis Lengkap</h2>
            
            <div class="prose prose-stone prose-lg max-w-none text-stone-800 leading-relaxed space-y-6">
                @if($book->sinopsis)
                    {{-- Gunakan {!! nl2br(e()) !!} agar baris baru \n terbaca sebagai <br> --}}
                    {!! nl2br(e($book->sinopsis)) !!}
                @else
                    <p class="text-stone-600 italic">Maaf, sinopsis lengkap untuk buku ini belum tersedia dalam sistem kami.</p>
                @endif
            </div>

            <div class="mt-16 bg-amber-50 p-8 rounded-2xl border-2 border-amber-200 shadow-inner prose prose-amber prose-lg max-w-none">
                <h4 class="font-serif text-amber-950 font-bold mb-4">📜 Peraturan Peminjaman</h4>
                <p class="text-amber-900">Peminjaman buku berlaku selama 3 minggu. Pastikan untuk mengembalikan tepat waktu agar pembaca lain dapat menikmati koleksi ini.</p>
            </div>
        </div>
    </div>

</x-library-layout>