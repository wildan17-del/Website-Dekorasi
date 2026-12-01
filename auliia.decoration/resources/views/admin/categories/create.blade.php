@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
    <a href="{{ route('admin.categories.index') }}" class="text-sm font-semibold text-rose-600 hover:underline">&larr; Kembali</a>
    <div class="mt-4 max-w-xl rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h1 class="font-serif text-xl font-bold text-stone-900">Tambah Kategori Baru</h1>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-5">
            @csrf
            @include('admin.categories._form')
        </form>
    </div>
@endsection
