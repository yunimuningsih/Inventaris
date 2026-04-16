@extends('template.sidebar')
@section('title', 'Edit Item')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <div class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">Edit Item</h2>
        <p class="text-muted small">Perbarui informasi item dan catat penambahan barang rusak.</p>
    </div>

    {{-- Form diarahkan ke rute UPDATE dengan method PUT --}}
    <form action="{{ route('admin.item.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Nama</label>
                <input type="text" name="nama"
                    value="{{ old('nama', $item->nama) }}"
                    placeholder="Masukkan nama..."
                    class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Kategori</label>
                <select name="kategori" class="form-select {{ $errors->has('kategori') ? 'is-invalid' : '' }}">
                    <option value="" disabled>Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('kategori', $item->kategori) == $cat ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Total Stok</label>
                <input type="number" name="total"
                    value="{{ old('total', $item->total) }}"
                    class="form-control {{ $errors->has('total') ? 'is-invalid' : '' }}">
                @error('total')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="form-label fw-bold">New Broke Item</label>
                <input type="number" name="new_broke_item"
                    value="0" min="0"
                    class="form-control {{ $errors->has('new_broke_item') ? 'is-invalid' : '' }}">
                <div class="form-text text-warning small">
                    Currently Repair: <strong>{{ $item->repair ?? 0 }}</strong>
                </div>
                @error('new_broke_item')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 pt-3 mt-2">
            <button type="submit" class="btn btn-primary px-4 fw-bold">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.item.index') }}" class="btn btn-light border px-4 fw-bold text-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
