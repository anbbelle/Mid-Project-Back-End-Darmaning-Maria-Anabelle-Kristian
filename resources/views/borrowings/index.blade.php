@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-arrow-left-right"></i> Daftar Peminjaman</h2>
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Peminjaman
        </a>
    </div>
    
    <!-- Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('borrowings.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Tanggal Pinjam</th>
                            <th>Anggota</th>
                            <th>Jumlah Buku</th>
                            <th>Tanggal Kembali</th>
                            <th width="120">Status</th>
                            <th width="200" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $index => $borrowing)
                        <tr>
                            <td>{{ $borrowings->firstItem() + $index }}</td>
                            <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                            <td>
                                <div>
                                    <strong>{{ $borrowing->member->name }}</strong><br>
                                    <small class="text-muted">{{ $borrowing->member->member_code }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $borrowing->total_books }} buku</span>
                            </td>
                            <td>
                                @if($borrowing->return_date)
                                    {{ $borrowing->return_date->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($borrowing->status == 'borrowed')
                                    <span class="badge bg-warning">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Dikembalikan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-sm btn-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($borrowing->status == 'borrowed')
                                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline" onsubmit="return confirm('Proses pengembalian buku ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Kembalikan">
                                            <i class="bi bi-check-circle"></i> Return
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p>Belum ada data peminjaman</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-3">
                {{ $borrowings->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
