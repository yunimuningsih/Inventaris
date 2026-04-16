@extends('template.sidebar')
@section('title', 'Edit Category')

@section('content')
<div class="card border-0 shadow-sm p-4">
    {{-- Header Form --}}
    <div class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">Tambah Form Kategori</h2>
        <p class="text-muted small">Silahkan isi data kategori barang dengan lengkap.</p>
    </div>

    {{-- Form --}}
    <form action="{{ isset($kategori) ? route('admin.update', $kategori->id) : route('admin.store') }}" method="POST">
        @csrf
        @if(isset($kategori))
            @method('PUT')
        @endif

        <div class="row">
            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Nama Kategori</label>
                <input type="text" name="nama_kategori"
                    value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
                    placeholder="Masukkan nama kategori (ex: Alat Dapur)"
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
                    <option value="" selected disabled>Pilih Divisi</option>
                    @foreach(['Sarpras', 'Tata Usaha', 'Tefa'] as $divisi)
                        <option value="{{ $divisi }}" {{ old('pj_divisi', $kategori->pj_divisi ?? '') == $divisi ? 'selected' : '' }}>
                            {{ $divisi }}
                        </option>
                    @endforeach
                </select>

                @error('pj_divisi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="d-flex justify-content-end gap-2 border-top pt-3">
            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                Simpan Data
            </button>
            <a href="{{ route('admin.category') }}" class="btn btn-light border px-4 fw-semibold text-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
