@extends('layouts.app')

@section('title', __('Daftar Pegawai'))

@section('content')
<div class="container mt-5">
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus mr-1"></i>Tambah Pegawai</a>
    {{-- <a href="{{ route('dashboard') }}" class="btn btn-primary mb-3"><i class="fas fa-arrow-left mr-1"></i>Kembali</a> --}}
  <div class="card">
    <div class="card-header bg-navbar">
      <h2 class="center font-color">Daftar Pegawai</h2>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>ID Pegawai</th>
              <th>NIP</th>
              <th>Nama</th>
              <th>Jabatan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($pegawais as $pegawai)
            <tr>
              <td>{{ $pegawai->id_pegawai }}</td>
              <td>{{ $pegawai->nip }}</td>
              <td>{{ $pegawai->nama }}</td>
              <td>{{ $pegawai->jabatan }}</td>
              <td>
                <a href="{{ route('pegawai.edit', $pegawai->id_pegawai) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pencil"></i></a>
                <form action="{{ route('pegawai.destroy', $pegawai->id_pegawai) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {{ $pegawais->links('pagination.custom') }}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
    .table td, .table th {
        white-space: nowrap;
    }
</style>
@endpush
