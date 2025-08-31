<!-- resources/views/minute/homedownload.blade.php -->

@extends('layouts.app')

@section('title', __('Daftar Notulen'))

@section('content')
<div class="container mt-5">
    <a href="{{ route('home') }}" class="btn btn-primary mb-3">Kembali</a>

  <div class="card">
    <div class="card-header bg-navbar">
      <h4 class="text-center" style="color: #000; font-family: 'Poppins', sans-serif; text-transform: uppercase; font-weight: 700;">
        Notulensi Rapat Badan Pusat Statistik Kabupaten Ngawi
      </h4>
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
            <th>Jam Pelaksanaan</th>
            <th>Pemimpin Rapat</th>
            <th>Pembicara</th>
            <th> </th>
          </tr>
        </thead>
        <tbody>
          @foreach ($minutes as $minute)
          <tr>
            <td>{{ $minute->tanggal }}</td>
            <td>{{ $minute->topik }}</td>
            <td>{{ $minute->jam }}</td>
            <td>{{ $minute->pemimpin }}</td>
            <td>{{ $minute->pembicara }}</td>
            <td>
              <a href="{{ route('minute.download', $minute->id) }}" class="btn btn-sm btn-primary">
                <i class="fa-solid fa-cloud-arrow-down"></i> Download
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      <div class="d-flex justify-content-center">
        {{ $minutes->links('pagination.custom') }}
    </div>
    </div>
  </div>
</div>
@endsection
