
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-3xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Tambah Produk</h1>
            <p class="text-gray-500 mt-2">Masukkan informasi produk baru.</p>
        </div>

        <div class="bg-white rounded-xl shadow p-8">

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Nama Produk
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Masukkan nama produk">

                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea name="description" rows="4"
                        class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="Masukkan deskripsi produk">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block font-medium text-gray-700 mb-2">
                            Harga
                        </label>
                        <input type="number" name="price" value="{{ old('price') }}"
                            min="0" step="0.01"
                            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Contoh: 7500000">

                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-2">
                            Stok
                        </label>
                        <input type="number" name="stock" value="{{ old('stock', 0) }}"
                            min="0"
                            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                            placeholder="Masukkan stok">

                        @error('stock')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <a href="{{ route('products.index') }}"
                        class="px-5 py-3 border rounded-lg text-gray-600 hover:bg-gray-100">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan Produk
                    </button>
                </div>

            </form>

        </div>
    </div>

</body>
</html>
