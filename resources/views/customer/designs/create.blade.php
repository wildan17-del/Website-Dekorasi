@extends('layouts.dashboard')

@section('title', 'Buat Desain')
@section('page_title', 'Virtual Design Wedding')

@section('sidebar')
    <a class="side-link" href="{{ route('customer.dashboard') }}">Beranda Dashboard</a>
    <a class="side-link" href="{{ route('customer.designs.index') }}">Desain Saya</a>
    <a class="side-link active" href="{{ route('customer.designs.create') }}">Buat Desain Baru</a>
    <a class="side-link" href="{{ route('customer.bookings.index') }}">Pesanan Saya</a>
    <a class="side-link" href="{{ route('decorations.index') }}">Katalog Dekorasi</a>
    <a class="side-link" href="{{ route('packages.index') }}">Paket & Harga</a>
    <a class="side-link" href="{{ route('customer.profile') }}">Profil Saya</a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel">
            <h4 class="mb-3">Kustomisasi Konsep Dekorasi</h4>
            <form method="POST" action="{{ route('customer.designs.store') }}" id="designForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Desain</label>
                    <input type="text" name="title" class="form-control" required value="{{ old('title') }}" placeholder="Contoh: Pernikahan Rustic di Magelang">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tema Dekorasi</label>
                    <select name="theme" id="inputTheme" class="form-select" required>
                        @foreach (['minimalis', 'modern', 'tradisional', 'rustic', 'mewah'] as $theme)
                            <option value="{{ $theme }}" {{ old('theme') === $theme ? 'selected' : '' }}>{{ ucfirst($theme) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Warna Dekorasi</label>
                    <select name="color" id="inputColor" class="form-select" required>
                        <option value="#f8d7da" data-accent="#e8a5ad" {{ old('color') === '#f8d7da' ? 'selected' : '' }}>Soft Pink</option>
                        <option value="#fff8f0" data-accent="#c9a227" {{ old('color') === '#fff8f0' ? 'selected' : '' }}>Cream & Gold</option>
                        <option value="#ffffff" data-accent="#8a7476" {{ old('color') === '#ffffff' ? 'selected' : '' }}>Putih Bersih</option>
                        <option value="#e8dcc0" data-accent="#8a6f4d" {{ old('color') === '#e8dcc0' ? 'selected' : '' }}>Rustic Beige</option>
                        <option value="#3d2b2e" data-accent="#c9a227" {{ old('color') === '#3d2b2e' ? 'selected' : '' }}>Gelap & Emas</option>
                        <option value="#b3401f" data-accent="#f4d58d" {{ old('color') === '#b3401f' ? 'selected' : '' }}>Merah Tradisional</option>
                    </select>
                    <div class="mt-2 d-flex gap-2" id="colorPreview">
                        <span class="theme-dot active" style="background:#f8d7da"></span>
                        <span class="theme-dot" style="background:#fff8f0"></span>
                        <span class="theme-dot" style="background:#ffffff"></span>
                        <span class="theme-dot" style="background:#e8dcc0"></span>
                        <span class="theme-dot" style="background:#3d2b2e"></span>
                        <span class="theme-dot" style="background:#b3401f"></span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Bunga</label>
                    <select name="flowers" id="inputFlowers" class="form-select" required>
                        @foreach (['Mawar Putih', 'Mawar Merah', 'Baby Breath', 'Melati', 'Anggrek', 'Tulip', 'Sunflower', 'Hortensia'] as $flower)
                            <option value="{{ $flower }}" {{ old('flowers') === $flower ? 'selected' : '' }}>{{ $flower }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ornamen</label>
                    <select name="ornaments" id="inputOrnaments" class="form-select" required>
                        @foreach (['Lampu Gantung', 'Rangkaian Daun', 'Lilin Klasik', 'Kain Sutra', 'Kerang & Mutiara', 'Kipas Kayu', 'Pita Emas', 'Dedaunan Kering'] as $ornament)
                            <option value="{{ $ornament }}" {{ old('ornaments') === $ornament ? 'selected' : '' }}>{{ $ornament }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Model Pelaminan</label>
                    <select name="pelaminan" id="inputPelaminan" class="form-select" required>
                        @foreach (['Gebyok Jawa', 'Minimalis Modern', 'Rustic Kayu', 'Mewah Keraton', 'Floral Arch', 'Taman Terbuka'] as $pelaminan)
                            <option value="{{ $pelaminan }}" {{ old('pelaminan') === $pelaminan ? 'selected' : '' }}>{{ $pelaminan }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan Tambahan (opsional)</label>
                    <textarea name="notes" rows="3" class="form-control" placeholder="Contoh: ingin suasana hangat dengan pencahayaan kuning...">{{ old('notes') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-gold">Simpan Desain</button>
                    <a href="{{ route('customer.designs.index') }}" class="btn btn-outline-gold">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel sticky-lg-top" style="top: 1rem;">
            <h5 class="mb-3">Preview Hasil Desain</h5>
            <div id="previewBox" class="rounded-4 p-4 text-center" style="background: linear-gradient(135deg, #f8d7da, #ffffff); min-height: 340px; border: 3px solid var(--wd-gold);">
                <div id="previewArch" class="mx-auto mb-3 rounded-circle" style="width: 90px; height: 90px; background: rgba(255,255,255,0.75); border: 4px solid var(--wd-gold); display:flex; align-items:center; justify-content:center; font-family: Georgia, serif; color: var(--wd-gold); font-size: 1.6rem;">AD</div>
                <span id="previewTheme" class="badge-theme text-capitalize">minimalis</span>
                <h4 id="previewTitle" class="fw-bold mt-2 mb-2" style="color: var(--wd-dark)">Nama Desainmu</h4>
                <p id="previewPelaminan" class="mb-1" style="color: var(--wd-dark)"><strong>Pelaminan:</strong> Gebyok Jawa</p>
                <p id="previewFlowers" class="mb-1 small" style="color: var(--wd-muted)"><strong>Bunga:</strong> Mawar Putih</p>
                <p id="previewOrnaments" class="mb-0 small" style="color: var(--wd-muted)"><strong>Ornamen:</strong> Lampu Gantung</p>
                <hr>
                <small class="text-muted">Preview template — kombinasi warna, tema, bunga, ornamen, dan pelaminan pilihanmu.</small>
            </div>
            <div class="alert alert-wd small mt-3 mb-0">
                    Setelah disimpan, kamu bisa mengirim desain ini ke Auliia Decoration untuk konsultasi.
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('designForm');
    const previewBox = document.getElementById('previewBox');

    function updatePreview() {
        const theme = form.theme.value;
        const colorSelect = form.color;
        const color = colorSelect.value;
        const accent = colorSelect.options[colorSelect.selectedIndex].dataset.accent || '#c9a227';

        document.getElementById('previewTheme').textContent = theme;
        document.getElementById('previewTitle').textContent = form.title.value || 'Nama Desainmu';
        document.getElementById('previewPelaminan').innerHTML = '<strong>Pelaminan:</strong> ' + form.pelaminan.value;
        document.getElementById('previewFlowers').innerHTML = '<strong>Bunga:</strong> ' + form.flowers.value;
        document.getElementById('previewOrnaments').innerHTML = '<strong>Ornamen:</strong> ' + form.ornaments.value;

        const dark = ['3d2b2e', 'b3401f'].includes(color.replace('#', ''));
        previewBox.style.background = 'linear-gradient(135deg, ' + color + ', ' + accent + '55)';
        previewBox.style.borderColor = accent;
        previewBox.querySelectorAll('h4, p').forEach(el => el.style.color = dark ? '#fff' : (el.tagName === 'H4' ? '#3d2b2e' : '#8a7476'));

        document.querySelectorAll('#colorPreview .theme-dot').forEach((dot, i) => {
            dot.classList.toggle('active', colorSelect.options[i].value === color);
        });
    }

    form.addEventListener('input', updatePreview);
    form.addEventListener('change', updatePreview);
    document.querySelectorAll('#colorPreview .theme-dot').forEach((dot, i) => {
        dot.addEventListener('click', () => {
            form.color.selectedIndex = i;
            updatePreview();
        });
    });
    updatePreview();
</script>
@endpush
