@extends('template.sidebar')
@section('title', 'Create Account')

@section('content')
<div class="card border-0 shadow-sm p-4">
    {{-- Header Form --}}
    <div class="mb-4">
        <h2 class="h4 fw-bold text-dark mb-1">Tambah Akun Baru</h2>
        <p class="text-muted small">
            Silahkan isi data akun dengan lengkap. <br>
            <span class="text-danger fw-bold">p.s password otomatis: 4 karakter awal email + nomor urut.</span>
        </p>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.account.store') }}" method="POST">
    @csrf

        <div class="row">
            {{-- Input Nama --}}
            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <input type="text" name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap (ex: Admin Wikrama)"
                    class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}">

                @error('nama')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Input Email --}}
            <div class="col-12 mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email (ex: admin@gmail.com)"
                    class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}">

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Select Role --}}
            <div class="col-12 mb-4">
                <label class="form-label fw-bold">Role Akun</label>
                <select name="role"
                    class="form-select {{ $errors->has('role') ? 'is-invalid' : '' }}">
                    <option value="" selected disabled>Pilih Role</option>
                    {{-- Value 1 untuk Admin, 2 untuk Operator sesuai logic di Controller --}}
                    <option value="1" {{ old('role') == '1' ? 'selected' : '' }}>Admin</option>
                    <option value="2" {{ old('role') == '2' ? 'selected' : '' }}>Operator</option>
                </select>

                @error('role')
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
            <a href="{{ route('admin.account.index', 'admin') }}" class="btn btn-light border px-4 fw-semibold text-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
