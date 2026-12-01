@extends('layouts.admin')

@section('title', 'Model Dekorasi')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-stone-500">Kelola foto, harga, persentase DP, dan status tampil model dekorasi.</p>
        <a href="{{ route('admin.decorations.create') }}" class="rounded-lg bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-500">
            + Tambah Model
        </a>
    </div>

    <div class="mt-5 rounded-xl border border-stone-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('admin.decorations.index') }}" class="grid gap-3 md:grid-cols-3">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama model..."
                   class="rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
            <select name="kategori" class="rounded-lg border-stone-300 text-sm focus:border-rose-500 focus:ring-rose-500">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('kategori') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-500">Filter</button>
        </form>
    </div>

    <div class="mt-5 overflow-hidden rounded-xl border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase text-stone-500">
                    <tr>
                        <th class="px-5 py-3">Foto</th>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">DP</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($decorations as $decoration)
                        <tr class="hover:bg-stone-50">
                            <td class="px-5 py-3">
                                <div class="h-12 w-16 overflow-hidden rounded-md bg-stone-100">
                                    @if ($decoration->image)
                                        <img src="{{ asset('storage/'.$decoration->image) }}" alt="" class="h-full w-full object-cover">
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3">
                                <a href="{{ route('decorations.show', $decoration) }}" target="_blank" class="font-medium text-stone-800 hover:text-rose-600">
                                    {{ $decoration->name }}
                                </a>
                                @if ($decoration->is_recommended)
                                    <span class="ml-1 rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">Rekomendasi</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-stone-600">{{ $decoration->category->name ?? '-' }}</td>
                            <td class="px-5 py-3 font-semibold text-stone-800">{{ rp($decoration->price) }}</td>
                            <td class="px-5 py-3 text-stone-600">{{ $decoration->dp_percent }}%</td>
                            <td class="px-5 py-3">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $decoration->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-stone-600' }}">
                                    {{ $decoration->is_active ? 'Tayang' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.decorations.edit', $decoration) }}"
                                       class="rounded-lg border border-stone-300 px-3 py-1.5 text-xs font-semibold text-stone-700 hover:bg-stone-100">Ubah</a>
                                    <form method="POST" action="{{ route('admin.decorations.destroy', $decoration) }}"
                                          onsubmit="return confirm('Hapus model {{ $decoration->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-stone-400">Belum ada model dekorasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $decorations->links() }}</div>
@endsection
