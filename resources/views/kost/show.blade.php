<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            <a href="{{ route('wishlist.index') }}" class="hover:text-red-400 border-b-2 border-transparent hover:border-red-400 pb-1 flex items-center gap-1 transition ml-4">
                <i class="fas fa-heart"></i> FAVORIT
            </a>

            <div class="ml-4 flex items-center gap-2 text-yellow-400">
                <i class="fas fa-user-circle text-lg"></i>
                <span>{{ Auth::user()->name }}</span>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="max-w-7xl mx-auto px-6 py-8">
        
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm flex justify-between items-center animate-bounce-short">
                <div>
                    <p class="font-bold">Sukses</p>
                    <p>{{ session('success') }}</p>
                </div>
                <i class="fas fa-check-circle text-2xl"></i>
            </div>
        @endif

        @if(session('info'))
            <div class="bg-gray-100 border-l-4 border-gray-500 text-gray-700 p-4 mb-6 rounded shadow-sm flex justify-between items-center">
                <div>
                    <p class="font-bold">Info</p>
                    <p>{{ session('info') }}</p>
                </div>
                <i class="fas fa-info-circle text-2xl"></i>
            </div>
        @endif
        <div class="text-sm text-gray-500 mb-4">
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
                            <div class="text-xs text-green-700 font-medium">
                                {{ $kost->total_reviews }} Ulasan
                            </div>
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
                            src="http://maps.google.com/maps?q={{ $kost->latitude }},{{ $kost->longitude }}&hl=id&z=15&output=embed">
                        </iframe>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm" id="ulasan-section">
                    <h2 class="text-xl font-bold mb-6">Ulasan Penghuni</h2>

                    @auth
                        <form action="{{ route('review.store', $kost->id) }}" method="POST" class="mb-8 bg-gray-50 p-4 rounded-lg border border-gray-200">
                            @csrf
                            <h3 class="text-sm font-bold text-gray-700 mb-2">Tulis pengalamanmu</h3>
                            
                            <div class="flex items-center gap-1 mb-3">
                                <div class="flex flex-row-reverse justify-end group gap-1">
                                    <input type="radio" name="rating" id="star5" value="5" class="peer hidden" required>
                                    <label for="star5" class="cursor-pointer text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400 peer-hover:text-yellow-400 transition">
                                        <i class="fas fa-star text-2xl"></i>
                                    </label>

                                    <input type="radio" name="rating" id="star4" value="4" class="peer hidden">
                                    <label for="star4" class="cursor-pointer text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400 peer-hover:text-yellow-400 transition">
                                        <i class="fas fa-star text-2xl"></i>
                                    </label>

                                    <input type="radio" name="rating" id="star3" value="3" class="peer hidden">
                                    <label for="star3" class="cursor-pointer text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400 peer-hover:text-yellow-400 transition">
                                        <i class="fas fa-star text-2xl"></i>
                                    </label>

                                    <input type="radio" name="rating" id="star2" value="2" class="peer hidden">
                                    <label for="star2" class="cursor-pointer text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400 peer-hover:text-yellow-400 transition">
                                        <i class="fas fa-star text-2xl"></i>
                                    </label>

                                    <input type="radio" name="rating" id="star1" value="1" class="peer hidden">
                                    <label for="star1" class="cursor-pointer text-gray-300 peer-checked:text-yellow-400 hover:text-yellow-400 peer-hover:text-yellow-400 transition">
                                        <i class="fas fa-star text-2xl"></i>
                                    </label>
                                </div>
                                <span class="text-xs text-gray-400 ml-2">(Pilih Bintang)</span>
                            </div>

                            <textarea name="comment" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-green-500 focus:ring-green-500 text-sm p-3" placeholder="Bagaimana kesanmu ngekos di sini? Ceritakan fasilitas, kebersihan, dll..."></textarea>
                            
                            <div class="mt-3 text-right">
                                <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg text-sm transition shadow-md">
                                    Kirim Ulasan
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="bg-blue-50 text-blue-800 p-4 rounded-lg mb-6 text-sm flex items-center gap-2">
                            <i class="fas fa-info-circle"></i>
                            <span>Silakan <a href="{{ route('login') }}" class="font-bold underline">Login</a> untuk menulis ulasan.</span>
                        </div>
                    @endauth

                    <div class="space-y-6">
                        @forelse($kost->reviews()->latest()->get() as $review)
                        <div class="border-b border-gray-100 pb-6 last:border-0 last:pb-0">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                                        {{ substr($review->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-800 text-sm">
                                            {{ $review->user->name }}
                                            
                                            @if(Auth::id() === $review->user_id || Auth::user()->role === 'admin')
                                                <form action="{{ route('review.destroy', $review->id) }}" method="POST" class="inline-block ml-2">
                                                    @csrf
                                                    @method('DELETE')
                                                    
                                                    <button type="submit" class="btn-delete-review text-gray-400 hover:text-red-500 transition text-xs" title="Hapus Ulasan">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                            </div>
                                        <div class="text-xs text-gray-400">{{ $review->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <div class="flex text-yellow-400 text-sm">
                                    @for($i=1; $i<=5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star text-gray-300"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm pl-12 leading-relaxed">
                                "{{ $review->comment }}"
                            </p>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <i class="far fa-comment-dots text-4xl text-gray-200 mb-2"></i>
                            <p class="text-gray-400 italic">Belum ada ulasan. Jadilah yang pertama!</p>
                        </div>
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
                            // AMBIL DARI KOLOM owner_phone (Bukan User)
                            $phone = $kost->owner_phone;
                            
                            // Ubah 08 jadi 62 biar link WA jalan
                            if(substr($phone, 0, 1) == '0') {
                                $phone = '62' . substr($phone, 1);
                            }
                            
                            $waLink = "https://wa.me/{$phone}?text=Halo, saya tertarik dengan {$kost->name}";
                        @endphp
                        
                        <a href="{{ $waLink }}" target="_blank" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg text-center transition flex items-center justify-center gap-2">
                            <i class="fab fa-whatsapp text-xl"></i> Hubungi Pemilik
                        </a>

                        @auth
                            <button id="btn-wishlist" data-id="{{ $kost->id }}" class="w-full border border-gray-300 hover:bg-red-50 text-gray-700 font-semibold py-3 rounded-lg transition flex items-center justify-center gap-2 group relative overflow-hidden">
                                
                                <i id="icon-wishlist" class="{{ Auth::user()->wishlists->contains($kost->id) ? 'fas text-red-500' : 'far text-gray-400' }} fa-heart text-xl transition-transform duration-300"></i>
                                
                                <span id="text-wishlist" class="{{ Auth::user()->wishlists->contains($kost->id) ? 'text-red-500' : 'text-gray-700' }}">
                                    {{ Auth::user()->wishlists->contains($kost->id) ? 'Tersimpan di Wishlist' : 'Simpan ke Wishlist' }}
                                </span>

                            </button>
                        @else
                            <a href="{{ route('login') }}" class="w-full border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-3 rounded-lg transition flex items-center justify-center gap-2">
                                <i class="far fa-heart mr-2"></i> Simpan ke Wishlist
                            </a>
                        @endauth
                        </div>

                    <div class="mt-4 text-xs text-center text-gray-400">
                        Pastikan Anda telah membaca deskripsi sebelum menghubungi pemilik.
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div id="toast-container" class="fixed bottom-5 right-5 z-50 transition-all duration-300 transform translate-y-20 opacity-0">
        <div class="bg-gray-900 text-white px-6 py-3 rounded-lg shadow-xl flex items-center gap-3">
            <i class="fas fa-info-circle text-green-400"></i>
            <span id="toast-message" class="font-medium text-sm">Pesan notifikasi</span>
        </div>
    </div>

    <script>
        const btnWishlist = document.getElementById('btn-wishlist');
        const iconWishlist = document.getElementById('icon-wishlist');
        const textWishlist = document.getElementById('text-wishlist');
        const toastContainer = document.getElementById('toast-container');
        const toastMessage = document.getElementById('toast-message');

        if(btnWishlist) {
            btnWishlist.addEventListener('click', function() {
                const kostId = this.getAttribute('data-id');
                
                // Efek loading sementara (opsional)
                btnWishlist.classList.add('opacity-75', 'cursor-not-allowed');

                // Kirim Request ke Server (Tanpa Reload)
                fetch('/wishlist/' + kostId, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Update Tampilan Berdasarkan Respon Server
                    if (data.status === 'added') {
                        // Ubah jadi Merah Solid
                        iconWishlist.classList.remove('far', 'text-gray-400');
                        iconWishlist.classList.add('fas', 'text-red-500', 'scale-125'); // Efek membesar dikit
                        textWishlist.classList.add('text-red-500');
                        textWishlist.innerText = 'Tersimpan di Wishlist';
                        setTimeout(() => iconWishlist.classList.remove('scale-125'), 200); // Kembalikan ukuran
                    } else {
                        // Ubah jadi Abu Outline
                        iconWishlist.classList.remove('fas', 'text-red-500');
                        iconWishlist.classList.add('far', 'text-gray-400');
                        textWishlist.classList.remove('text-red-500');
                        textWishlist.innerText = 'Simpan ke Wishlist';
                    }

                    // Tampilkan Notifikasi Toast
                    showToast(data.message);

                    // Hapus efek loading
                    btnWishlist.classList.remove('opacity-75', 'cursor-not-allowed');
                })
                .catch(error => console.error('Error:', error));
            });
        }

        // Fungsi Menampilkan Toast Melayang
        function showToast(message) {
            toastMessage.innerText = message;
            toastContainer.classList.remove('translate-y-20', 'opacity-0');
            
            // Hilangkan otomatis setelah 3 detik
            setTimeout(() => {
                toastContainer.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Tangkap semua tombol yang punya class 'btn-delete-review'
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.btn-delete-review');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault(); // Cegah form submit langsung
                    
                    const form = this.closest('form'); // Ambil form pembungkusnya

                    // Tampilkan Pop-up SweetAlert
                    Swal.fire({
                        title: 'Hapus Ulasan?',
                        text: "Ulasan yang dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#15803d', // Warna Hijau (sesuai tema KostYuhu)
                        cancelButtonColor: '#d33',     // Warna Merah
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true // Tombol batal di kiri, hapus di kanan
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Kalau user klik Ya, baru submit form secara manual
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>