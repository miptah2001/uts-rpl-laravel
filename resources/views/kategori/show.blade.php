@include('layout.header')
<h3 class="text-xl font-bold mb-3 border-b pb-3">Detail kategori</h3>
        
        <table class="mt-3 table-auto w-full border-collapse border border-gray-300">
            
            <tbody>
                
                 <tr>
                    <td width="150px" class="px-4 py-2">Nama kategori</td>
                    <td width="2px" class="px-4 py-2">:</td>
                    <td class="px-4 py-2">{{ $kategori->nama_kategori }}</td>
                    
                </tr>   
                
            </tbody>
        </table>
    @include('layout.footer')
        