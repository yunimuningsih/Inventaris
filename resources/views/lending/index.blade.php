@extends('template.sidebar')
@section('title', 'Lending')

@section('content')
    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <div>
                <h2 class="h4 fw-bold text-dark mb-0">Lending Table</h2>
                <p class="text-muted small">Data of <span class="text-danger opacity-50">.lendings</span></p>
            </div>
            <div class="d-flex gap-2">
                 <a href="{{ route('lending.export') }}" class="btn btn-secondary text-white fw-semibold px-3">
                    Export Excel
                </a>
                <a href="{{ route('lending.create') }}" class="btn btn-primary text-white fw-semibold px-3">
                    <i class="bi bi-plus-square-fill me-1"></i> + Add Lending
                </a>
            </div>
        </div>

        {{-- Alert Success --}}
        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm py-3 mb-4"
                style="background-color: #d1f7ec; color: #0f5132;">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mt-3">
                <thead class="text-muted small">
                    <tr>
                        <th class="fw-bold">#</th>
                        <th class="fw-bold">Item</th>
                        <th class="fw-bold">Total</th>
                        <th class="fw-bold">Name</th>
                        <th class="fw-bold">Ket.</th>
                        <th class="fw-bold">Date</th>
                        <th class="fw-bold">Returned</th>
                        <th class="fw-bold">Edited By</th>
                        <th class="fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lendings as $index => $lending)
                        <tr>
                            <td class="text-muted small">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $lending->item->nama }}</td>
                            <td class="text-muted">{{ $lending->total }}</td>
                            <td class="text-muted">{{ $lending->name }}</td>
                            <td class="text-muted">{{ $lending->notes }}</td>
                            {{-- Diubah di sini: ditambahkan H:i untuk jam dan menit --}}
                            <td class="text-muted small">{{ \Carbon\Carbon::parse($lending->date)->format('d F, Y H:i') }}</td>
                            <td>
                                {{-- Status Returned Badge --}}
                                @if ($lending->returned_at)
                                    <span class="badge rounded-1 px-2 py-1 fw-normal"
                                        style="background-color: #e9ecef; color: #6c757d; border: 1px solid #dee2e6;">
                                        {{-- Diubah di sini: ditambahkan H:i untuk jam dan menit --}}
                                        {{ \Carbon\Carbon::parse($lending->returned_at)->format('d F, Y H:i') }}
                                    </span>
                                @else
                                    <span class="badge rounded-1 px-2 py-1 fw-normal"
                                        style="background-color: #fff9db; color: #f08c00; border: 1px solid #ffe066;">
                                        not returned
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold small text-dark" style="line-height: 1.2;">
                                    {{ $lending->user->name ?? 'system' }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    {{-- Tombol Returned --}}
                                    @if (!$lending->returned_at)
                                        <form action="{{ route('lending.return', $lending->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm fw-bold px-3"
                                                style="background-color: #ffc107; color: #fff;">
                                                Returned
                                            </button>
                                        </form>
                                        @else
                                        {{-- Tombol Done untuk yang sudah dikembalikan --}}
                                        <button type="button" class="btn btn-sm fw-bold px-3"
                                            style="background-color: #e9ecef; color: #6c757d; border: 1px solid #dee2e6; cursor: not-allowed;" disabled>
                                            Done
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted fst-italic">
                                No lending data found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection