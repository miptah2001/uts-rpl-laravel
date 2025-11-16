
    @extends('frontend.master')
    @section('title', 'katalog Buku')
        
    @section('content')
    
    {{-- section detail buku --}}
    <section class="container max-w-6xl mx-auto  py-6">
       <div class="bg-white shadow-lg p-6 flex rounded-lg flex-col md:flex-row gap-6">
                <div class="w-full">
                    @if ($buku->cover)
                        <img src="{{ asset('storage/' .$buku->cover) }}" alt="Cover buku"
                        class="w-full h-auto rounded-md object-cover m-6">

                    @else
                        <img src="{{ asset('img/default.jpg') }}" alt="Cover buku"
                        class="w-full h-auto rounded-md object-cover m-6">
                    @endif

                </div>
                <div>
                    <h2 class="text-lg font-semibold text-blue-800">{{ $buku->judul }}</a></h2>
                    <p class="text-gray-600 text-sm">Pengarang: {{ $buku->pengarang }}</p>
                    <p class="text-gray-600 text-sm">Penerbit: {{ $buku->penerbit->nama_penerbit }}</p>
                    <p class="text-gray-600 text-sm">Tahun: {{ $buku->tahun_terbit }}</p>
                    <p class="text-gray-600 text-sm">Kategori: {{ $buku->kategori->nama_kategori }}</p>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Repudiandae modi architecto pariatur dolor voluptatum. Possimus dolorem ad libero ullam consequuntur,
                     quo natus corporis velit nisi at architecto porro voluptatem? Iste?</p>
                     <a href="{{ route('homepage') }}" 
                     class="mt-6 inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-800">kembali ke homepage</a>
                </div>
                </div>
                </div>
            </div>
    </section>
    @endsection