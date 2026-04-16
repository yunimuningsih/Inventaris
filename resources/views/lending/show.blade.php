@extends('template.sidebar')
@section('title', 'Lending Detail')

@section('content')

<div class="card border-0 shadow-sm p-4">

    <div class="mb-3">
        <h3 class="fw-bold">Lending Detail</h3>
        <p class="text-muted">Detail peminjaman barang</p>
    </div>

    <a href="{{ route('lending.index') }}" class="btn btn-primary btn-sm mb-3">
        ← Back
    </a>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="border p-3 rounded">
                <h6 class="text-muted">Item</h6>
                <h5 class="fw-bold">{{ $lending->item->nama ?? '-' }}</h5>
            </div>
        </div>

        <div class="col-md-6">
            <div class="border p-3 rounded">
                <h6 class="text-muted">Category</h6>
                <h5 class="fw-bold">{{ $lending->item->category->nama_kategori ?? '-' }}</h5>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="border p-3 rounded">
                <h6 class="text-muted">Name</h6>
                <h5 class="fw-bold">{{ $lending->name }}</h5>
            </div>
        </div>

        <div class="col-md-4">
            <div class="border p-3 rounded">
                <h6 class="text-muted">Total</h6>
                <h5 class="fw-bold">{{ $lending->total }}</h5>
            </div>
        </div>

        <div class="col-md-4">
            <div class="border p-3 rounded">
                <h6 class="text-muted">Status</h6>
                @if($lending->returned_at)
                    <span class="badge bg-success">Returned</span>
                @else
                    <span class="badge bg-warning text-dark">Borrowed</span>
                @endif
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="border p-3 rounded">
                <h6 class="text-muted">Notes</h6>
                <p class="mb-0">{{ $lending->notes ?? '-' }}</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="border p-3 rounded">
                <h6 class="text-muted">Date</h6>
                <p class="mb-0">
                    {{ \Carbon\Carbon::parse($lending->date)->format('d F Y') }}
                </p>
            </div>
        </div>
    </div>

    <div class="border p-3 rounded">
        <h6 class="text-muted">Operator</h6>
        <h5 class="fw-bold">{{ $lending->user->name ?? 'system' }}</h5>
    </div>

</div>

@endsection
