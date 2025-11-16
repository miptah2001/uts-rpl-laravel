@include('layout.header')
<h3 class="text-xl font-bold mb-3 border-b pb-3">Anggota</h3>
        <a href="{{ route('anggota.create') }}" class="bg-blue-500 text-white
        px-2 py-1 rounded hover:bg-blue-600">Tambah</a>
        <table class=" mt-3 table-auto w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border border-gray-300 px-4 py-2 text-left">NO</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Nama Anggota</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Alamat</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">No. Telpon</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($allanggota as $key => $r)
                
                 <tr>
                    <td class="border border-gray-300 px-4 py-2 text-lef">{{ $key + 1 }}</td>
                    <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->nama_anggota }}</td>
                     <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->alamat }}</td>
                      <td class="border border-gray-300 px-4 py-2 text-lef">{{ $r->no_telpon }}</td>
                    <td class="border border-gray-300 px-4 py-2 text-lef"> 
                        <form action="{{ route('anggota.destroy', $r->id) }}" method="post" class="flex gap-2">
                            <!--detail-->
                            <a href="{{ route('anggota.show', $r->id) }}"
                                class="text-green-500 hover:text-green-800 text-2xl"
                                ><span class="material-icons">visibility</span>
                            </a>
                            <!--edit-->
                            <a href="{{ route('anggota.edit', $r->id) }}"
                                class="text-orange-5 00 hover:text-orange-700 text-2xl">
                                <span class="material-icons">edit</span>
                            </a>
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                            class="text-red-500 hover:text-red-800 text-2xl"
                            onclick="return confirm('yakin anda ingin menghapus?')">
                        <span class="material-icons">delete</span></button>
                        </form>
                    </td>
                </tr>   
                @endforeach
            </tbody>
        </table>
    @include('layout.footer')
        