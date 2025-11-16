@include('layout.header')
<h3 class="text-xl font-bold mb-3 border-b pb-3">Detail penerbit</h3>
        
        <table class="mt-3 table-auto w-full border-collapse border border-gray-300">
            
            <tbody>
                
                 <tr>
                    <td width="150px" class="px-4 py-2">Nama penerbit</td>
                    <td width="2px" class="px-4 py-2">:</td>
                    <td class="px-4 py-2">{{ $penerbit->nama_penerbit }}</td>
                    
                </tr>   
                
            </tbody>
        </table>
    @include('layout.footer')
        