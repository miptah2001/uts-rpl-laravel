@include('layout.header')
<h3 class="text-xl font-bold mb-3 border-b pb-3">penerbit</h3>
        <a href="{{ route('penerbit.create') }}" class="tombol" class="bg-blue-500 text-white
        px-2 py-1 rounded hover:bg-blue-600">Tambah</a>
        <table class=" mt-3 table-auto w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th  class="border border-gray-300 px-4 py-2 text-left">NO</th>
                    <th  class="border border-gray-300 px-4 py-2 text-left">Nama penerbit</th>
                    <th  class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penerbit as $key => $r)
                
                 <tr>
                    <td  class="border border-gray-300 px-4 py-2 text-left">{{ $key + 1 }}</td>
                    <td  class="border border-gray-300 px-4 py-2 text-left">{{ $r->nama_penerbit }}</td>
                    <td  class="border border-gray-300 px-4 py-2 text-left">
                        <form action="{{ route('penerbit.destroy', $r->id) }}" method="POST" class="flex gap-2">
                            <!--detail-->
                            <a href="{{ route('penerbit.show', $r->id) }}"
                                class="text-green-500 hover:text-green-800 text-2xl">
                                <span class="material-icons">visibility</span>
                            </a>
                            <!--detail-->
                            <a href="{{ route('penerbit.edit', $r->id) }}"
                                class="text-orange-500 hover:text-orange-800 text-2xl"
                                > <span class="material-icons">edit</span>
                            </a>
                            @csrf
                            @method('DELETE')
                            <!--hapus-->
                            <button type="submit"
                            class="text-red-500 hover:text-red-700 text-2xl"
                            onclick="return confirm('yakin anda ingin menghapus')"
                            ><span class="material-icons">delete</span>
                        </button>
                        </form>
                    </td>
                </tr>   
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
              {{ $penerbit->links('vendor.pagination.tailwind')}}
        </div>
    @include('layout.footer')
        