@extends('layouts.app')

@section('title', __('Edit Pegawai'))

@section('content')
<div class="container mt-5">
  <div class="card">
    <div class="card-header bg-navbar">
      <h2 class="center font-color">Edit Pegawai</h2>
    </div>
    <div class="card-body">
      <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
          <label for="nip">ID Pegawai</label>
          <input type="text" class="form-control" id="id_pegawai" name="id_pegawai" value="{{ $pegawai->id_pegawai }}" required>
        </div>
        <div class="form-group">
          <label for="nip">NIP</label>
          <input type="text" class="form-control" id="nip" name="nip" value="{{ $pegawai->nip }}" required>
        </div>
        <div class="form-group">
          <label for="nama">Nama</label>
          <input type="text" class="form-control" id="nama" name="nama" value="{{ $pegawai->nama }}" required>
        </div>
        <div class="form-group">
          <label for="jabatan">Jabatan</label>
          <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ $pegawai->jabatan }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Pegawai</button>
      </form>
    </div>
  </div>
</div>
@endsection
