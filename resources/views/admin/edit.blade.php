@extends('template.sidebar')
@section('title', 'Edit Category')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <div class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">Edit Kategori</h2>
        <p class="text-muted small">Perbarui informasi kategori barang inventory.</p>
    </div>

    <form action="{{ route('admin.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')

        <div class="row">
            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Nama Kategori</label>
                <input type="text" name="nama_kategori"
                    value="{{ old('nama_kategori', $category->nama_kategori) }}"
                    placeholder="Masukkan nama kategori..."
                    class="form-control {{ $errors->has('nama_kategori') ? 'is-invalid' : '' }}">

                @error('nama_kategori')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="col-12 mb-4">
                <label class="form-label fw-bold">Penanggung Jawab Divisi</label>
                <select name="pj_divisi"
                    class="form-select {{ $errors->has('pj_divisi') ? 'is-invalid' : '' }}">
                    <option value="" disabled>Pilih Divisi</option>
                    <option value="Sarpras" {{ old('pj_divisi', $category->pj_divisi) == 'Sarpras' ? 'selected' : '' }}>Sarpras</option>
                    <option value="Tata Usaha" {{ old('pj_divisi', $category->pj_divisi) == 'Tata Usaha' ? 'selected' : '' }}>Tata Usaha</option>
                    <option value="Tefa" {{ old('pj_divisi', $category->pj_divisi) == 'Tefa' ? 'selected' : '' }}>Tefa</option>
                </select>

                @error('pj_divisi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 pt-3">
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.category') }}" class="btn btn-light border px-4 fw-semibold text-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
