@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-book"></i> Daftar Buku</h2>
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Buku
        </a>
    </div>
    
    <!-- Filter dan Search -->
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('books.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pencarian</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari judul atau penulis..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="row">
        @forelse($books as $book)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                @if($book->cover_image)
                <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top" alt="{{ $book->title }}" style="height: 250px; object-fit: cover;">
                @else
                <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 250px;">
                    <i class="bi bi-book" style="font-size: 5rem; color: white;"></i>
                </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title text-truncate" title="{{ $book->title }}">{{ $book->title }}</h6>
                    <p class="card-text text-muted small mb-2">{{ $book->author }}</p>
                    <p class="card-text small">
                        <span class="badge bg-info">{{ $book->category->name }}</span>
                    </p>
                    <div class="mb-2">
                        <small class="text-muted">ISBN: {{ $book->isbn }}</small><br>
                        <small class="text-muted">Tahun: {{ $book->publication_year }}</small>
                    </div>
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge {{ $book->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                Stock: {{ $book->stock }}
                            </span>
                        </div>
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">
                    <i class="bi bi-inbox" style="font-size: 5rem;"></i>
                    <p class="mt-3">Tidak ada buku ditemukan</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
    
    <div class="d-flex justify-content-center mt-4">
        {{ $books->withQueryString()->links() }}
    </div>
</div>
@endsection
