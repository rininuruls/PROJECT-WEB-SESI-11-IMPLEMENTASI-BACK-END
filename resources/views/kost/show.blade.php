<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $kost->name }} | KostYuhu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
        .bg-yuhu-dark { background-color: #0F2A1D; }
    </style>
</head>
<body class="text-gray-800">

    <nav class="bg-yuhu-dark text-white px-10 py-4 flex justify-between items-center shadow-md sticky top-0 z-50">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/logo-kost.png') }}" alt="Logo" class="h-8 grayscale brightness-200">
        </a>
        <div class="flex items-center gap-6 text-sm font-semibold">
            <a href="{{ route('dashboard') }}" class="hover:text-gray-300">HOME</a>
            <a href="{{ route('kost.index') }}" class="hover:text-gray-300">KOST</a>
            <div class="ml-4 flex items-center gap-2 text-yellow-400">
                <i class="fas fa-user-circle text-lg"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        
        <div class="text-sm text-gray-500 mb-4">
            <a href="{{ route('dashboard') }}" class="hover:underline">Home</a> / 
            <a href="{{ route('kost.index') }}" class="hover:underline">Kost</a> / 
            <span class="text-gray-800 font-semibold">{{ $kost->name }}</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 h-96 mb-8 rounded-xl overflow-hidden shadow-lg">
            <div class="md:col-span-2 h-full bg-gray-300 relative">
                @php 
                    $mainImage = $kost->images->where('is_main', true)->first();
                    $imgSrc = $mainImage ? asset('storage/'.$mainImage->image_path) : 'https://placehold.co/800x600';
                @endphp
                <img src="{{ $imgSrc }}" class="w-full h-full object-cover">
                <span class="absolute top-4 left-4 bg-black/60 text-white px-3 py-1 rounded text-sm">
                    <i class="fas fa-camera mr-1"></i> {{ $kost->images->count() }} Foto
                </span>
            </div>
            
            <div class="hidden md:flex flex-col gap-4 h-full">
                @foreach($kost->images->where('is_main', false)->take(2) as $img)
                <div class="h-1/2 bg-gray-200 relative">
                    <img src="{{ asset('storage/'.$img->image_path) }}" class="w-full h-full object-cover">
                </div>
                @endforeach
                @if($kost->images->where('is_main', false)->count() == 0)
                     <div class="h-full bg-gray-200 flex items-center justify-center text-gray-400">Foto Lainnya</div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            
            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">{{ $kost->name }}</h1>
                            <p class="text-gray-500 mt-1 flex items-center gap-1">
                                <i class="fas fa-map-marker-alt text-red-500"></i> 
                                {{ $kost->address }}, {{ $kost->district }}, {{ $kost->city }}
                            </p>
                        </div>
                        <div class="text-center bg-green-50 px-4 py-2 rounded-lg border border-green-100">
                            <div class="text-yellow-500 text-lg font-bold">
                                <i class="fas fa-star"></i> {{ $kost->average_rating }}
                            </div>
                            <div class="text-xs text-green-700 font-medium">Rating</div>
                        </div>
                    </div>

                    <div class="flex gap-2 mt-4">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold uppercase">{{ $kost->type }}</span>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-bold uppercase">{{ $kost->status }}</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <h2 class="text-xl font-bold mb-4">Fasilitas Kost</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($kost->facilities as $facility)
                        <div class="flex items-center gap-3 text-gray-600">
                            <i class="fas fa-check-circle text-green-600"></i>
                            <span class="text-sm">{{ $facility->name }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <h2 class="text-xl font-bold mb-4">Deskripsi Kost</h2>
                    <p class="text-gray-600 leading-relaxed whitespace-pre-line">
                        {{ $kost->description }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <h2 class="text-xl font-bold mb-4">Lokasi</h2>
                    <div class="w-full h-64 bg-gray-200 rounded-lg overflow-hidden">
                        <iframe 
                            width="100%" 
                            height="100%" 
                            frameborder="0" 
                            scrolling="no" 
                            marginheight="0" 
                            marginwidth="0" 
                            src="https://maps.google.com/maps?q={{ $kost->latitude }},{{ $kost->longitude }}&hl=id&z=15&amp;output=embed">
                        </iframe>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <h2 class="text-xl font-bold mb-4">Ulasan Penghuni</h2>
                    <div class="space-y-4">
                        @forelse($kost->reviews as $review)
                        <div class="border-b pb-4 last:border-0">
                            <div class="flex items-center justify-between mb-2">
                                <div class="font-bold text-gray-800">{{ $review->user->name }}</div>
                                <div class="text-yellow-400 text-sm">
                                    @for($i=0; $i<$review->rating; $i++) <i class="fas fa-star"></i> @endfor
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm">"{{ $review->comment }}"</p>
                        </div>
                        @empty
                        <p class="text-gray-400 italic">Belum ada ulasan.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-lg sticky top-24 border border-gray-100">
                    <p class="text-gray-500 text-sm mb-1">Mulai dari</p>
                    <h3 class="text-3xl font-bold text-green-700 mb-4">{{ $kost->formatted_price }} <span class="text-sm text-gray-400 font-normal">/ bulan</span></h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Sisa Kamar</span>
                            <span class="font-bold text-red-500">{{ $kost->available_rooms }} Kamar</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Update Terakhir</span>
                            <span class="font-bold text-gray-800">{{ $kost->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3">
                        @php
                            // Format nomor HP ke format WA (62...)
                            $phone = $kost->user->phone ?? '6281234567890';
                            if(substr($phone, 0, 1) == '0') $phone = '62' . substr($phone, 1);
                            $waLink = "https://wa.me/{$phone}?text=Halo, saya tertarik dengan kost {$kost->name}";
                        @endphp
                        
                        <a href="{{ $waLink }}" target="_blank" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg text-center transition flex items-center justify-center gap-2">
                            <i class="fab fa-whatsapp text-xl"></i> Hubungi Pemilik
                        </a>

                        <button class="w-full border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-3 rounded-lg transition">
                            <i class="far fa-heart mr-2"></i> Simpan ke Wishlist
                        </button>
                    </div>

                    <div class="mt-4 text-xs text-center text-gray-400">
                        Pastikan Anda telah membaca deskripsi sebelum menghubungi pemilik.
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>