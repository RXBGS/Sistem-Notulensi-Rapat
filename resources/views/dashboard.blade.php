@extends('layouts.app')

@section('title', __('Dashboard Notulen'))

@section('content')
<div class="container mt-5">
    <div class="row">
        <!-- Card untuk Jumlah Notulen -->
        <div class="col-md-6">
            <a href="{{ route('minute.index') }}" class="text-decoration-none font-color text-white ">
                <div class="card" style="background-color: #87CEFA">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="font-family: 'Poppins', sans-serif; text-transform: uppercase; font-weight: 700;">Jumlah Notulen</h5>
                        <p class="card-text" style="font-size: 2rem;">{{ $totalMinute }}</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Card untuk Jumlah Karyawan -->
        <div class="col-md-6">
            <a href="{{ route('pegawai.index') }}" class="text-decoration-none font-color text-white">
                <div class="card" style="background-color: #FFA500">
                    <div class="card-body dash-notulen text-center">
                        <h5 class="card-title" style="font-family: 'Poppins', sans-serif;text-transform: uppercase; font-weight: 700;">Jumlah Karyawan</h5>
                        <p class="card-text" style="font-size: 2rem;">{{ $totalPegawai }}</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header bg-navbar">
            <h4 class="text-center" style="color: #000; font-family: 'Poppins', sans-serif;
            text-transform: uppercase; font-weight: 700;">Notulensi Rapat Badan Pusat Statistik Kabupaten Ngawi</h4>
        </div>
        <div class="card-body">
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
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{ $minutes->links('pagination.custom') }}
            </div>
        </div>
    </div>
</div>
@endsection
