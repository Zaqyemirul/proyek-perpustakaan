<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard (Daftar Buku)') }}
        </h2>
    </x-slot>

    {{-- ALERT JIKA ADA BUKU YANG DIPINJAM --}}
    @if (!$my_loans->isEmpty())
        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
                    <p class="font-bold">Perhatian! Anda memiliki {{ $my_loans->count() }} buku yang harus dikembalikan:
                    </p>
                    <ul class="list-disc ml-5 mt-2">
                        @foreach ($my_loans as $loan)
                            <li>
                                <strong>{{ $loan->book->title }}</strong> |
                                Tenggat: <span
                                    class="font-semibold">{{ \Carbon\Carbon::parse($loan->due_date)->format('d F Y') }}</span>
                                <form action="{{ route('loans.return', $loan) }}" method="POST"
                                    class="inline-block ml-2">
                                    @csrf
                                    <button type="submit"
                                        class="text-xs text-red-500 hover:text-red-700 font-semibold">(Kembalikan)</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- PESAN SUKSES --}}
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    {{-- PESAN ERROR --}}
                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4"
                            role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{--  FORM PENCARIAN  --}}
                    <form action="{{ route('dashboard') }}" method="GET" class="mb-4">
                        <div class="flex">
                            <input type="text" name="search"
                                class="w-full rounded-l-md border-gray-300 dark:bg-gray-700 dark:text-white"
                                placeholder="Cari buku berdasarkan judul atau penulis..."
                                value="{{ request('search') }}">
                            <button type="submit"
                                class="px-4 py-2 bg-blue-500 text-white font-semibold rounded-r-md hover:bg-blue-600">Cari</button>
                        </div>
                    </form>

                    {{-- TOMBOL TAMBAH (HANYA UNTUK ADMIN) --}}
                    @if (Auth::user()->role == 'admin')
                        <a href="{{ route('books.create') }}"
                            class="inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mb-4">
                            + Tambah Buku Baru
                        </a>
                    @endif

                    {{-- TABEL BUKU --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        No.</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Judul</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Penulis</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Penerbit</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Tahun</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Stok</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($books as $book)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $book->title }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $book->author }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $book->publisher->name ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $book->published_year }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $book->stock }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            {{-- Cek jika user sudah login --}}
                                            @auth
                                                {{-- Logika untuk Admin --}}
                                                @if (Auth::user()->role == 'admin')
                                                    <a href="{{ route('books.edit', $book) }}"
                                                        class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">Edit</a>
                                                    <form action="{{ route('books.destroy', $book) }}" method="POST"
                                                        class="inline-block ml-4">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-red-600 hover:text-red-900 dark:text-red-400"
                                                            onclick="return confirm('Yakin mau hapus buku ini?');">Delete</button>
                                                    </form>

                                                    {{-- Logika untuk User Biasa --}}
                                                @elseif(Auth::user()->role == 'user')
                                                    @if ($book->stock > 0)
                                                        <form action="{{ route('books.borrow', $book) }}" method="POST">
                                                            @csrf
                                                            <button type="submit"
                                                                class="text-blue-600 hover:text-blue-900 dark:text-blue-400">Pinjam</button>
                                                        </form>
                                                    @else
                                                        <span class="text-gray-500">Stok Habis</span>
                                                    @endif
                                                @endif
                                            @endauth
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center">Belum ada
                                            data buku.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{--  LINK PAGINASI  --}}
                        <div class="mt-4">
                            {{ $books->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
