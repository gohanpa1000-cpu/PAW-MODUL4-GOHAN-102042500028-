@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 860px;">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Kembali ke Katalog</a>

    <div class="card shadow-sm"><div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center">
                @if($buku->cover)
                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="img-fluid rounded">
                @else
                    <div class="bg-light text-muted py-5 rounded">Tidak Ada Sampul</div>
                @endif
            </div>
            <div class="col-md-8">
                <h3 class="fw-bold">{{ $buku->judul }}</h3>
                <p class="text-muted">{{ $buku->penulis }}</p>
                <hr>
                <dl class="row">
                    <dt class="col-sm-4">Penerbit</dt><dd class="col-sm-8">{{ $buku->penerbit }}</dd>
                    <dt class="col-sm-4">Tahun Terbit</dt><dd class="col-sm-8">{{ $buku->tahun_terbit }}</dd>
                    <dt class="col-sm-4">Status Ketersediaan</dt>
                    <dd class="col-sm-8">
                        <span class="badge {{ $buku->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $buku->stok > 0 ? 'Tersedia (' . $buku->stok . ' eksemplar)' : 'Stok Habis' }}
                        </span>
                    </dd>
                </dl>
                @guest
                    <div class="alert alert-info mb-0">
                        Ingin meminjam buku ini? Silakan <a href="{{ route('login') }}" class="fw-bold">Login</a> terlebih dahulu atau temui petugas perpustakaan.
                    </div>
                @endguest
            </div>
        </div>
    </div></div>
</div>
@endsection