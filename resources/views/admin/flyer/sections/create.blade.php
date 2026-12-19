@extends('layouts.admin')

@section('title', 'Tambah Bagian')
@section('eyebrow', 'Kabar & Brosur · Bagian Baru')

@section('header-actions')
    <a href="{{ route('admin.flyer.index') }}" class="admin-btn admin-btn--ghost">
        <x-icon name="arrow-left" size="15" />
        Kembali
    </a>
@endsection

@section('content')
    @include('admin.flyer.sections._form', ['section' => $section])
@endsection
