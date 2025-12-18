<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kost | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-100 text-gray-800">

    <div class="max-w-4xl mx-auto px-6 py-10">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Edit Data Kost</h1>
            <a href="{{ route('admin.kost.index') }}" class="text-gray-500 hover:text-gray-700">Kembali</a>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-md">
            
            <form action="{{ route('admin.kost.update', $kost->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    
                    <div class="col-span-2">
                        <label class="block text-sm font-bold mb-2">Nama Kost</label>
                        <input type="text" name="name" value="{{ old('name', $kost->name) }}" class="w-full border p-3 rounded-lg" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $kost->price) }}" class="w-full border p-3 rounded-lg" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nomor WA Pemilik</label>
                        <input type="text" name="owner_phone" value="{{ old('owner_phone', $kost->owner_phone) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">Tipe Kost</label>
                        <select name="type" class="w-full border p-3 rounded-lg">
                            <option value="putra" {{ $kost->type == 'putra' ? 'selected' : '' }}>Putra</option>
                            <option value="putri" {{ $kost->type == 'putri' ? 'selected' : '' }}>Putri</option>
                            <option value="campur" {{ $kost->type == 'campur' ? 'selected' : '' }}>Campur</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">Kota</label>
                        <input type="text" name="city" value="{{ old('city', $kost->city) }}" class="w-full border p-3 rounded-lg" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Kecamatan</label>
                        <input type="text" name="district" value="{{ old('district', $kost->district) }}" class="w-full border p-3 rounded-lg" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold mb-2">Total Kamar</label>
                        <input type="number" name="total_rooms" value="{{ old('total_rooms', $kost->total_rooms) }}" class="w-full border p-3 rounded-lg" required>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-bold mb-2">Alamat Lengkap</label>
                        <textarea name="address" rows="2" class="w-full border p-3 rounded-lg" required>{{ old('address', $kost->address) }}</textarea>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-bold mb-2">Deskripsi</label>
                        <textarea name="description" rows="4" class="w-full border p-3 rounded-lg" required>{{ old('description', $kost->description) }}</textarea>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-bold mb-3">Fasilitas</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @foreach($facilities as $facility)
                            <label class="flex items-center space-x-2 bg-gray-50 p-2 rounded border cursor-pointer">
                                <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" 
                                    {{ $kost->facilities->contains($facility->id) ? 'checked' : '' }}
                                    class="rounded text-green-600">
                                <span class="text-sm">{{ $facility->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-span-2 border-t pt-4">
                        <label class="block text-sm font-bold mb-2">Tambah Foto Baru (Opsional)</label>
                        <input type="file" name="images[]" multiple class="w-full border p-3 rounded-lg bg-gray-50">
                        <p class="text-xs text-gray-500 mt-1">Foto lama tidak akan terhapus. Foto baru akan ditambahkan.</p>
                    </div>

                </div>

                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3 rounded-lg transition shadow-lg">
                    UPDATE DATA
                </button>
            </form>
        </div>
    </div>
</body>
</html> 