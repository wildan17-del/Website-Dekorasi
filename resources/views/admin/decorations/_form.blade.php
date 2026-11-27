@php
    $decoration = $decoration ?? null;
@endphp
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-semibold">Vendor *</label>
        <select name="vendor_id" class="form-select" required>
            <option value="">-- Pilih vendor --</option>
            @foreach ($vendors as $vendor)
                <option value="{{ $vendor->id }}" {{ old('vendor_id', $decoration?->vendor_id) == $vendor->id ? 'selected' : '' }}>
                    {{ $vendor->shop_name }}{{ $vendor->is_verified ? '' : ' (belum verifikasi)' }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Nama Dekorasi *</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name', $decoration?->name) }}" placeholder="Contoh: Pelaminan Minimalis Putih">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Jenis Acara *</label>
        <select name="category" class="form-select" required>
            @foreach (\App\Models\Decoration::categoryLabels() as $key => $label)
                <option value="{{ $key }}" {{ old('category', $decoration?->category ?? 'pernikahan') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Gaya *</label>
        <select name="theme" class="form-select" required>
            @foreach (['minimalis', 'modern', 'tradisional', 'rustic', 'mewah'] as $theme)
                <option value="{{ $theme }}" {{ old('theme', $decoration?->theme) === $theme ? 'selected' : '' }}>{{ ucfirst($theme) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Harga (Rp) *</label>
        <input type="number" name="price" class="form-control" required min="0" value="{{ old('price', $decoration?->price) }}" placeholder="5000000">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Foto Dekorasi</label>
        <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
        <small class="text-muted">JPG/PNG/WebP, maks 2 MB. Kosongkan untuk pakai gambar tema.</small>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="description" rows="4" class="form-control" placeholder="Jelaskan detail dekorasi...">{{ old('description', $decoration?->description) }}</textarea>
    </div>

    @if ($decoration && $decoration->image)
        <div class="col-12">
            <label class="form-label fw-semibold">Foto Saat Ini</label>
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $decoration->imageUrl() }}" alt="{{ $decoration->name }}" style="width: 140px; height: 95px; object-fit: cover; border-radius: 10px; border: 2px solid var(--wd-gold);">
                <div class="form-check">
                    <input type="checkbox" name="remove_image" value="1" id="removeImage" class="form-check-input">
                    <label for="removeImage" class="form-check-label small">Hapus foto (kembali ke gambar tema)</label>
                </div>
            </div>
        </div>
    @endif

    <div class="col-12">
        <div class="form-check">
            <input type="checkbox" name="is_popular" value="1" id="isPopular" class="form-check-input" @checked(old('is_popular', $decoration?->is_popular))>
            <label for="isPopular" class="form-check-label">Tandai sebagai dekorasi populer (ditampilkan di beranda)</label>
        </div>
    </div>
</div>
