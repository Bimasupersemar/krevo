<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Produk</h1>

        <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Nama Produk</label>
                <input type="text" name="nama" value="{{ $produk->nama }}" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border p-2 rounded">{{ $produk->deskripsi }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block mb-1 font-semibold">Gambar (kosongkan jika tidak diubah)</label>
                <input type="file" name="gambar" class="w-full border p-2 rounded">
                <p class="text-sm text-gray-500 mt-1">Gambar sekarang: {{ $produk->gambar }}</p>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Simpan Perubahan
            </button>
        </form>
    </div>
</body>
</html>
