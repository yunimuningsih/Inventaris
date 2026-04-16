@extends('template.sidebar')
@section('title', isset($item) ? 'Edit Item' : 'Create Item')

@section('content')
<div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
    <div class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">{{ isset($item) ? 'Edit' : 'Tambah' }} Form Item</h2>
        <p class="text-muted small">Silahkan isi data item barang dengan lengkap.</p>
    </div>

    {{-- Perbaikan: Cek $item, bukan $kategori --}}
    <form action="{{ isset($item) ? route('admin.item.update', $item->id) : route('admin.item.store') }}" method="POST">
        @csrf
        @if (isset($item))
            @method('PUT')
        @endif

        <div class="row">
            {{-- Kategori --}}
            <div class="col-12 mb-4">
                <label class="form-label small fw-bold">Kategori</label>
                <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                    <option value="" selected disabled>Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('kategori', $item->kategori ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Nama --}}
            <div class="col-12 mb-3">
                <label class="form-label small fw-bold">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $item->nama ?? '') }}"
                       placeholder="Masukkan nama item"
                       class="form-control @error('nama') is-invalid @enderror">
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Total --}}
            <div class="col-12 mb-3">
                <label class="form-label small fw-bold">Total</label>
                <input type="number" name="total" value="{{ old('total', $item->total ?? '') }}"
                       placeholder="Masukkan total item"
                       class="form-control @error('total') is-invalid @enderror">
                @error('total')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                Submit Data
            </button>
            <a href="{{ route('admin.item.index') }}" class="btn btn-light border px-4 fw-semibold text-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
