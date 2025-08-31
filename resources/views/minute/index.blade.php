@extends('layouts.app')

@section('title', __('Daftar Notulen'))

@section('content')
<div class="container mt-5">
    @if(session('success'))
        <div class="alert alert-success" style="background: #06D001">
            {{ session('success') }}
        </div>
    @endif
    <a href="{{ route('minute.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus mr-1"></i>Tambah Notulen</a>
    {{-- <a href="{{ route('minute.dashboard') }}" class="btn btn-primary mb-3"><i class="fas fa-arrow-left mr-1"></i>Kembali</a> --}}
    <div class="card">
        <div class="card-header bg-navbar">
            <h2 class="center font-color">Daftar Notulen</h2>
        </div>
        <div class="card-body">
            <form id="searchForm" action="{{ route('minute.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" id="searchInput" name="search" class="form-control" placeholder="Cari berdasarkan topik..." value="{{ request()->query('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Cari</button>
                    </div>
                </div>
            </form>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Topik</th>
                        <th>Pemimpin Rapat</th>
                        <th>Jam Pelaksanaan</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($minutes->count() > 0)
                        @foreach ($minutes as $minute)
                        <tr>
                            <td>{{ $minute->tanggal }}</td>
                            <td>{{ $minute->topik }}</td>
                            <td>{{ $minute->pemimpin }}</td>
                            <td>{{ $minute->jam }}</td>
                            <td>{{ $minute->lokasi }}</td>
                            <td>
                                <a href="{{ route('minute.download', $minute->id) }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-cloud-arrow-down"></i></a>
                                <a href="{{ route('minute.edit', $minute->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pencil"></i></a>
                                <form action="{{ route('minute.destroy', $minute->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center">
                                Item tidak ditemukan.
                                <br>
                                <a href="{{ route('minute.index') }}" class="btn btn-primary mt-3"><i class="fas fa-undo-alt mr-1"></i>Kembali</a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{ $minutes->links('pagination.custom') }}
            </div>
        </div>
    </div>
</div>
@endsection
