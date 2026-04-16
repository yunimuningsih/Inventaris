@extends('template.sidebar')
@section('title', 'Account')

@section('content')
<div class="card border-0 shadow-sm p-4">

    {{-- ALERT PASSWORD GENERATE --}}
    @if(session('generated_password'))
        <div class="alert alert-success">
            <strong>Akun berhasil dibuat!</strong><br>
            Password: <b>{{ session('generated_password') }}</b>
        </div>
    @endif

    {{-- ALERT RESET PASSWORD --}}
    @if(session('reset_success'))
        <div class="alert alert-warning">
            {{ session('reset_success') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="h4 fw-bold text-dark mb-1">
                {{ ucfirst($type) }} Accounts Table
            </h4>
            <p class="text-muted small fst-italic">
                Add, delete, update {{ $type }} accounts <br>
                <span class="text-danger fst-italic">
                    p.s password = 4 huruf email + nomor
                </span>
            </p>
        </div>

        {{-- BUTTON (ADMIN ONLY) --}}
        @if (Auth::user()->role == 1)
        <div class="d-flex gap-2">
            <a href="{{ route('admin.account.export') }}" class="btn btn-outline-secondary px-3 fw-semibold small">
                Export Excel
            </a>
            <a href="{{ route('admin.account.create') }}" class="btn btn-primary px-4 fw-semibold">
                + Add Account
            </a>
        </div>
        @endif
    </div>

    {{-- TABLE --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="bg-light">
                <tr class="small text-uppercase fw-bold">
                    <th class="text-center">#</th>
                    <th class="text-center">Name</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>

            <tbody class="align-middle">
            @forelse($accounts as $index => $user)
                <tr>
                    <td class="text-center text-muted">
                        {{ $index + 1 }}
                    </td>

                    <td class="fw-bold">
                        {{ $user->nama }}
                    </td>

                    <td>
                        {{ $user->email }}
                    </td>

                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">

                            {{-- EDIT (ADMIN ONLY) --}}
                            @if($type == 'admin')
                                <a href="{{ route('admin.account.edit', $user->id) }}"
                                   class="btn btn-outline-secondary btn-sm">
                                    Edit
                                </a>
                            @endif

                            {{-- RESET PASSWORD (OPERATOR ONLY) --}}
                            @if($type == 'operator')
                                <form action="{{ route('admin.account.reset', $user->id) }}"
                                      method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-outline-warning btn-sm"
                                            onclick="return confirm('Reset password user ini?')">
                                        Reset
                                    </button>
                                </form>
                            @endif

                            {{-- DELETE --}}
                            <form action="{{ route('admin.account.delete', $user->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Yakin mau hapus akun ini?')">
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="4"
                        class="text-center py-4 text-muted fst-italic">
                        No {{ $type }} accounts found.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection
