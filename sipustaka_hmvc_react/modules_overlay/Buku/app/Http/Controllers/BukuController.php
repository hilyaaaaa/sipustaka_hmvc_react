<?php

namespace Modules\Buku\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Buku\Http\Requests\BukuRequest;
use Modules\Buku\Models\Buku;

class BukuController extends Controller
{
    /**
     * Display a paginated list of books with search. Available to admin and user.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();

        $buku = Buku::query()
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%")
                        ->orWhere('penerbit', 'like', "%{$search}%");
                });
            })
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Buku $item) => [
                'id' => $item->id,
                'judul' => $item->judul,
                'penulis' => $item->penulis,
                'penerbit' => $item->penerbit,
                'tahun_terbit' => $item->tahun_terbit,
                'stok' => $item->stok,
            ]);

        return Inertia::render('Buku::index', [
            'buku' => $buku,
            'filters' => ['search' => $search],
        ]);
    }

    /**
     * Show the form for creating a new book (admin only).
     */
    public function create(): Response
    {
        return Inertia::render('Buku::create');
    }

    /**
     * Store a newly created book (admin only).
     */
    public function store(BukuRequest $request): RedirectResponse
    {
        Buku::create($request->validated());

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified book (admin only).
     */
    public function edit(Buku $buku): Response
    {
        return Inertia::render('Buku::edit', [
            'buku' => [
                'id' => $buku->id,
                'judul' => $buku->judul,
                'penulis' => $buku->penulis,
                'penerbit' => $buku->penerbit,
                'tahun_terbit' => (string) $buku->tahun_terbit,
                'stok' => (string) $buku->stok,
            ],
        ]);
    }

    /**
     * Update the specified book (admin only).
     */
    public function update(BukuRequest $request, Buku $buku): RedirectResponse
    {
        $buku->update($request->validated());

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified book (admin only).
     */
    public function destroy(Buku $buku): RedirectResponse
    {
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}
