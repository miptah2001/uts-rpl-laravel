@include('layout.header')

{{-- statistik data --}}
<section class="container mx-auto mb-8">
   
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
     {{-- jml kategori --}}
    <div class="bg-green-200 shadow rounded p-6 text-certer border border-blue-500">
        <h2 class="text-xl font-bold text-gray-800">Total Kategori</h2>
        <p class="text-4xl font-extrabold text-blue-800">{{ $data['jmlKategori'] }}</p>
    </div>

    {{-- jml penerbit --}}


    <div class="bg-red-200 shadow rounded p-6 text-certer border border-blue-500">
        <h2 class="text-xl font-bold text-gray-800">Total Penerbit</h2>
        <p class="text-4xl font-extrabold text-blue-800">{{ $data['jmlPenerbit'] }}</p>
    </div>


    {{-- jml Buku--}}


    <div class="bg-blue-300 shadow rounded p-6 text-certer border border-blue-500">
        <h2 class="text-xl font-bold text-gray-800">Total Buku</h2>
        <p class="text-4xl font-extrabold text-blue-800">{{ $data['jmlSemuaBuku'] }}</p>
    </div>


    {{-- jml Anggota --}}


    <div class="bg-yellow-300 shadow rounded p-6 text-certer border border-blue-500">
        <h2 class="text-xl font-bold text-gray-800">Total Anggota</h2>
        <p class="text-4xl font-extrabold text-blue-800">{{ $data['jmlAnggota'] }}</p>
    </div>
</div>
</section>
<section class="container mx-auto mb-8">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Buku per kategori</h2>
<canvas id="grafikBukuKategori" width="400" height="100"></canvas>
</section>
<h2 class="text-xl font-bold">Selamat datang {{ Auth::user()->name ?? Auth::user()->email }}</h2>
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. 
    Recusandae autem earum consequuntur enim nemo 
vero ex quas sint ducimus libero, impedit, natus sapiente? Officia dolores nesciunt alias atque adipisci illo.</p>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('grafikBukuKategori');
        
        // Pastikan data dari controller tersedia
        const namaKategori = @json($namaKategori ?? []);
        const jumlahBukuPerKategori = @json($jumlahBukuPerKategori ?? []);

        // Warna untuk chart
        const backgroundColors = [
            '#1abc9c', '#f1c40f', '#8e44ad', '#e74c3c', '#3498db',
            '#2ecc71', '#9b59b6', '#34495e', '#f39c12', '#d35400'
        ];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: namaKategori,
                datasets: [{
                    label: 'Jumlah Buku',
                    data: jumlahBukuPerKategori,
                    backgroundColor: backgroundColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    });
</script>


@include('layout.footer')