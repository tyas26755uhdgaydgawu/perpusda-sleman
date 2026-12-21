<article class="group relative flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-900/5 transition duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl hover:shadow-sky-900/5">
    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/70 to-transparent opacity-60 transition-opacity duration-300 group-hover:opacity-100"></div>

    <div class="mb-5">
        @if ($buku->cover_url)
            <img src="{{ $buku->cover_url }}" alt="Cover buku {{ $buku->judul }}"
                class="aspect-[3/4] w-full rounded-xl border border-slate-200 object-cover">
        @else
            <div class="flex aspect-[3/4] w-full flex-col items-center justify-center gap-2 rounded-xl border border-dashed border-slate-300 bg-slate-50 text-slate-400">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5v-15A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" />
                </svg>
                <span class="text-sm font-medium">Belum ada cover</span>
            </div>
        @endif
    </div>

    <div class="flex items-center justify-between gap-4">
        <div class="flex min-w-0 items-center gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-sky-50 text-sky-700 transition duration-300 group-hover:border-sky-200 group-hover:bg-sky-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h2 class="pt-1 text-lg font-semibold leading-6 tracking-tight text-slate-900 transition-colors duration-200 group-hover:text-sky-800">
                {{ $buku->judul }}
            </h2>
        </div>

        <span class="shrink-0 rounded-lg border border-sky-100 bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-800">
            Rp {{ number_format($buku->harga, 0, ',', '.') }}
        </span>
    </div>

    <div aria-hidden="true" class="my-5 h-px bg-gradient-to-r from-sky-200 via-slate-200 to-transparent"></div>

    <div>
        <span class="inline-flex rounded-lg border border-sky-100 bg-sky-50 px-2.5 py-1 text-xs font-semibold text-sky-800">
            {{ $buku->genre->name ?? '-' }}
        </span>
    </div>

    <p class="mt-4 text-sm leading-7 text-slate-600">
        {{ $buku->deskripsi }}
    </p>

    <div class="mt-auto flex flex-wrap items-center gap-3 pt-6">
        @if ($buku->gambar_cover)
            <a href="{{ route('buku.cover.download', $buku->id) }}"
                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-sky-100 bg-white px-4 py-2 text-sm font-semibold text-sky-800 shadow-sm transition hover:border-sky-200 hover:bg-sky-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                Unduh Cover
            </a>
        @endif

        <div class="ml-auto flex items-center gap-3">
            <a href="{{ route('buku.edit', $buku->id) }}"
                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-sky-100 bg-white px-4 py-2 text-sm font-semibold text-sky-800 shadow-sm transition hover:border-sky-200 hover:bg-sky-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                Edit Buku
            </a>

            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-red-100 bg-white px-4 py-2 text-sm font-semibold text-red-600 shadow-sm transition hover:border-red-200 hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</article>