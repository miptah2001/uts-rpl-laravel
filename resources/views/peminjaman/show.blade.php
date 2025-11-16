@include('layout.header')
<div class="flex items-center justify-between">
    <h3 class="text-xl font-bold mb-3 border-b pb-3">Detail Peminjaman</h3>
    <a href="{{ route('peminjaman.index') }}" class="bg-blue-500 text-white
        px-2 py-1 rounded hover:bg-blue-600">Kembali</a>
</div>

<div class="mb-4 border p-4">
    <p><strong>Tanggal peminjaman : </strong>{{ $peminjaman->tanggal_pinjam }}</p>
    <p><strong>Anggota : </strong>{{ $peminjaman->anggota->nama_anggota }}</p>
    <p><strong>Status pegembalian : </strong>{{ $peminjaman->status_pengembalian }}</p>
</div>

<div class="overflow-X-auto">
    <table class="mt-3 table-auto w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border border-gray-300 px-4 py-2 text-lef">No.</th>
                <th class="border border-gray-300 px-4 py-2 text-lef">Judul buku</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($peminjaman->buku as $key => $buku)
             <tr>
                <td class="border border-gray-300 px-4 py-2 text-lef">{{ $key + 1 }}</td>
                <td class="border border-gray-300 px-4 py-2 text-lef">{{ $buku->judul }}</td>
            </tr>   
            @endforeach
        </tbody>
    </table>
</div>
@if ($peminjaman->status_pengembalian == 'Dipinjam')
    <div class="my-4 border p-4">
        <h3 class="text-xl font-bold mb-3 border-b pb-3">Pengembalian buku</h3>
        <form action="{{ route('peminjaman.update', $peminjaman->id)}}" 
            method="post">
                @csrf
                @method('PUT') 
                <div class="mb-3"> 
                    <label for="" class="block font-bold mb-2">Tanggal pengembalian</label>
                    <input type="date" name="tanggal_kembali" value="{{ date('Y-m-d') }}"
                     class="w-full px-3 py-2 border border-gray-300 rounded">
                </div>
                <button type="submit" class="bg-orange-500 text-white
                    px-2 py-1 rounded hover:bg-orange-600">Proses pengembalian</button>
        </form>
    </div>
    
@endif

@include('layout.footer')