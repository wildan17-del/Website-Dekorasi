<div class="space-y-4">
    <div>
        <label class="mb-1 block text-sm font-medium text-stone-700" for="name">Nama Kategori *</label>
        <input type="text" id="name" name="name" required maxlength="100" value="{{ old('name', $category->name ?? '') }}"
               placeholder="Contoh: Wedding, Lamaran"
               class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
        @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="mb-1 block text-sm font-medium text-stone-700" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" maxlength="500"
                  placeholder="Deskripsi singkat kategori..."
                  class="w-full rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button class="rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-500">Simpan</button>
    <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-stone-300 px-5 py-2.5 text-sm font-medium text-stone-600 hover:bg-stone-50">Batal</a>
</div>
