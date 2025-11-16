@include('layout.header')

<div class="flex items-center justify-between">
   <h2 class="text-xl font-bold mb-3 border-b pb-3">Peminjaman buku</h2> 
   <a href="{{ route('peminjaman.create') }}" class="bg-blue-500 text-white
        px-2 py-1 rounded hover:bg-blue-600">Peminjaman baru</a>
</div>
<table class="mt-3 table-auto w-full border-collapse border border-gray-300">
    <thead>
        <tr class="bg-gray-100">
            <th class="border border-gray-300 px-4 py-2 text-lef">No</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Tanggal</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Nama Anggota</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Status Pengembalian</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($allpeminjaman as $key => $r)
        <tr>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $key + 1 }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->tanggal_pinjam }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->anggota->nama_anggota }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->status_pengembalian }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef">
                <form action="{{ route('peminjaman.destroy', $r->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <a href="{{ route('peminjaman.show', $r->id) }}" class="bg-green-500 text-white
                    px-2 py-1 rounded hover:bg-green-600">DETAIL</a>
                    <button type="submit" class="bg-orange-500 text-white
                    px-2 py-1 rounded hover:bg-orange-600">Hapus</button>
                </form>

            </td>
        </tr>
            
        @endforeach
    </tbody>
</table>
@include('layout.footer')