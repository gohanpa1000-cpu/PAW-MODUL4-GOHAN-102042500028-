<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // TODO 3: katalog publik dengan search, filter stok, sort, paginasi
    public function index(Request $request)
    {
        $search   = $request->input('search');
        $penerbit = $request->input('penerbit');
        $status   = $request->input('status');
        $sort     = $request->input('sort', 'terbaru');

        $query = Buku::query()
            ->when($search, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                      ->orWhere('penulis', 'like', "%{$search}%");
                });
            })
            ->when($penerbit, fn ($q, $p) => $q->where('penerbit', $p))
            ->when($status === 'tersedia', fn ($q) => $q->where('stok', '>', 0))
            ->when($status === 'habis', fn ($q) => $q->where('stok', '<=', 0));

        match ($sort) {
            'judul' => $query->orderBy('judul', 'asc'),
            'tahun' => $query->orderBy('tahun_terbit', 'desc'),
            'stok'  => $query->orderBy('stok', 'desc'),
            default => $query->latest(),
        };

        $buku = $query->paginate(8)->withQueryString();
        $daftarPenerbit = Buku::select('penerbit')->distinct()->orderBy('penerbit')->pluck('penerbit');

        return view('home', compact('buku', 'search', 'penerbit', 'status', 'sort', 'daftarPenerbit'));
    }

    public function show(Buku $buku)
    {
        return view('home_show', compact('buku'));
    }
}