@php
    $package = $package ?? null;
    $facilities = old('facilities', $package?->facilities ?? ['']);
    if (! is_array($facilities)) { $facilities = ['']; }
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Nama Paket *</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $package?->name) }}" placeholder="Contoh: Paket Gold Wedding">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Tier *</label>
        <select name="tier" class="form-select" required>
            @foreach (['silver', 'gold', 'premium'] as $tier)
                <option value="{{ $tier }}" {{ old('tier', $package?->tier) === $tier ? 'selected' : '' }}>{{ ucfirst($tier) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Harga (Rp) *</label>
        <input type="number" name="price" class="form-control" required min="0" value="{{ old('price', $package?->price) }}" placeholder="15000000">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="description" rows="3" class="form-control" placeholder="Ringkasan paket...">{{ old('description', $package?->description) }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Fasilitas (satu baris satu fasilitas) *</label>
        <div id="facilityList">
            @foreach ($facilities as $index => $facility)
                <div class="input-group mb-2 facility-row">
                    <input type="text" name="facilities[]" class="form-control" value="{{ $facility }}" placeholder="Contoh: Dekorasi pelaminan 6x4 m">
                    <button type="button" class="btn btn-outline-danger remove-facility">Hapus</button>
                </div>
            @endforeach
        </div>
        <button type="button" id="addFacility" class="btn btn-sm btn-outline-gold">+ Tambah Fasilitas</button>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('addFacility').addEventListener('click', function () {
        const list = document.getElementById('facilityList');
        const row = document.createElement('div');
        row.className = 'input-group mb-2 facility-row';
        row.innerHTML = '<input type="text" name="facilities[]" class="form-control" placeholder="Contoh: Dekorasi pelaminan 6x4 m">' +
            '<button type="button" class="btn btn-outline-danger remove-facility">Hapus</button>';
        list.appendChild(row);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-facility')) {
            const rows = document.querySelectorAll('.facility-row');
            if (rows.length > 1) {
                e.target.closest('.facility-row').remove();
            } else {
                e.target.closest('.facility-row').querySelector('input').value = '';
            }
        }
    });
</script>
@endpush
