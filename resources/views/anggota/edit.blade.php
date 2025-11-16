@include('layout.header')
        <h3 class="text-xl font-bold mb-3 border-b pb-3">Edit anggota</h3>
        <form action="{{ route('anggota.update', $anggota->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="" class="block font-bold mb-2">Nama Anggota</label>
                <input type="text" name="nama_anggota" id="" value="{{ 
                $anggota->nama_anggota }}"
                 class="w-full px-3 py-2 border border-gray-300 rounded">
            </div >
            <div class="mb-4">
                <label for="" class="block fon-bold mb-2">Alamat</label>
                <input type="text" name="alamat" value="{{ 
                $anggota->alamat }}"
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <div class="mb-4">
                <label for="" class="block fon-bold mb-2">No telpon</label>
                <input type="text" name="no_telpon" value="{{ 
                $anggota->no_telpon }}"
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <button type="submit" class="bg-blue-500 text-white
            px-2 py-1 rounded hover:bg-blue-600">Update</button>
        </form>
        
         
 @include('layout.footer')
        