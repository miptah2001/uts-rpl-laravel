@include('layout.header')
        <h3 class="text-xl font-bold mb-3 border-b pb-3">Buat Buku</h3>
        <form action="{{ route('buku.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="">Judul Buku</label>
                <input type="text" name="judul" id="" placeholder="Masukan judul buku"
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <div class="form-group">
                <label for="">Pengarang</label>
                <input type="text" name="pengarang" id="" placeholder="Masukan Pengarang"
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <div class="form-group">
                <label for="">Tahun terbit</label>
                <input type="text" name="tahun_terbit" id="" placeholder="Masukan tahun terbit"
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <div class="form-group">
                <label for="">Penerbit</label>
               <select name="penerbit_id" id="" class="w-full px-3 py-2 border border-gray-300 rounded">
                @foreach($penerbit as $p)
                <option value="{{ $p->id }}">{{ $p->nama_penerbit }}</option>
                @endforeach
               </select>
            </div>
            <div class="form-group">
                <label for="">Kategori</label>
               <select name="kategori_id" id="" class="w-full px-3 py-2 border border-gray-300 rounded">
                @foreach($allkategori as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                @endforeach
               </select>
            </div>
            <div class="form-group">
                <label for="">Gambar Sampul</label>
                <input type="file" name="file_cover" id="" class="
                w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <button type="submit" class="bg-blue-500 text-white
            px-2 py-1 rounded hover:bg-blue-600">submit</button>
        </form>
        
         
 @include('layout.footer')
        