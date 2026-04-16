@extends('template.sidebar')
@section('title', 'Create Lending')

@section('content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1">Lending Form</h4>
            <p class="text-muted small">Please <span class="text-danger">.fill-all</span> input form with right value.</p>
        </div>

        <form action="{{ route('lending.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label fw-semibold text-dark">Name</label>
                <input type="text" name="name" class="form-control bg-light border-0 py-3 px-4 rounded-3" placeholder="Name">
            </div>

            <div id="items-container">
                <div class="item-row mb-4">
                    <div class="row align-items-end">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Items</label>
                            <select name="items[]" class="form-select bg-light border-0 py-3 px-4 rounded-3">
                                <option selected disabled>Select Items</option>
                                @foreach($available_items as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->nama }} (Stok: {{ $item->total }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Total</label>
                            <input type="number" name="totals[]" class="form-control bg-light border-0 py-3 px-4 rounded-3" placeholder="total item">
                        </div>
                        <div class="col-md-2 text-end">
                            <button type="button" class="btn btn-danger btn-sm rounded-3 py-2 px-3 remove-item-btn" style="display: none;">
                                &times;
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <button class="btn btn-link text-decoration-none p-0 mb-2 small fw-bold text-info shadow-none"
                    type="button" id="add-item-btn">
                    + More Items
                </button>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-dark">Ket.</label>
                <textarea name="notes" rows="4" class="form-control bg-light border-0 py-3 px-4 rounded-3"></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-2 shadow-sm" style="background-color: #6c5ce7; border: none;">
                    Submit
                </button>
                <a href="{{ route('lending.index') }}" class="btn btn-light px-5 py-2 fw-bold text-muted rounded-2 border">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // Fungsi Tambah Baris
    document.getElementById('add-item-btn').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const firstRow = document.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);

        // Reset input & select di baris baru
        newRow.querySelector('select').selectedIndex = 0;
        newRow.querySelector('input').value = '';

        // Tampilkan tombol hapus di baris baru
        const removeBtn = newRow.querySelector('.remove-item-btn');
        removeBtn.style.display = 'inline-block';

        // Tambahkan fungsi hapus ke tombol X baru
        removeBtn.addEventListener('click', function() {
            newRow.remove();
        });

        container.appendChild(newRow);
    });

    // Menangani tombol hapus jika ada baris yang sudah ada (Opsional jika baris pertama mau bisa dihapus juga)
    document.querySelectorAll('.remove-item-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.item-row').remove();
        });
    });
</script>
@endsection
