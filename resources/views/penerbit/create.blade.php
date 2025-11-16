@include('layout.header')
        <h3 class="text-xl font-bold mb-3 border-b pb-3">Buat penerbit</h3>
        <form action="{{ route('penerbit.store') }}" method="post">
            @csrf
            <div class="mb-4">
                <label for="" class="block font-bold mb-2">Nama penerbit</label>
                <input type="text" name="nama_penerbit" id="" placeholder="Masukan nama penerbit"
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <button type="submit" class="bg-blue-500 text-white
            px-2 py-1 rounded hover:bg-blue-600">submit</button>
        </form>
        
         
 @include('layout.footer')
        