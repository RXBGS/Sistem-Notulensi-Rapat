<!DOCTYPE html>
<html>
<head>
    <title>Notulen {{ $topik }}</title>
    <style>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            border: 1px solid #000;
            padding: 2px;
        }
        .center {
            text-align: center;
        }
        .no-border {
            border: none;
        }
        .small {
            font-size: 12pt;
        }
        .bold {
            font-weight: bold;
        }
        .label {
            width: 200px; /* Set a fixed width or use flex for dynamic width */
        }
        .colon {
            width: 20px; /* Adjust width as needed */
            text-align: center;
        }
        .value {
            width: calc(100% - 220px); /* Adjust width based on label and colon width */
        }
        ol {
            margin: 0;
            padding-left: 20px;
        }
        @page {
            size: 210mm 330mm;
            margin: 10mm;
        }
        @page {
            orientation: portrait;
        }
        body {
            width: calc(210mm - 20mm);
        }
        @media print {
            body {
                font-family: "Times New Roman", serif;
                font-size: 12pt;
            }
            table {
                font-family: "Times New Roman", serif;
                font-size: 12pt;
            }
            .small {
                font-size: 12pt;
            }
            ol {
                margin: 0;
                padding-left: 20px;
            }
        }
    </style>
</head>
<body>
    <table class="no-border">
        <tr>
            <td colspan="3" class="center no-border">
                <span class="bold">Notulen Tanggal {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</span>
            </td>
        </tr>
        <tr>
            <td class="label no-border">Topik</td>
            <td class="colon no-border">:</td>
            <td class="value no-border">{{ $topik }}</td>
        </tr>
        <tr>
            <td class="label no-border">Waktu</td>
            <td class="colon no-border">:</td>
            <td class="value no-border">{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <td class="label no-border">Jam Pelaksanaan</td>
            <td class="colon no-border">:</td>
            <td class="value no-border">{{ $jam }}</td>
        </tr>
        <tr>
            <td class="label no-border">Lokasi</td>
            <td class="colon no-border">:</td>
            <td class="value no-border">{{ $lokasi }}</td>
        </tr>
        <tr>
            <td class="label no-border">Pemimpin Rapat</td>
            <td class="colon no-border">:</td>
            <td class="value no-border">{{ $pemimpin }}</td>
        </tr>
        <tr>
            <td class="label no-border">Peserta Rapat</td>
            <td class="colon no-border">:</td>
            <td class="value no-border">
                @if(isset($selectedPeserta))
                {{ implode(', ', $selectedPeserta) }}
                @endif
            </td>
        </tr>
    </table>

    <p class="small">
        Rapat dibuka oleh {{ $pembuka }} Kabupaten Ngawi. Poin - poin dalam rapat:
    </p>

    <p class="small">
        {{ $pembicara }} menekankan poin - poin penting antara lain:
    </p>

    @php
    $points = explode("\n", $minute->points);
    $poinRapatCount = count($points);
    @endphp
    @for ($i = 0; $i < $poinRapatCount; $i++)
    <p class="small" style="margin: 0;">{{ $i + 1 }}. {{ $points[$i] }}</p>
    @endfor

    <br>
    <br>
    <table class="no-border">
        <tr>
            <td class="center no-border">
                <span class="small">Penanggungjawab Rapat</span><br />
                <span class="small">{{ $penanggungjawab }}</span><br />
                <br>
                <br>
                <br>
                <span class="small">{{ $nip_penanggungjawab }}</span>
            </td>
            <td class="no-border"></td>
            <td class="center no-border">
                <span class="small">Pembuat Notulen</span><br />
                <span class="small">{{ $pembuat }}</span><br />
                <br>
                <br>
                <br>
                <span class="small">{{ $nip_pembuat }}</span>
            </td>
        </tr>
    </table>

    <div class="page-break"></div>

    <div class="photo-container">
        <h4>DOKUMENTASI RAPAT DINAS {{ $tanggal }}</h4>

        <div class="photo">
            <img src="/image/{{$minute->foto1}}" alt="" class="img-fluid" width="100">
            <p class="caption"></p>
        </div>
        <div class="photo">
            <img src="/image/{{$minute->foto2}}" alt="" class="img-fluid" width="100">
            <p class="caption"></p>
        </div>
        <div class="photo">
            <img src="/image/{{$minute->foto3}}" alt="" class="img-fluid" width="100">
            <p class="caption"></p>
        </div>
        <div class="photo">
            <img src="/image/{{$minute->foto4}}" alt="" class="img-fluid" width="100">
            <p class="caption"></p>
        </div>
        {{-- <div class="photo">
            <img src="/image/{{$minute->foto1}}" alt="" class="img-fluid" width="100">
            {{-- <img src="{{ asset('images/' . $minute->foto1) }}" alt="Foto 1">
            <p class="caption"></p>
        </div>
        <div class="photo">
            <img src="{{ asset('images/' . $minute->foto2) }}" alt="Foto 2">
            <p class="caption"></p>
        </div>
        <div class="photo">
            <img src="{{ asset('images/' . $minute->foto3) }}" alt="Foto 3">
            <p class="caption"></p>
        </div>
        <div class="photo">
            <img src="{{ asset('images/' . $minute->foto4) }}" alt="Foto 4">
            <p class="caption"></p>
        </div> --}}
    </div>
</body>
</html>
