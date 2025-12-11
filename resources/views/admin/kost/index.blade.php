<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kost | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }</style>
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-white shadow-sm px-8 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo-kost.png') }}" alt="Logo" class="h-8">
            <span class="font-bold text-green-800 tracking-wide">PANEL ADMIN</span>
        </div>
        <div class="flex gap-4 text-sm font-semibold">
            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-green-700">Lihat Website</a>
            <div class="text-green-800">{{ Auth::user()->name }}</div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-10">
        
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Data Kost</h1>
            <a href="{{ route('admin.kost.create') }}" class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-lg text-sm font-medium shadow transition">
                <i class="fas fa-plus mr-2"></i> Tambah Kost Baru
            </a>
        </div>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Nama Kost</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Tipe</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Kamar</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($kosts as $kost)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">{{ $kost->name }}</div>
                            <div class="text-xs text-gray-400">{{ $kost->district }}, {{ $kost->city }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($kost->type == 'putra')
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded font-bold">Putra</span>
                            @elseif($kost->type == 'putri')
                                <span class="bg-pink-100 text-pink-800 text-xs px-2 py-1 rounded font-bold">Putri</span>
                            @else
                                <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded font-bold">Campur</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-600">
                            {{ $kost->formatted_price }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="{{ $kost->available_rooms > 0 ? 'text-green-600' : 'text-red-500' }} font-bold">
                                {{ $kost->available_rooms }}
                            </span> 
                            <span class="text-gray-400">/ {{ $kost->total_rooms }}</span>
                        </td>
                        
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                
                                <a href="{{ route('admin.kost.edit', $kost->id) }}" class="bg-yellow-100 text-yellow-600 w-8 h-8 flex items-center justify-center rounded hover:bg-yellow-200 transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.kost.destroy', $kost->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kost ini?');">
                                    @csrf
                                    @method('DELETE') <button type="submit" class="bg-red-100 text-red-600 w-8 h-8 flex items-center justify-center rounded hover:bg-red-200 transition" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="px-6 py-4 border-t">
                {{ $kosts->links() }}
            </div>
        </div>
    </div>

</body>
</html>