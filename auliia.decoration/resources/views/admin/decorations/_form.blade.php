<div class="grid gap-4 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium text-stone-700" for="name">Nama Model *</label>
        <input type="text" id="name" name="name" required maxlength="150"
               value="{{ old('name', $decoration->name ?? '') }}"
               placeholder="Contoh: Paket Wedding Rose Gold"
               class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-stone-700" for="category_id">Kategori *</label>
        <select id="category_id" name="category_id" required
                class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $decoration->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-stone-700" for="dp_percent">Persentase DP (%) *</label>
        <input type="number" id="dp_percent" name="dp_percent" min="1" max="100" required
               value="{{ old('dp_percent', $decoration->dp_percent ?? 30) }}"
               class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        @error('dp_percent') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-stone-700" for="price">Harga Paket (Rp) *</label>
        <input type="number" id="price" name="price" min="0" step="1000" required
               value="{{ old('price', $decoration->price ?? '') }}"
               placeholder="5000000"
               class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        @error('price') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-stone-700" for="image">
            Foto Utama {{ isset($decoration) && $decoration->image ? '(kosongkan jika tidak diganti)' : '*' }}
        </label>
        <input type="file" id="image" name="image" accept="image/*"
               {{ isset($decoration) && $decoration->image ? '' : 'required' }}
               class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        <p class="mt-1 text-xs text-stone-400">Format JPG/PNG/WEBP, maks 4 MB.</p>
        @error('image') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-1 block text-sm font-medium text-stone-700" for="description">Deskripsi *</label>
        <textarea id="description" name="description" rows="5" required
                  placeholder="Jelaskan isi paket: backdrop, kursi, bunga, lighting, durasi pemasangan..."
                  class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">{{ old('description', $decoration->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-5 flex flex-wrap gap-6">
    <label class="flex items-center gap-2 text-sm text-stone-700">
        <input type="checkbox" name="is_recommended" value="1" class="rounded border-stone-300 text-rose-600 focus:ring-rose-500"
               @checked(old('is_recommended', $decoration->is_recommended ?? false))>
        Tampilkan sebagai rekomendasi
    </label>
    <label class="flex items-center gap-2 text-sm text-stone-700">
        <input type="checkbox" name="is_active" value="1" class="rounded border-stone-300 text-rose-600 focus:ring-rose-500"
               @checked(old('is_active', $decoration->is_active ?? true))>
        Tayangkan di katalog (aktif)
    </label>
</div>

<div class="mt-6 flex gap-3">
    <button class="rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-500">Simpan</button>
    <a href="{{ route('admin.decorations.index') }}" class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-medium text-stone-600 hover:bg-stone-50">Batal</a>
</div>
