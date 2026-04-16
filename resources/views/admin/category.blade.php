@extends('template.sidebar')
@section('title', 'Categories')

@section('content')
<div class="card border-0 shadow-sm p-4">
    {{-- Header Tabel --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h4 fw-bold text-dark mb-1">Categories Table</h2>
            <p class="text-muted small fst-italic">Add, delete, update <span class="fw-bold">categories</span></p>
        </div>
        <a href="{{ route('admin.create') }}" class="btn btn-primary px-4 fw-semibold">
            + Add New
        </a>
    </div>

    @if(session('pesan'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('pesan') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr class="small text-uppercase fw-bold">
                    <th class="text-center" style="width: 50px;">No</th>
                    <th class="text-center">Name</th>
                    <th class="text-center">Division PJ</th>
                    <th class="text-center">Total Items</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody class="align-middle">
                @forelse($semua_kategori as $index => $kategori)
                <tr>
                    <td class="text-center text-muted">{{ $index + 1 }}</td>
                    <td class="text-center fw-bold">{{ $kategori->nama_kategori }}</td>
                    <td class="text-center">{{ $kategori->pj_divisi }}</td>
                    <td class="text-center">
                    <span>{{ $kategori->items_count }}</span>
                    </td>
                   <td class="text-center">
                    @if(auth()->user() && auth()->user()->role == '1')
                        <div class="d-flex justify-content-center gap-2">
                            {{-- Tombol Edit --}}
                            <a href="{{ route('admin.edit', $kategori->id) }}"
                                class="btn btn-outline-secondary btn-sm px-4 fw-semibold rounded-2">
                                Edit
                            </a>

                            {{-- Tombol Delete (Hanya muncul jika TOTAL ITEMS == 0) --}}
                            @if($kategori->items_count == 0)
                                <form action="{{ route('admin.delete', $kategori->id) }}" method="POST" 
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3 fw-semibold rounded-2">
                                        Delete
                                    </button>
                                </form>
                            @else
                                {{-- DUMMY BUTTON: Menjaga jarak agar tombol Edit di baris ini tidak bergeser ke tengah --}}
                                <button type="button" class="btn btn-outline-danger btn-sm px-3 fw-semibold rounded-2 invisible" style="pointer-events: none;">
                                    Delete
                                </button>
                            @endif
                        </div>
                    @else
                        <span class="badge bg-light text-muted fw-semibold border">View Only</span>
                    @endif
                </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-4 text-center text-muted fst-italic">
                        Belum ada data kategori.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
