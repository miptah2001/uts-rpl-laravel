@include('layout.header')
        <h3 class="text-xl font-bold mb-3 border-b pb-3">Buat kategori</h3>
        <form action="{{ route('kategori.store') }}" method="post">
            @csrf
            <div class="mb-4">
                <label for="" class="block font-bold mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}" placeholder="Masukan nama kategori"
                class="w-full px-3 py-2 border border-gray-300 rounded" @error('nama_kategori')
                input-invalid
                    
                @enderror>
                @error('nama_kategori')
                    <div class="mt-1 text-red-500 text-sm"></div>
                    
                @enderror
            </div>
            <button type="submit" class="bg-blue-500 text-white
            px-2 py-1 rounded hover:bg-blue-600">submit</button>
        </form>
        
         
 @include('layout.footer')
        