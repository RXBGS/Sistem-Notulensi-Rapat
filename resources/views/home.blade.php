@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center bg-navbar font-color">
                    <img src="{{ asset('images/logobps.png') }}" width="30" height="30" class="d-inline-block align-bottom mr-1 ">
                     {{ __('Selamat Datang') }}
                    <img src="{{ asset('images/logobps.png') }}" width="30" height="30" class="d-inline-block align-bottom mr-1 ml-1">
                </div>
                    <div class="card-body text-center font-color ">
                        <p>Sistem Notulensi Rapat</p>
                        <p> Badan Pusat Statistik Kabupaten Ngawi</p>
                        <figure class="figure">
                            <img src="{{ asset('images/logobps.png') }}" class="figure-img img-fluid w-25">
                        </figure>
                        <a href="/homedownload" class="btn btn-sm btn-primary"><i class="fa-solid fa-cloud-arrow-down mr-2"></i>Download Notulen</a>
                        <td></td>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
