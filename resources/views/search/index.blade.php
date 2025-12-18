<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Kost | KostYuhu</title>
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
            <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-gray-500 hover:text-green-700">Kembali ke Home</a>
            <div class="flex items-center gap-2 text-green-800 font-bold text-sm bg-green-50 px-3 py-1 rounded-full">
                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 sticky top-24">
                    <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
                        <i class="fas fa-filter text-green-700"></i> Filter Pencarian
                    </h2>

                    <form action="{{ route('search') }}" method="GET">
                        
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kata Kunci</label>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Cari lokasi/nama..." class="w-full border rounded-lg p-2.5 text-sm focus:ring-green-500 focus:border-green-500">
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Tipe Kost</label>
                            <select name="type" class="w-full border rounded-lg p-2.5 text-sm bg-white">
                                <option value="">Semua Tipe</option>
                                <option value="putra" {{ request('type') == 'putra' ? 'selected' : '' }}>Putra</option>
                                <option value="putri" {{ request('type') == 'putri' ? 'selected' : '' }}>Putri</option>
                                <option value="campur" {{ request('type') == 'campur' ? 'selected' : '' }}>Campur</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Range Harga (Rp)</label>
                            <div class="flex gap-2 items-center">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-full border rounded-lg p-2 text-sm">
                                <span class="text-gray-400">-</span>
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-full border rounded-lg p-2 text-sm">
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Urutkan</label>
                            <select name="sort" class="w-full border rounded-lg p-2.5 text-sm bg-white">
                                <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                                <option value="termurah" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                                <option value="termahal" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-2.5 rounded-lg transition shadow-md">
                            Terapkan Filter
                        </button>
                        
                        @if(request()->has('keyword'))
                        <a href="{{ route('search') }}" class="block text-center mt-3 text-xs text-red-500 hover:underline">Reset Filter</a>
                        @endif
                    </form>
                </div>
            </div>

            <div class="lg:col-span-3">
                <div class="mb-4 flex justify-between items-center">
                    <h1 class="text-xl font-bold text-gray-800">
                        Hasil Pencarian 
                        @if(request('keyword')) <span class="text-green-700">"{{ request('keyword') }}"</span> @endif
                    </h1>
                    <span class="text-sm text-gray-500">Ditemukan {{ $kosts->total() }} kost</span>
                </div>

                @if($kosts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($kosts as $kost)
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
                            <div class="flex justify-between items-end border-t pt-3">
                                <div>
                                    <p class="text-xs text-gray-400">Harga</p>
                                    <p class="text-green-700 font-bold">{{ $kost->formatted_price }}</p>
                                </div>
                                <a href="{{ route('kost.show', $kost->slug) }}" class="text-xs bg-gray-800 text-white px-3 py-1.5 rounded hover:bg-gray-700 transition">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-8">
                    {{ $kosts->withQueryString()->links() }}
                </div>

                @else
                <div class="text-center py-20 bg-white rounded-xl border border-dashed border-gray-300">
                    <i class="fas fa-search text-4xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-bold text-gray-600">Yah, data tidak ditemukan.</h3>
                    <p class="text-gray-400 text-sm">Coba kurangi filter atau cari kata kunci lain.</p>
                </div>
                @endif
            </div>

        </div>
    </div>

</body>
</html>