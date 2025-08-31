@extends('layouts.app')

@section('title', __('Tambah Pegawai'))

@section('content')
<div class="container mt-5">
    @if(session('success'))
        <div class="alert alert-success" style="background: #06D001">
            {{ session('success') }}
        </div>
    @endif
    <a href="{{ route('pegawai.index') }}" class="btn btn-primary mb-3"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
  <div class="card">
    <div class="card-header bg-navbar">
      <h2 class="center font-color">Tambah Pegawai</h2>
    </div>
    <div class="card-body">
      <form action="{{ route('pegawai.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label for="nip">ID Pegawai</label>
          <input type="text" class="form-control" id="id_pegawai" name="id_pegawai" placeholder="Masukkan ID Pegawai" required>
        </div>
        <div class="form-group">
          <label for="nip">NIP</label>
          <input type="text" class="form-control" id="nip" name="nip" placeholder="Masukkan Nomor Induk Pegawai" required>
        </div>
        <div class="form-group">
          <label for="nama">Nama</label>
          <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Pegawai" required>
        </div>
        <div class="form-group">
          <label for="jabatan">Jabatan</label>
          <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="Masukkan Jabatan Pegawai" required>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i>Tambah Pegawai</button>
      </form>
    </div>
  </div>
</div>
@endsection
