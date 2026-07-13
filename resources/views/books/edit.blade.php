<x-app-layout>
    <div class="py-12 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <h2 class="text-2xl font-bold mb-4">Edit Buku</h2>
            <form action="{{ route('books.update', $book->id) }}" method="POST">
                @csrf @method('PUT')
                <label class="block font-semibold">Judul Buku</label>
                <input type="text" name="title" value="{{ $book->title }}" required class="w-full mb-4 border-gray-300 rounded">
                <label class="block font-semibold">Nama Penulis</label>
                <input type="text" name="author" value="{{ $book->author }}" required class="w-full mb-4 border-gray-300 rounded">
                <label class="block font-semibold">Tahun Terbit</label>
                <input type="number" name="published_year" value="{{ $book->published_year }}" required class="w-full mb-4 border-gray-300 rounded">
                <label class="block font-semibold">Status Buku</label>
                <select name="status" class="w-full mb-4 border-gray-300 rounded">
                    <option value="tersedia" {{ $book->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam" {{ $book->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                </select>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
            </form>
        </div>
    </div>
</x-app-layout>