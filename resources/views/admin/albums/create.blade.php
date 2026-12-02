@extends('layouts.admin')

@section('title', 'Buat Album')
@section('heading', 'Buat Album')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">
        <a href="{{ route('admin.albums.index') }}" class="focus-brand inline-flex items-center gap-2 rounded-full text-xs font-medium text-stone-500 transition hover:text-brand-900 dark:text-stone-400 dark:hover:text-brand-200">
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6" /></svg>
            Kembali ke kelola album
        </a>

        @include('admin.albums._form')
    </div>
@endsection
