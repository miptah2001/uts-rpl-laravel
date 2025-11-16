<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>layout test</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" 
    rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        {{-- sidebar --}}
        <aside class="w-64 bg-gray-800 text-white flex flex-col">
            <div class="p-4 text-center text-lg font-bold bg-gray-900">Panel admin</div>
            <nav class="flex-1">
                <ul class="space-y-2 p-4">
                    <li>
                        <a href="{{ route('dasboard') }}" class="flex items-center p-2 rounded 
                        hover:bg-gray-700">
                            <span class="material-icons">dashboard</span>
                            <span class="ml-3">Dasboard</span></a>
                    </li>
                    <li>
                        <a href="{{ route('kategori.index') }}" class="flex items-center p-2 rounded 
                        hover:bg-gray-700">
                            <span class="material-icons">folder</span>
                            <span class="ml-3">Kategori</span></a>
                    </li>
                    <li>
                        <a href="{{ route('penerbit.index') }}" class="flex items-center p-2 rounded 
                        hover:bg-gray-700">
                            <span class="material-icons">newspaper</span>
                            <span class="ml-3">Penerbit</span></a>
                    </li>
                    <li>
                        <a href="{{ route('buku.index') }}" class="flex items-center p-2 rounded 
                        hover:bg-gray-700">
                            <span class="material-icons">menu_book</span>
                            <span class="ml-3">Buku</span></a>
                    </li>
                </ul>
            </nav>
            
                @if (Auth::Check())
        <div class="p-4 text-center">
        
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <button type="submit" class="w-full bg-red-600 text-white py-2 rounded">Logout</button>
        </form>
        </div>
        @endif
         
        </aside>
        {{-- konten header --}}
        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow flex items-center justify-between p-4">
                <h1 class="text-xl font-bold">Dasboard</h1>
                <div class="flex items-center space-x-4">
                    <div class="relative group">
                        <button class="flex items-center focus:outline-none">
                            <img src="https://via.placeholder.com/40" alt="Profil" 
                            class="w-10 h-10 rounded-full">
                            <span class="ml-2 text-gray-700 font-medium">{{ Auth::user()->name }}</span>
                        </button>
                        {{-- drop down --}}
                        <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded
                        shadow-lg hidden group-hover:block">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit
                            Profil</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit
                            Setting</a>

                        </div>
                    </div>
                </div>
            </header>
            {{-- main kontent --}}
            <main class="flex-1 p-6">
                <div class="bg-white rounded shadow p-4">
                    <h2 class="text-xl font-bold">Selamat Datang{{ Auth::user()->name }}</h2>
                    <p class="font-medium">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Necessitatibus alias 
                    aliquam sequi ut, consectetur perspiciatis voluptatum, sapiente libero non
                     voluptas quis id, reiciendis error quo qui a accusantium sint accusamus.</p>
                </div>

            </main>
        </div>
    </div>
    
</body>
</html>