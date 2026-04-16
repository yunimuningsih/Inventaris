@extends('template.sidebar')
@section('title', 'Lending Table')

@section('content')
<div class="card border-0 shadow-sm p-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">Lending Table</h2>
            <p class="text-muted small">
                Data of <span class="fw-bold">{{ $item->nama }}</span>
            </p>
        </div>
        <a href="{{ route('admin.item.index') }}" class="btn btn-secondary btn-sm">
            Back
        </a>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">

            <thead class="table-light text-center small text-uppercase">
                <tr>
                    <th style="width:50px;">#</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Name</th>
                    <th>Ket.</th>
                    <th>Date</th>
                    <th>Returned</th>
                    <th>Edited By</th>
                </tr>
            </thead>

            <tbody>
                @forelse($item->lendings as $index => $lending)
                    <tr>
                        <td class="text-center text-muted">
                            {{ $index + 1 }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item->nama }}
                        </td>

                        <td class="text-center">
                            {{ $lending->total }}
                        </td>

                        <td>
                            {{ $lending->name }}
                        </td>

                        <td>
                            {{ $lending->notes ?? '-' }}
                        </td>

                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($lending->date)->format('d F, Y') }}
                        </td>

                        <td class="text-center">
                            @if($lending->returned_at)
                                <span class="badge bg-success">
                                    returned
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    not returned
                                </span>
                            @endif
                        </td>

                        <td class="fw-semibold text-dark">
                            {{ $lending->user->username ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted fst-italic">
                            Belum ada riwayat peminjaman untuk item ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection