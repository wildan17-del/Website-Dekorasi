@extends('layouts.admin')

@section('title', 'Ubah Kategori')

@section('content')
    <a href="{{ route('admin.categories.index') }}" class="text-sm font-semibold text-rose-600 hover:underline">&larr; Kembali</a>
    <div class="mt-4 max-w-xl rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h1 class="font-serif text-xl font-bold text-stone-900">Ubah Kategori: {{ $category->name }}</h1>
        <p class="mt-1 text-sm text-stone-500">Slug: <code class="font-mono text-xs">{{ $category->slug }}</code></p>
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-5">
            @csrf @method('PUT')
            @include('admin.categories._form')
        </form>
    </div>
@endsection
