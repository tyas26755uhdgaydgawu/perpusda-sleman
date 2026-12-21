<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        // Nilai mentah dari URL, dipakai agar isian form tetap terlihat
        $filters = [
            'q' => $request->query('q'),
            'genre_id' => $request->query('genre_id'),
            'harga_min' => $request->query('harga_min'),
            'harga_max' => $request->query('harga_max'),
        ];

        $validator = Validator::make($filters, [
            'q' => ['nullable', 'string', 'max:100'],
            'genre_id' => ['nullable', 'integer', 'exists:genres,id'],
            'harga_min' => ['nullable', 'integer', 'min:0'],
            'harga_max' => ['nullable', 'integer', 'min:0'],
        ], [
            'q.max' => 'Kata kunci maksimal 100 karakter.',
            'genre_id.integer' => 'Genre yang dipilih tidak valid.',
            'genre_id.exists' => 'Genre yang dipilih tidak ditemukan.',
            'harga_min.integer' => 'Harga minimum harus berupa bilangan bulat.',
            'harga_min.min' => 'Harga minimum tidak boleh negatif.',
            'harga_max.integer' => 'Harga maksimum harus berupa bilangan bulat.',
            'harga_max.min' => 'Harga maksimum tidak boleh negatif.',
        ]);

        $validator->after(function ($validator) use ($filters) {
            $min = $filters['harga_min'];
            $max = $filters['harga_max'];

            if (
                filled($min) && filled($max)
                && ! $validator->errors()->hasAny(['harga_min', 'harga_max'])
                && (int) $max < (int) $min
            ) {
                $validator->errors()->add(
                    'harga_max',
                    'Harga maksimum tidak boleh lebih kecil daripada harga minimum.'
                );
            }
        });

        // Hanya nilai yang lolos validasi yang dipakai untuk query
        $valid = Arr::only($validator->valid(), ['q', 'genre_id', 'harga_min', 'harga_max']);
        $valid = array_filter($valid, fn ($nilai) => filled($nilai));

        $query = Buku::with('genre');

        if (isset($valid['q'])) {
            $kataKunci = '%' . $valid['q'] . '%';

            $query->where(function ($kondisi) use ($kataKunci) {
                $kondisi->where('judul', 'like', $kataKunci)
                    ->orWhere('deskripsi', 'like', $kataKunci);
            });
        }

        if (isset($valid['genre_id'])) {
            $query->where('genre_id', $valid['genre_id']);
        }

        if (isset($valid['harga_min'])) {
            $query->where('harga', '>=', (int) $valid['harga_min']);
        }

        if (isset($valid['harga_max'])) {
            $query->where('harga', '<=', (int) $valid['harga_max']);
        }

        $bukuList = $query
            ->latest()
            ->orderByDesc('id')
            ->paginate(9)
            ->appends($valid);

               /** @var \Illuminate\View\View $tampilan */
        $tampilan = view('buku.index', [
            'bukuList' => $bukuList,
            'genres' => Genre::orderBy('name')->get(),
            'filters' => $filters,
            'filterAktif' => count($valid) > 0,
        ]);

        return $tampilan->withErrors($validator);
    }

    public function create()
    {
        return view('buku.create', [
            'genres' => Genre::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'numeric'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'genre_id.required' => 'Genre wajib dipilih.',
            'genre_id.exists' => 'Genre yang dipilih tidak valid.',
            'gambar_cover.required' => 'Gambar cover wajib diunggah.',
            'gambar_cover.image' => 'File harus berupa gambar.',
            'gambar_cover.mimes' => 'Gambar cover harus berformat JPG, JPEG, PNG, atau WebP.',
            'gambar_cover.max' => 'Ukuran gambar cover maksimal 2 MB.',
        ]);

        $pathCover = $request->file('gambar_cover')->store('buku/cover', 'public');
        $data['gambar_cover'] = $pathCover;

        try {
            Buku::create($data);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathCover);
            throw $e;
        }

        return redirect()->route('buku');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', [
            'buku' => $buku,
            'genres' => Genre::all(),
        ]);
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['sometimes', 'required', 'numeric'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'genre_id.required' => 'Genre wajib dipilih.',
            'genre_id.exists' => 'Genre yang dipilih tidak valid.',
            'gambar_cover.image' => 'File harus berupa gambar.',
            'gambar_cover.mimes' => 'Gambar cover harus berformat JPG, JPEG, PNG, atau WebP.',
            'gambar_cover.max' => 'Ukuran gambar cover maksimal 2 MB.',
        ]);

        $coverLama = $buku->gambar_cover;
        $coverBaru = null;

        if ($request->hasFile('gambar_cover')) {
            $coverBaru = $request->file('gambar_cover')->store('buku/cover', 'public');
            $data['gambar_cover'] = $coverBaru;
        } else {
            unset($data['gambar_cover']);
        }

        try {
            $buku->update($data);
        } catch (\Throwable $e) {
            if ($coverBaru) {
                Storage::disk('public')->delete($coverBaru);
            }
            throw $e;
        }

        if ($coverBaru && $coverLama && Storage::disk('public')->exists($coverLama)) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect()->route('buku');
    }

    public function buku(Request $request): View
    {
        return $this->index($request);
    }

    public function destroy(Buku $buku)
    {
        $coverLama = $buku->gambar_cover;

        $buku->delete();

        if ($coverLama && Storage::disk('public')->exists($coverLama)) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect()->route('buku');
    }

    public function downloadCover(Buku $buku)
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        if (empty($buku->gambar_cover) || ! $disk->exists($buku->gambar_cover)) {
            abort(404);
        }

        $ekstensi = pathinfo($buku->gambar_cover, PATHINFO_EXTENSION) ?: 'jpg';
        $namaSlug = Str::slug($buku->judul) ?: 'cover-buku';
        $namaUnduhan = 'cover-' . $namaSlug . '.' . $ekstensi;

        return $disk->download($buku->gambar_cover, $namaUnduhan);
    }
}