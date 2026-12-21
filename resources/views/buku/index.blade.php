<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
            <header class="mb-10 max-w-2xl">
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Ini adalah buku</h1>
                <p class="mt-3 text-base leading-7 text-slate-600">Jelajahi koleksi buku pilihan kami di Perpusda Sleman</p>
                <div aria-hidden="true" class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-sky-600 to-sky-300"></div>
            </header>

            <section aria-label="Pencarian dan filter buku"
                class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm shadow-slate-900/5 sm:p-6">
                <form action="{{ route('buku') }}" method="GET" class="space-y-5">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="space-y-2 sm:col-span-2 lg:col-span-4">
                            <label for="q" class="block text-sm font-medium text-slate-700">Cari Buku</label>
                            <input type="search" id="q" name="q" value="{{ $filters['q'] }}" maxlength="100"
                                placeholder="Cari judul atau deskripsi buku..."
                                class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('q') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            @error('q')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2 sm:col-span-2">
                            <label for="genre_id" class="block text-sm font-medium text-slate-700">Genre</label>
                            <select id="genre_id" name="genre_id"
                                class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('genre_id') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                                <option value="">Semua Genre</option>
                                @foreach ($genres as $genre)
                                    <option value="{{ $genre->id }}" @selected((string) $filters['genre_id'] === (string) $genre->id)>
                                        {{ $genre->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('genre_id')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="harga_min" class="block text-sm font-medium text-slate-700">Harga Minimum</label>
                            <input type="number" id="harga_min" name="harga_min" value="{{ $filters['harga_min'] }}"
                                min="0" step="1" placeholder="Contoh: 50000"
                                class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('harga_min') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            @error('harga_min')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="harga_max" class="block text-sm font-medium text-slate-700">Harga Maksimum</label>
                            <input type="number" id="harga_max" name="harga_max" value="{{ $filters['harga_max'] }}"
                                min="0" step="1" placeholder="Contoh: 150000"
                                class="min-h-12 w-full rounded-lg border bg-white px-3.5 py-3 text-base text-slate-900 outline-none transition placeholder:text-slate-400 focus:ring-4 focus:ring-sky-500/10 sm:text-sm {{ $errors->has('harga_max') ? 'border-red-500 focus:border-red-600' : 'border-slate-300 hover:border-slate-400 focus:border-sky-500' }}">
                            @error('harga_max')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <a href="{{ route('buku') }}"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg border border-slate-200 bg-white px-5 py-3 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                            Reset
                        </a>
                        <button type="submit"
                            class="inline-flex min-h-12 items-center justify-center rounded-lg bg-sky-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600 active:bg-sky-800">
                            Cari &amp; Terapkan Filter
                        </button>
                    </div>
                </form>
            </section>

            <div class="flex justify-end mb-5">
                <a href="{{ route('buku.create') }}" class="bg-red-500 px-3 py-2 rounded-2x1 text-white font-bold rounded-lg">Tambah Buku</a>
            </div>

            <p class="mb-5 text-sm text-slate-600">
                @if ($bukuList->count() > 0)
                    Menampilkan {{ $bukuList->firstItem() }}–{{ $bukuList->lastItem() }} dari {{ $bukuList->total() }} buku
                @else
                    Menampilkan 0 buku
                @endif
            </p>

            @if ($bukuList->count() > 0)
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($bukuList as $buku)
                        <x-card :buku="$buku" />
                    @endforeach
                </div>

                @if ($bukuList->hasPages())
                    <nav aria-label="Navigasi halaman" class="mt-10">
                        {{ $bukuList->links() }}
                    </nav>
                @endif
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    @if ($bukuList->total() > 0)
                        <h2 class="text-lg font-semibold text-slate-900">Halaman ini tidak berisi buku</h2>
                        <a href="{{ $bukuList->url(1) }}" class="mt-5 inline-block text-sm font-semibold text-sky-700">Kembali ke halaman 1</a>
                    @elseif ($filterAktif)
                        <h2 class="text-lg font-semibold text-slate-900">Tidak ada buku yang cocok</h2>
                        <p class="mt-2 text-sm text-slate-600">Coba ubah kata kunci atau longgarkan filter yang sedang dipakai.</p>
                        <a href="{{ route('buku') }}"
                            class="mt-5 inline-flex min-h-12 items-center justify-center rounded-lg bg-sky-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700">
                            Hapus Semua Filter
                        </a>
                    @else
                        <h2 class="text-lg font-semibold text-slate-900">Belum ada buku</h2>
                        <p class="mt-2 text-sm text-slate-600">Koleksi masih kosong. Tambahkan buku pertama lewat tombol Tambah Buku.</p>
                    @endif
                </div>
            @endif
        </div>
    </main>
</x-layout>