@extends('layouts.app')

@section('content')
<div class="container py-4">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="text-center mb-4">
        <h2 class="fw-bold">Katalog Koleksi Buku</h2>
        <p class="text-muted">Temukan dan pinjam buku referensi perkuliahan terbaikmu</p>
    </div>

    {{-- TODO 10 --}}
    <form action="{{ route('home') }}" method="GET" class="row g-2 justify-content-center mb-4">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari judul, penulis...">
        </div>
        <div class="col-md-2">
            <select name="penerbit" class="form-select">
                <option value="">Semua Penerbit</option>
                @foreach($daftarPenerbit as $p)
                    <option value="{{ $p }}" @selected($penerbit === $p)>{{ $p }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="tersedia" @selected($status === 'tersedia')>Tersedia</option>
                <option value="habis" @selected($status === 'habis')>Stok Habis</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort" class="form-select">
                <option value="terbaru" @selected($sort === 'terbaru')>Urutkan: Terbaru</option>
                <option value="judul" @selected($sort === 'judul')>Judul (A-Z)</option>
                <option value="tahun" @selected($sort === 'tahun')>Tahun Terbit</option>
                <option value="stok" @selected($sort === 'stok')>Stok Terbanyak</option>
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-primary">Filter</button></div>
    </form>

    <div class="row">
        @forelse($buku as $item)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($item->cover)
                        <img src="{{ asset('storage/' . $item->cover) }}" class="card-img-top" style="height: 240px; object-fit: cover;" alt="{{ $item->judul }}">
                    @else
                        <div class="text-center py-5 bg-light text-muted" style="height: 240px;">Tidak Ada Sampul</div>
                    @endif
                    <div class="card-body">
                        <h6>{{ $item->judul }}</h6>
                        <p class="text-muted small">{{ $item->penulis }}</p>
                        <span class="badge {{ $item->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $item->stok > 0 ? 'Tersedia (' . $item->stok . ')' : 'Stok Habis' }}
                        </span>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('buku.publik.show', $item->id) }}" class="btn btn-outline-primary btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Buku tidak ditemukan.</p>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">{{ $buku->links() }}</div>
</div>
@endsection