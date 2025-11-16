@include('layout.header')

<div class="flex items-center justify-between">
<h3 class="text-xl font-bold mb-3 border-b pb-3">Detail Anggota</h3>
 <a href="{{ route('anggota.index') }}" class="bg-gray-500 text-white
    px-2 py-1 rounded hover:bg-gray-600">kembali</a>
     </div>
        <table class="mt-3 table-auto w-full border-collapse border border-gray-300">
            
            <tbody>
                
                 <tr>
                    <td width="150px" class="px-4 py-2">Nama Anggota</td>
                    <td width="2px" class="px-4 py-2">:</td>
                    <td class="px-4 py-2">{{ $anggota->nama_anggota }}</td>
                    
                </tr>   
                <tr>
                    <td class="px-4 py-2">Alamat</td>
                    <td class="px-4 py-2">:</td>
                    <td class="px-4 py-2">{{ $anggota->alamat }}</td>
                    
                </tr>   
                <tr>
                    <td class="px-4 py-2">No Telpon</td>
                    <td class="px-4 py-2">:</td>
                    <td class="px-4 py-2">{{ $anggota->no_telpon }}</td>
                    
                </tr>   
                
            </tbody>
        </table>
    @include('layout.footer')
        