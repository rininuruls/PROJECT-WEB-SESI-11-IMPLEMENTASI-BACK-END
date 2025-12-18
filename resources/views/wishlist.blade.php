<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit Saya | KostYuhu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }</style>
</head>
<body class="text-gray-800">

    <nav class="bg-white shadow-sm px-8 py-4 flex justify-between items-center sticky top-0 z-50">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/logo-kost.png') }}" alt="Logo" class="h-8">
        </a>
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-gray-500 hover:text-green-700">Home</a>
            <div class="flex items-center gap-2 text-green-800 font-bold text-sm bg-green-50 px-3 py-1 rounded-full">
                <i class="fas fa-heart text-red-500"></i> Favorit Saya
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-10">
        <h1 class="text-2xl font-bold mb-2">Kosan Favorit Saya ❤️</h1>
        <p class="text-gray-500 mb-8">Daftar kosan yang telah Anda simpan.</p>

        @if($wishlists->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($wishlists as $kost)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition group">
                <div class="h-48 bg-gray-200 relative overflow-hidden">
                    @php
                        $mainImage = $kost->images->where('is_main', true)->first();
                        $imgSrc = $mainImage ? asset('storage/'.$mainImage->image_path) : 'https://placehold.co/600x400';
                    @endphp
                    <img src="{{ $imgSrc }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <span class="absolute top-2 right-2 bg-white/90 text-xs font-bold px-2 py-1 rounded shadow uppercase">
                        {{ $kost->type }}
                    </span>
                </div>
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-bold text-gray-800 truncate">{{ $kost->name }}</h3>
                        <div class="flex items-center text-xs text-yellow-500 font-bold gap-1">
                            <i class="fas fa-star"></i> {{ $kost->average_rating ?? '0' }}
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mb-3 flex items-center gap-1">
                        <i class="fas fa-map-marker-alt"></i> {{ $kost->district }}, {{ $kost->city }}
                    </p>
                    <div class="flex justify-between items-center border-t pt-3">
                        <div>
                            <p class="text-green-700 font-bold">{{ $kost->formatted_price }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('kost.show', $kost->slug) }}" class="text-xs bg-gray-800 text-white px-3 py-1.5 rounded hover:bg-gray-700 transition">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-20 bg-white rounded-xl border border-dashed border-gray-300">
            <i class="far fa-heart text-4xl text-gray-300 mb-4"></i>
            <h3 class="text-lg font-bold text-gray-600">Belum ada favorit.</h3>
            <p class="text-gray-400 text-sm mb-6">Yuk cari kosan idamanmu dan simpan di sini!</p>
            <a href="{{ route('dashboard') }}" class="bg-green-700 text-white px-6 py-2 rounded-full font-bold hover:bg-green-800 transition">
                Cari Kos Sekarang
            </a>
        </div>
        @endif
    </div>

</body>
</html>