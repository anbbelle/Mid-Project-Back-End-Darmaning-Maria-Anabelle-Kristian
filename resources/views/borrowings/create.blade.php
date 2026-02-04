@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2><i class="bi bi-plus-circle"></i> Tambah Peminjaman Baru</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('borrowings.index') }}">Peminjaman</a></li>
                <li class="breadcrumb-item active">Tambah Peminjaman</li>
            </ol>
        </nav>
    </div>
    
    <div class="row">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('borrowings.store') }}" method="POST" id="borrowingForm">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Anggota <span class="text-danger">*</span></label>
                                <select name="member_id" class="form-select @error('member_id') is-invalid @enderror" required>
                                    <option value="">Pilih Anggota</option>
                                    @foreach($members as $member)
                                    <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                        {{ $member->member_code }} - {{ $member->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('member_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                                <input type="date" name="borrow_date" class="form-control @error('borrow_date') is-invalid @enderror" value="{{ old('borrow_date', date('Y-m-d')) }}" required>
                                @error('borrow_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Daftar Buku</h5>
                            <button type="button" class="btn btn-sm btn-success" onclick="addBookRow()">
                                <i class="bi bi-plus-circle"></i> Tambah Buku
                            </button>
                        </div>
                        
                        <div id="bookRows">
                            <div class="book-row mb-3 p-3 border rounded">
                                <div class="row">
                                    <div class="col-md-8">
                                        <label class="form-label">Buku <span class="text-danger">*</span></label>
                                        <select name="books[0][book_id]" class="form-select book-select" required>
                                            <option value="">Pilih Buku</option>
                                            @foreach($books as $book)
                                            <option value="{{ $book->id }}" data-stock="{{ $book->stock }}">
                                                {{ $book->title }} - {{ $book->author }} (Stock: {{ $book->stock }})
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                                        <input type="number" name="books[0][quantity]" class="form-control" value="1" min="1" required>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger" onclick="removeBookRow(this)" disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Peminjaman
                            </button>
                            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let bookRowIndex = 1;

function addBookRow() {
    const bookRowsDiv = document.getElementById('bookRows');
    const newRow = document.createElement('div');
    newRow.className = 'book-row mb-3 p-3 border rounded';
    newRow.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <label class="form-label">Buku <span class="text-danger">*</span></label>
                <select name="books[${bookRowIndex}][book_id]" class="form-select book-select" required>
                    <option value="">Pilih Buku</option>
                    @foreach($books as $book)
                    <option value="{{ $book->id }}" data-stock="{{ $book->stock }}">
                        {{ $book->title }} - {{ $book->author }} (Stock: {{ $book->stock }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                <input type="number" name="books[${bookRowIndex}][quantity]" class="form-control" value="1" min="1" required>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger" onclick="removeBookRow(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    bookRowsDiv.appendChild(newRow);
    bookRowIndex++;
    
    updateRemoveButtons();
}

function removeBookRow(button) {
    button.closest('.book-row').remove();
    updateRemoveButtons();
}

function updateRemoveButtons() {
    const bookRows = document.querySelectorAll('.book-row');
    bookRows.forEach((row, index) => {
        const removeBtn = row.querySelector('button[onclick*="removeBookRow"]');
        if (bookRows.length === 1) {
            removeBtn.disabled = true;
        } else {
            removeBtn.disabled = false;
        }
    });
}

// Validate stock on form submit
document.getElementById('borrowingForm').addEventListener('submit', function(e) {
    let isValid = true;
    const bookSelects = document.querySelectorAll('.book-select');
    
    bookSelects.forEach((select, index) => {
        const selectedOption = select.options[select.selectedIndex];
        const stock = parseInt(selectedOption.dataset.stock || 0);
        const quantityInput = select.closest('.book-row').querySelector('input[type="number"]');
        const quantity = parseInt(quantityInput.value);
        
        if (quantity > stock) {
            alert(`Stock buku "${selectedOption.text}" tidak mencukupi. Stock tersedia: ${stock}`);
            isValid = false;
        }
    });
    
    if (!isValid) {
        e.preventDefault();
    }
});
</script>
@endpush
