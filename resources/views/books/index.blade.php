<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <h2 class="text-2xl font-bold mb-4">Koleksi PustakaKu</h2>
            <a href="{{ route('books.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded mb-4 inline-block">Tambah Buku</a>
            
            <table class="w-full text-left border-collapse mt-4">
                <tr class="bg-gray-100">
                    <th class="border-b p-2">Judul Buku</th>
                    <th class="border-b p-2">Penulis</th>
                    <th class="border-b p-2">Tahun</th>
                    <th class="border-b p-2">Status</th>
                    <th class="border-b p-2">Aksi</th>
                </tr>
                @foreach($books as $book)
                <tr>
                    <td class="border-b p-2">{{ $book->title }}</td>
                    <td class="border-b p-2">{{ $book->author }}</td>
                    <td class="border-b p-2">{{ $book->published_year }}</td>
                    <td class="border-b p-2 font-bold {{ $book->status == 'tersedia' ? 'text-green-600' : 'text-red-600' }}">
                        {{ strtoupper($book->status) }}
                    </td>
                    <td class="border-b p-2 flex gap-2">
                        <a href="{{ route('books.edit', $book->id) }}" class="text-blue-500">Edit</a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</x-app-layout>