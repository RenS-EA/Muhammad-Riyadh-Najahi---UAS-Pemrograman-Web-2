<x-app-layout>
    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <h2 class="text-2xl font-bold mb-4">Tambah Buku</h2>
            <form action="{{ route('books.store') }}" method="POST">
                @csrf
                <label class="block font-semibold">Judul Buku</label>
                <input type="text" name="title" required class="w-full mb-4 border-gray-300 rounded">
                <label class="block font-semibold">Nama Penulis</label>
                <input type="text" name="author" required class="w-full mb-4 border-gray-300 rounded">
                <label class="block font-semibold">Tahun Terbit</label>
                <input type="number" name="published_year" required class="w-full mb-4 border-gray-300 rounded">
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>