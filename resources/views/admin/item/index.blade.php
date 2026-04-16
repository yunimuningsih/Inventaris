@extends('template.sidebar')
@section('title', 'Items')

@section('content')
    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 fw-bold text-dark mb-1">Items Table</h2>
                <p class="text-muted small fst-italic">Add, delete, update <span class="fw-bold">items</span></p>
            </div>
            <div class="d-flex gap-2">
                @if(auth()->user() && auth()->user()->role == '1')
                    <a href="{{ route('admin.item.export') }}" class="btn btn-outline-secondary px-3 fw-semibold small">
                        Export Excel
                    </a>
                    <a href="{{ route('admin.item.create') }}" class="btn btn-primary px-4 fw-semibold">
                        + Add Item
                    </a>
                 @endif
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-light">
                    <tr class="small text-uppercase fw-bold">
                        <th class="text-center">No</th>
                        <th class="text-center">Kategori</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Total Items</th>
                        <th class="text-center">Repair</th>
                        <th class="text-center">Available</th>
                        <th class="text-center">Lending</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    @forelse($semua_item as $index => $item)
                        <tr>
                            <td class="text-muted">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $item->category->nama_kategori ?? 'N/A' }}</td>
                            <td class="text-center fw-cold">{{ $item->nama }}</td>
                            <td class="text-center">{{ $item->total }}</td>
                            <td class="text-center text-warning fw-bold">
                                {{ $item->repair }}
                            </td>

                        <td class="text-center">{{ max(0, $item->total - $item->repair) }}</td>
                           <td class="text-center text-info fw-bold">
                                    <a href="{{ route('items.lendings', $item->id) }}" 
                                    class="badge bg-info text-decoration-none">
                                        {{ $item->lending }}
                                    </a>
                        
                            </td>
                            <td class="text-center">
                                @if(auth()->user() && auth()->user()->role == '1')
                                    <div class="d-flex justify-content-center gap-2">
                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.item.edit', $item->id) }}"
                                            class="btn btn-outline-secondary btn-sm px-4 fw-semibold rounded-2">
                                            Edit
                                        </a>

                                        {{-- Tombol Delete --}}
                                        @if($item->lending == 0 && $item->repair == 0)
                                            <form action="{{ route('admin.item.delete', $item->id) }}" method="POST" 
                                                onsubmit="return confirm('Yakin ingin menghapus item ini?');">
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
                            <td colspan="7" class="py-5 text-center text-muted fst-italic">
                                Belum ada data item.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
