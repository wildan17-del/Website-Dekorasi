@extends('layouts.admin')

@section('title', 'Tambah Model Dekorasi')

@section('content')
    <a href="{{ route('admin.decorations.index') }}" class="text-sm font-semibold text-rose-600 hover:underline">&larr; Kembali</a>
    <div class="mt-4 max-w-3xl rounded-xl border border-stone-200 bg-white p-6 shadow-sm">
        <h1 class="font-serif text-xl font-bold text-stone-900">Tambah Model Dekorasi</h1>
        <form method="POST" action="{{ route('admin.decorations.store') }}" enctype="multipart/form-data" class="mt-5">
            @csrf
            @include('admin.decorations._form')
        </form>
    </div>
@endsection
