@extends('layouts.base')

@section('page-title', 'Karyawan')
@section('page-subtitle', 'Kelola data karyawan perusahaan')

@section('page-actions')
    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">+ Tambah Karyawan</a>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Karyawan</li>
@endsection

@section('content')
    {{-- konten halaman --}}

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span class="fw-semibold" style="font-size:13.5px">Daftar Karyawan</span>
    
            {{-- Search --}}
            <div class="d-flex align-items-center gap-2">
                <form method="GET" action="{{ route('admin.employees.index') }}" id="searchForm">
                    {{-- Pertahankan sort & dir saat search --}}
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                        <input type="hidden" name="dir" value="{{ request('dir') }}">
                    @endif

                    <input type="text"
                        name="search"
                        id="searchInput"
                        class="form-control form-control-sm"
                        placeholder="Cari karyawan..."
                        value="{{ request('search') }}"
                        style="width: 200px">
                </form>
                <!-- <input type="text" id="searchInput" class="form-control form-control-sm"
                    placeholder="Cari departemen..." style="width: 200px"> -->
                <span class="text-muted" style="font-size:12px" id="rowCount"></span>
            </div>
        </div>
    </div>
@endsection