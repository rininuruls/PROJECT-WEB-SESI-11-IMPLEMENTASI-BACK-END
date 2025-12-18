<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | KostYuhu</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
        
        /* Font khusus untuk tulisan "Kost Yuhu" */
        .font-script { font-family: 'Great Vibes', cursive; }

        /* HERO SECTION (Background Gelap) */
        .hero-section {
            position: relative;
            /* Pastikan ada file home-bg.png di folder public/images/ */
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url("{{ asset('images/home-bg.jpeg') }}");
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            height: 550px; /* Tinggi banner */
            display: flex;
            align-items: center;
            padding-left: 8%; /* Jarak tulisan dari kiri */
        }

        /* INFO BAR HIJAU DI BAWAH HERO */
        .hero-footer {
            background-color: #0F2A1D; /* Warna hijau tua sesuai desain */
            color: white;
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <nav class="absolute top-0 left-0 w-full z-20 flex justify-between items-center px-10 py-8 text-white">
        <div class="flex items-center">
            <img src="{{ asset('images/logo-kost.png') }}" alt="Logo" class="h-12"> 
            <span class="ml-2 font-bold text-lg hidden">KOSTYUHU</span>
        </div>

        <div class="flex items-center gap-8 text-sm font-semibold tracking-wider">
            <a href="{{ route('dashboard') }}" class="hover:text-gray-300 border-b-2 border-transparent hover:border-white pb-1">HOME</a>
            <a href="#" class="hover:text-gray-300 border-b-2 border-transparent hover:border-white pb-1">ABOUT</a>
            <a href="{{ route('kost.index') }}" class="hover:text-gray-300 border-b-2 border-transparent hover:border-white pb-1">KOST</a>
            
            <a href="{{ route('wishlist.index') }}" class="hover:text-red-400 border-b-2 border-transparent hover:border-red-400 pb-1 flex items-center gap-1 transition">
                <i class="fas fa-heart"></i> FAVORIT
            </a>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.kost.index') }}" class="text-red-400 border-b-2 border-red-400 pb-1 hover:text-red-300 font-bold ml-4">
                    <i class="fas fa-cogs"></i> KELOLA DATA
                </a>
            @endif
            
            <div class="ml-6 relative group">
            <button class="flex items-center gap-2 text-yellow-400 hover:text-yellow-300 focus:outline-none transition">
                <i class="fas fa-user-circle text-xl"></i>
                <span class="font-bold">{{ Auth::user()->name }}</span>
                <i class="fas fa-chevron-down text-xs ml-1"></i>
            </button>

            <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 hidden group-hover:block border border-gray-100 z-50">
                
                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-green-700 transition">
                    <i class="fas fa-user-cog mr-2"></i> Edit Profil
                </a>

                <a href="{{ route('wishlist.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 hover:text-red-600 transition">
                    <i class="fas fa-heart mr-2 text-red-500"></i> Favorit Saya
                </a>

                <hr class="my-1 border-gray-100">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        </div>
    </nav>

    <header class="hero-section relative flex items-center justify-center">
        <div class="absolute inset-0 bg-black/30"></div>

        <div class="text-white z-10 w-full px-4 text-center">
            <h1 class="font-script text-7xl md:text-9xl mb-4 drop-shadow-2xl animate-fade-in-up">
                Kost Yuhu
            </h1>
            <p class="text-lg md:text-xl tracking-[6px] uppercase font-light drop-shadow-lg mb-12 opacity-90">
                Tenang, Aman Dan Nyaman
            </p>

            <div class="w-full max-w-2xl mx-auto transform transition-all hover:scale-[1.02] duration-300">
                <form action="{{ route('search') }}" method="GET" class="relative flex items-center group">
                    
                    <div class="absolute inset-y-0 left-0 flex items-center pl-6 pointer-events-none z-10">
                        <i class="fas fa-search text-gray-400 text-xl group-focus-within:text-green-600 transition"></i>
                    </div>
                     
                    <input type="text" 
                           name="keyword" 
                           class="block w-full p-3 pl-16 pr-40 text-gray-900 text-lg rounded-full bg-white/95 backdrop-blur-sm shadow-2xl border-2 border-transparent focus:border-green-500 focus:ring-4 focus:ring-green-500/20 focus:outline-none transition-all placeholder-gray-400" 
                           placeholder="Cari lokasi, nama kos, atau kecamatan..." 
                           autocomplete="off">
                    
                    <button type="submit" class="absolute right-3 top-1 bottom-1 bg-green-800 hover:bg-green-900 text-white font-bold rounded-full px-8 transition-all duration-300 shadow-lg hover:shadow-green-900/50 flex items-center gap-2">
                        <span>Cari</span>
                        <i class="fas fa-arrow-right text-sm"></i>
                    </button>

                </form>
            </div>

        </div>
    </header>

    <div class="hero-footer">
        <div class="flex flex-col">
            <h3 class="text-gray-400 text-xs mb-3 tracking-[3px] font-light">KONTAK INFO</h3>
            <div class="flex flex-col gap-2 text-sm font-light">
                <div class="flex items-center gap-3">
                    <i class="fas fa-phone-alt text-gray-300"></i> 
                    <span>+62 898 7543 890</span>
                </div>
                <div class="flex items-center gap-3">
                    <i class="fas fa-envelope text-gray-300"></i> 
                    <span>yuhukost@gmail.com</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col items-end gap-2 text-sm">
            <div class="flex items-center gap-3">
                <i class="fab fa-facebook text-blue-500 text-xl bg-white rounded-full p-1 h-8 w-8 flex items-center justify-center"></i> 
                <span>yuhukost</span>
            </div>
            <div class="flex items-center gap-3">
                <i class="fab fa-instagram text-pink-600 text-xl bg-white rounded-full p-1 h-8 w-8 flex items-center justify-center"></i> 
                <span>yuhukost</span>
            </div>
            <div class="flex items-center gap-3">
                <i class="fab fa-tiktok text-black text-xl bg-white rounded-full p-1 h-8 w-8 flex items-center justify-center"></i> 
                <span>yuhukost</span>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-16">
        <h2 class="text-3xl font-bold text-gray-800 mb-10 border-l-4 border-green-900 pl-4">Rekomendasi Kos</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($boardingHouses as $kos)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 group">
                <div class="h-60 bg-gray-300 relative overflow-hidden">
                    @php
                        $mainImage = $kos->images->where('is_main', true)->first();
                        $imgSrc = $mainImage ? asset('storage/'.$mainImage->image_path) : 'https://placehold.co/600x400?text=No+Image';
                    @endphp
                    <img src="{{ $imgSrc }}" alt="{{ $kos->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    
                    <div class="absolute top-4 right-4">
                        <span class="bg-green-900 text-white text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider shadow-lg">
                            {{ $kos->type }}
                        </span>
                    </div>
                </div>

                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2 truncate">{{ $kos->name }}</h3>
                    <p class="text-gray-500 text-sm mb-4 flex items-center">
                        <i class="fas fa-map-marker-alt text-red-500 mr-2"></i> {{ $kos->district }}, {{ $kos->city }}
                    </p>
                    
                    <div class="border-t border-gray-100 pt-4 flex justify-between items-center mt-2">
                        <div>
                            <p class="text-xs text-gray-400">Harga per bulan</p>
                            <p class="text-green-800 font-bold text-lg">{{ $kos->formatted_price }}</p>
                        </div>
                        
                        <a href="{{ route('kost.show', $kos->slug) }}" class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition shadow-md">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <footer class="bg-black text-white text-center py-6 text-sm tracking-wide">
        &copy; 2025 All Rights Reserved. Design by Kost Yuhu
    </footer>

</body>
</html>