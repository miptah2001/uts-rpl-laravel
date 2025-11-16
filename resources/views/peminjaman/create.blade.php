@include('layout.header')
<h3 class="text-xl font-bold mb-3 border-b pb-3"></h3>
<form action="{{ route('peminjaman.store') }}" method="post">
    @csrf
    <div class="mb-3">
        <label for="" class="block font-bold mb-2">Tanggal peminjaman</label>
        <input type="date" name="tanggal_pinjam" 
        class="w-full px-3 py-2 border border-gray-300 rounded" value="{{ date('Y-m-d') }}">
    </div>
    <div class="mb-3">
        <label for="" class="block font-bold mb-2">Pilih anggota</label>
        <select name="anggota_id" class="w-full px-3 py-2 border border-gray-300 rounded">
            @foreach ($anggota as $a)
            <option value="{{ $a->id }}">{{ $a->nama_anggota }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
       <h3 class="text-xl font-bold mb-3 border-b pb-3">Katalog Buku</h3> 
       <div class="overflow-y-scroll h-64 border border-gray-300 p-4 ">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 
        lg:grid-cols-4 gap-4">
        @foreach ($bukus as $buku)
            <div class="flex flex-col items-center p-4 border rounded-sm
            shadow-sm">
            @if ($buku->cover)
                <img src="{{ asset('storage'). '/' . $buku->cover }}"
                 alt="Cover" class="w-16 h-20 object-cover mb-2">
            @else 
                 <img src="{{ asset('crud/public/img/default.jpg')}}"
                 alt="Cover" class="w-16 h-20 object-cover mb-2">
             @endif
             <div class="flex items-center">
                <input type="checkbox" name="buku_ids[]" value="{{ 
                    $buku->id }}" class="form-checkbox">
                    <span class="text-sm text-center">{{ $buku->judul }}</span>
             </div>
        </div>
        @endforeach

        </div>
       </div>
    </div>
    <button type="submit" class="bg-blue-500 text-white
        px-2 py-1 rounded hover:bg-blue-600">
        simpan peminjaman
    </button>
</form>
@include('layout.footer')