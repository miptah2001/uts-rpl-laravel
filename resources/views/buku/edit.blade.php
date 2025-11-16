@include('layout.header')
        <h3 class="text-xl font-bold mb-3 border-b pb-3">Edit Buku</h3>
        <form action="{{ route('buku.update', $buku->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="">Judul Buku</label>
                <input type="text" name="judul" id="" value="{{ $buku->judul }}"
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <div class="form-group">
                <label for="">Pengarang</label>
                <input type="text" name="pengarang" id="" value="{{ $buku->pengarang }}"
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <div class="form-group">
                <label for="">Tahun terbit</label>
                <input type="text" name="tahun_terbit" id="" value="{{ $buku->tahun_terbit }}"
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <div class="form-group">
                <label for="">Penerbit</label>
               <select name="penerbit_id" id="" 
               class="w-full px-3 py-2 border border-gray-300 rounded">
                @foreach($penerbit as $p)
                <option value="{{ $p->id }}" {{ ($p->id == $buku->penerbit_id) ? '':'' }}>{{ $p->nama_penerbit }}</option>
                @endforeach
               </select>
            </div>
            <div class="form-group">
                <label for="">Kategori</label>
               <select name="kategori_id" id=""
               class="w-full px-3 py-2 border border-gray-300 rounded">
                @foreach($kategori as $k)
                <option value="{{ $k->id }}" {{ ($k->id == $buku->kategori_id) ? '':'' }}>{{ $p->nama_kategori }}</option>
                @endforeach
               </select>
            </div>
            <div class="form-group">
                <label for="">Gambar Sampul</label>
                @if($buku->cover)
                    <img src="{{ assets('storage/'. $buku->cover) }}" alt="Cover Lama" width="92">
                @endif
                <input type="file" name="file_cover" id="" 
                class="w-full px-3 py-2 border border-gray-300 rounded">
            </div>
            <input type="hidden" name="cover_lama" value="{{ $buku->cover }}" 
            w-full px-3 py-2 border border-gray-300 roundedclass="">
            <button type="submit" class="bg-blue-500 text-white
            px-2 py-1 rounded hover:bg-blue-600">Update</button>
        </form>
        
         
 @include('layout.footer')
        