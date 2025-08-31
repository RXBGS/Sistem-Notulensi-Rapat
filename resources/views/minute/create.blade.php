@extends('layouts.app')

@section('title', __('Tambah Notulen'))

@section('content')
<div class="container mt-5">
    <a href="{{ route('minute.index') }}" class="btn btn-primary mb-3"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>

    <div class="card">
        <div class="card-header font-color bg-navbar text-center">
            <h2 class="center">Notulen Rapat Rutin BPS</h2>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success" style="background: #06D001">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('minute.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tanggal">Tanggal:</label>
                            <input type="date" class="form-control" name="tanggal" id="tanggal" value="{{ old('tanggal') }}">
                            <small id="tanggal-text" class="form-text text-muted"></small>
                        </div>
                        <div class="form-group">
                            <label for="topik">Topik:</label>
                            <input type="text" class="form-control" name="topik" placeholder="Masukkan Topik Pembahasan" id="topik" value="{{ old('topik') }}">
                        </div>
                        {{-- <div class="form-group">
                            <label for="waktu">Hari Pelaksanaan:</label>
                            <input type="text" class="form-control" name="waktu" placeholder="Masukkan Hari Tanggal Rapat" id="waktu" value="{{ old('waktu') }}">
                        </div> --}}
                        <div class="form-group">
                            <label for="jam">Jam Pelaksanaan:</label>
                            <input type="text" class="form-control" placeholder="Masukkan Waktu Mulai Rapat" name="jam" id="jam" value="{{ old('jam') }}">
                        </div>
                        <div class="form-group">
                            <label for="lokasi">Lokasi:</label>
                            <input type="text" class="form-control" name="lokasi" placeholder="Masukkan Lokasi Rapat" id="lokasi" value="{{ old('lokasi') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="pemimpin">Pemimpin Rapat:</label>
                            <input type="text" class="form-control" name="pemimpin" placeholder="Masukkan Pemimpin Rapat" id="pemimpin" value="{{ old('pemimpin') }}">
                        </div>
                        <div class="form-group">
                            <label for="peserta">Peserta:</label>
                            <div class="form-check" style="max-height: 200px; overflow-y: auto; border: 1px solid #ced4da; padding: 5px;">
                                @foreach($pegawai as $p)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="peserta[]" id="peserta{{ $loop->index }}" value="{{ $p->nama }}">
                                        <label class="form-check-label" for="peserta{{ $loop->index }}">
                                            {{ $p->nama }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pembuka">Rapat dibuka oleh:</label>
                            <input type="text" class="form-control" name="pembuka" placeholder="Contoh : Ibu Lilik Haryanti S.ST, M.Si Selaku Statistisi Madya" id="pembuka" value="{{ old('pembuka') }}">
                        </div>
                        <div class="form-group">
                            <label for="pembicara">Pembicara:</label>
                            <input type="text" class="form-control" name="pembicara" placeholder="Masukkan Nama Pembicara Rapat" id="pembicara" value="{{ old('pembicara') }}">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="points">Poin Pembahasan Rapat:</label>
                    <textarea class="form-control" name="points" id="points">{{ old('points') }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="penanggungjawab">Penanggung Jawab:</label>
                            <select class="form-control" name="penanggungjawab" id="penanggungjawab">
                                <option value="" selected disabled>Pilih Penanggung Jawab</option>
                                @foreach($pegawai as $p)
                                    <option value="{{ $p->nama }}" data-nip="{{ $p->nip }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="nip_penanggungjawab">NIP Penanggung Jawab:</label>
                            <input type="text" class="form-control" name="nip_penanggungjawab" id="nip_penanggungjawab" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="pembuat">Pembuat:</label>
                            <select class="form-control" name="pembuat" id="pembuat">
                                <option value="" selected disabled>Pilih Pembuat</option>
                                @foreach($pegawai as $p)
                                    <option value="{{ $p->nama }}" data-nip="{{ $p->nip }}">{{ $p->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="nip_pembuat">NIP Pembuat:</label>
                            <input type="text" class="form-control" name="nip_pembuat" id="nip_pembuat" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="foto1">Foto 1:</label>
                        <input type="file" class="form-control" name="foto1" id="foto1">
                    </div>
                    <div class="form-group">
                        <label for="foto2">Foto 2:</label>
                        <input type="file" class="form-control" name="foto2" id="foto2">
                    </div>
                    <div class="form-group">
                        <label for="foto3">Foto 3:</label>
                        <input type="file" class="form-control" name="foto3" id="foto3">
                    </div>
                    <div class="form-group">
                        <label for="foto4">Foto 4:</label>
                        <input type="file" class="form-control" name="foto4" id="foto4">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const penanggungjawabSelect = document.getElementById('penanggungjawab');
        const nipPenanggungjawabInput = document.getElementById('nip_penanggungjawab');
        const pembuatSelect = document.getElementById('pembuat');
        const nipPembuatInput = document.getElementById('nip_pembuat');

        penanggungjawabSelect.addEventListener('change', function () {
            const selectedOption = penanggungjawabSelect.selectedOptions[0];
            const nip = selectedOption.getAttribute('data-nip');
            nipPenanggungjawabInput.value = nip;
        });

        pembuatSelect.addEventListener('change', function () {
            const selectedOption = pembuatSelect.selectedOptions[0];
            const nip = selectedOption.getAttribute('data-nip');
            nipPembuatInput.value = nip;
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const tanggalInput = document.getElementById('tanggal');
        const tanggalText = document.getElementById('tanggal-text');

        // Fungsi untuk mengonversi tanggal menjadi teks bahasa Indonesia
        function formatTanggalIndonesia(tanggal) {
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(tanggal).toLocaleDateString('id-ID', options);
        }

        // Event listener untuk perubahan tanggal
        tanggalInput.addEventListener('change', function() {
            const tanggal = tanggalInput.value;
            if (tanggal) {
                tanggalText.textContent = formatTanggalIndonesia(tanggal);
            } else {
                tanggalText.textContent = '';
            }
        });

        // Menampilkan tanggal yang telah dipilih jika ada saat halaman dimuat
        if (tanggalInput.value) {
            tanggalText.textContent = formatTanggalIndonesia(tanggalInput.value);
        }
    });
</script>
@endsection
