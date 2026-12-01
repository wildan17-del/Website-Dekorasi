@extends('layouts.admin')

@section('title', 'Ubah Model Dekorasi')

@section('content')
    <a href="{{ route('admin.decorations.index') }}" class="text-sm font-semibold text-rose-600 hover:underline">&larr; Kembali</a>
    <div class="mt-4 max-w-3xl rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="font-serif text-xl font-bold text-stone-900">Ubah: {{ $decoration->name }}</h1>
                <p class="mt-1 text-sm text-stone-500">Slug: <code class="font-mono text-xs">{{ $decoration->slug }}</code></p>
            </div>
            @if ($decoration->image)
                <img src="{{ asset('storage/'.$decoration->image) }}" alt="" class="h-20 w-28 rounded-lg border border-stone-200 object-cover">
            @endif
        </div>

        <form method="POST" action="{{ route('admin.decorations.update', $decoration) }}" enctype="multipart/form-data" class="mt-5">
            @csrf @method('PUT')
            @include('admin.decorations._form')
        </form>
    </div>
@endsection
