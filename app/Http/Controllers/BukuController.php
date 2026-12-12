<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    public function index()
    {
        return view('buku.index', [
            'bukuList' => Buku::with('genre')->latest()->get(),
        ]);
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

    public function buku(): View
    {
        return $this->index();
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