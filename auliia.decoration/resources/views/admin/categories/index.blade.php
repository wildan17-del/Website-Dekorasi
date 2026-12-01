@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-stone-500">Kelola jenis dekorasi: Wedding, Lamaran, Akad, Resepsi, dll.</p>
        <a href="{{ route('admin.categories.create') }}" class="rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-500">
            + Tambah Kategori
        </a>
    </div>

    <div class="mt-5 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
        <table class="w-full text-left text-sm">
            <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                <tr>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Slug</th>
                    <th class="px-5 py-3">Deskripsi</th>
                    <th class="px-5 py-3">Jumlah Model</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($categories as $category)
                    <tr class="hover:bg-stone-50">
                        <td class="px-5 py-3 font-medium text-stone-800">{{ $category->name }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-stone-500">{{ $category->slug }}</td>
                        <td class="max-w-xs truncate px-5 py-3 text-stone-500">{{ $category->description ?: '-' }}</td>
                        <td class="px-5 py-3 text-stone-600">{{ $category->decorations_count }}</td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-semibold text-stone-700 hover:bg-stone-100">Ubah</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-stone-400">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $categories->links() }}</div>
@endsection
