<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kost Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-gray-100 text-gray-800">

    <div class="max-w-4xl mx-auto px-6 py-10">
        
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Tambah Data Kost</h1>
            <a href="{{ route('admin.kost.index') }}" class="text-gray-500 hover:text-gray-700">Kembali</a>
        </div>

        <div class="bg-white p-8 rounded-xl shadow-md">
            
            <form action="{{ route('admin.kost.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    
                    <div class="col-span-2">
                        <label class="block text-sm font-bold mb-2">Nama Kost</label>
                        <input type="text" name="name" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" placeholder="Contoh: Kost Melati Indah" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">Harga per Bulan (Rp)</label>
                        <input type="number" name="price" class="w-full border p-3 rounded-lg" placeholder="1500000" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nomor WA Pemilik</label>
                        <input type="text" name="owner_phone" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Contoh: 081234567890" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">Tipe Kost</label>
                        <select name="type" class="w-full border p-3 rounded-lg bg-white" required>
                            <option value="putra">Putra</option>
                            <option value="putri">Putri</option>
                            <option value="campur">Campur</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">Kota</label>
                        <input type="text" name="city" class="w-full border p-3 rounded-lg" placeholder="Contoh: Jakarta Selatan" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-2">Kecamatan</label>
                        <input type="text" name="district" class="w-full border p-3 rounded-lg" placeholder="Contoh: Tebet" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold mb-2">Total Kamar</label>
                        <input type="number" name="total_rooms" class="w-full border p-3 rounded-lg" placeholder="10" required>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-bold mb-2">Alamat Lengkap</label>
                        <textarea name="address" rows="2" class="w-full border p-3 rounded-lg" placeholder="Jl. Mawar No. 12..." required></textarea>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-bold mb-2">Deskripsi Lengkap</label>
                        <textarea name="description" rows="4" class="w-full border p-3 rounded-lg" placeholder="Jelaskan keunggulan kos ini..." required></textarea>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-bold mb-3">Fasilitas Tersedia</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @foreach($facilities as $facility)
                            <label class="flex items-center space-x-2 bg-gray-50 p-2 rounded border cursor-pointer hover:bg-green-50">
                                <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" class="rounded text-green-600 focus:ring-green-500">
                                <span class="text-sm">{{ $facility->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm font-bold mb-2">Foto Kost (Bisa pilih banyak)</label>
                        <input type="file" name="images[]" multiple class="w-full border p-3 rounded-lg bg-gray-50" accept="image/*" required>
                        <p class="text-xs text-gray-500 mt-1">*Foto pertama akan menjadi foto utama.</p>
                    </div>

                </div>

                <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-3 rounded-lg transition shadow-lg">
                    SIMPAN DATA KOST
                </button>

            </form>
        </div>
    </div>

</body>
</html>