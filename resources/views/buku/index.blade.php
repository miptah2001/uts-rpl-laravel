@include('layout.header')
<h3 class="text-xl font-bold mb-3 border-b pb-3">Buku</h3>
<div style="display: flex; justify-content: space-between;
align-items:center;">
<a href="{{ route('buku.create') }}" class="bg-blue-500 text-white
        px-2 py-1 rounded hover:bg-blue-600">Tambah</a>
<form action="{{ route('buku.index') }}" method="get" class="flex items-center">
    <input type="text" name="q" id="" class="w-full px-3 py-1 
    border border-gray-300 rounded"
     placeholder="judul/pengarang/tahun buku">
    <button type="submit" class="bg-green-500 text-white
    px-2 py-1 rounded hover:bg-green-600 ml-2">cari</button>
 
</form>
</div>
<table class="mt-3 table-auto w-full border-collapse border border-gray-300">
  <thead>
        <tr class="bg-gray-100">
            <th class="border border-gray-300 px-4 py-2 text-lef">NO</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Cover</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Judul Buku</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Pengarang</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Tahun</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Penerbit</th>
            <th class="border border-gray-300 px-4 py-2 text-lef">Kategori</th>
            <th width="170">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($allBuku as $key => $r)
        <tr>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $key + $allBuku->firstItem() }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef">
                @if($r->cover)
                    <img src="{{ asset('storage/'. $r->cover) }}" alt="Cover" width="80">
                @else
                    <span>Tidak ada cover</span>
                @endif
            </td>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->judul }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->pengarang }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->tahun_terbit }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->penerbit->nama_penerbit }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->kategori->nama_kategori }}</td>
            <td class="border border-gray-300 px-4 py-2 text-lef" width="220">
                <form action="{{ route('buku.destroy', $r->id) }}" method="POST" class="flex gap-2 items-center">

    <!-- Detail -->
    <a href="{{ route('buku.show', $r->id) }}" 
       class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600 flex items-center">
        <span class="material-icons text-white text-[20px]">visibility</span>
    </a>

    <!-- Edit -->
    <a href="{{ route('buku.edit', $r->id) }}" 
       class="bg-orange-500 text-white px-2 py-1 rounded hover:bg-orange-600 flex items-center">
        <span class="material-icons text-white text-[20px]">edit</span>
    </a>

    @csrf
    @method('DELETE')

    <!-- Hapus -->
    <button type="submit" 
            class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 flex items-center">
        <span class="material-icons text-white text-[20px]">delete</span>
    </button>

</form>
            </td>
        </tr>   
        @endforeach
    </tbody>
</table>
<div class="mt-3">
   {{-- {{ $allBuku->links('vendor.pagination.buatanku') }}--}}
   {{ $allBuku->links('vendor.pagination.tailwind')}}
</div>
@include('layout.footer')