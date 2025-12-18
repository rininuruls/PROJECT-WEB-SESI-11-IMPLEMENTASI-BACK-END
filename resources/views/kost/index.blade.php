<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kost | KostYuhu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* Warna Latar Belakang Hijau Tua */
        .bg-yuhu-dark { background-color: #0F2A1D; }
        
        /* Warna Border Halus untuk Navigasi */
        .border-yuhu-light { border-color: rgba(255, 255, 255, 0.3); }
    </style>
</head>
<body class="bg-yuhu-dark min-h-screen">

    <nav class="flex justify-between items-center px-10 py-6 border-b border-yuhu-light text-white">
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/logo-kost.png') }}" alt="Logo" class="h-10 grayscale brightness-200">
        </div>
        <div class="flex items-center gap-8 text-sm font-semibold tracking-wider">
            <a href="{{ route('dashboard') }}" class="hover:text-gray-300 opacity-70 hover:opacity-100">HOME</a>
            <a href="#" class="hover:text-gray-300 opacity-70 hover:opacity-100">ABOUT</a>
            <a href="{{ route('kost.index') }}" class="text-white border-b-2 border-white pb-1">KOST</a>
            <a href="{{ route('wishlist.index') }}" class="hover:text-red-400 border-b-2 border-transparent hover:border-red-400 pb-1 flex items-center gap-1 transition ml-4">
                <i class="fas fa-heart"></i> FAVORIT
            </a>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.kost.index') }}" class="text-red-400 border-b-2 border-red-400 pb-1 hover:text-red-300 font-bold ml-4">
                    <i class="fas fa-cogs"></i> KELOLA DATA
                </a>
            @endif
            
            <div class="ml-4 flex items-center gap-2 text-yellow-400">
                <i class="fas fa-user-circle text-xl"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>
    </nav>

    <div class="max-w-xl mx-auto mt-8 px-6">
        <form action="{{ route('kost.index') }}" method="GET" class="relative">
            <input type="text" name="search" value="{{ request('search') }}"
                class="w-full bg-white/10 border border-white/20 text-white placeholder-gray-400 rounded-lg px-4 py-3 pl-10 focus:outline-none focus:bg-white/20 transition"
                placeholder="Cari kos lagi...">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
        </form>
    </div>

    <div class="text-center py-10 text-white">
        <h1 class="text-4xl font-bold tracking-widest uppercase">PILIHAN KOST</h1>
        <p class="text-gray-400 text-sm mt-2 tracking-wide font-light">Temukan hunian nyaman sesuai keinginanmu</p>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-20">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            
           @foreach($kosts as $kost) 
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 group">
                    <div class="h-60 bg-gray-300 relative overflow-hidden">
                        @php
                            // Pastikan di sini pakai $kost->...
                            $mainImage = $kost->images->where('is_main', true)->first();
                            $imgSrc = $mainImage ? asset('storage/'.$mainImage->image_path) : 'https://placehold.co/600x400?text=No+Image';
                        @endphp
                        <img src="{{ $imgSrc }}" alt="{{ $kost->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        
                        <div class="absolute top-4 right-4">
                            <span class="bg-green-900 text-white text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider shadow-lg">
                                {{ $kost->type }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 truncate">{{ $kost->name }}</h3>
                        <p class="text-gray-500 text-sm mb-4 flex items-center">
                            <i class="fas fa-map-marker-alt text-red-500 mr-2"></i> {{ $kost->district }}, {{ $kost->city }}
                        </p>
                        
                        <div class="border-t border-gray-100 pt-4 flex justify-between items-center mt-2">
                            <div>
                                <p class="text-xs text-gray-400">Harga per bulan</p>
                                <p class="text-green-800 font-bold text-lg">{{ $kost->formatted_price }}</p>
                            </div>
                            
                            <a href="{{ route('kost.show', $kost->slug) }}" class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition shadow-md">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</body>
</html>