<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PDF - BAZNAS Kabupaten Cirebon.</title>
    <style>
        #emp {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
            text-align: center;
        }

        #emp td,
        #emp th {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        #emp tr:nth-child(even) {
            background-color: #0bfdfd;
            text-align: center;
        }

        #emp th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            background-color: #4CAF50;
            color: #fff;
            text-align: center;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>

<table>
    <tr>
        <td><img src="{{public_path('/assets/img/logo.png')}}" style="width: 100px; height: 100px"></td>
        <td>
            <h2 style="text-align: center">Badan Amil Zakat Nasional</h2>
            <h3 style="text-align: center"><b>Kabupaten Cirebon<b></h3>
            <h4 style="text-align: center"><i>Jl. Sunan Kalijaga No.2A, Sumber, Kec. Sumber, Kabupaten Cirebon, Jawa Barat 45611<i></h4>
        </td>
    </tr>
    <tr>
        <td colspan="10">
            <hr>
        </td>
    </tr>
</table>

<body>
    <div class="card-header">
        <h2>Ringkasan Data Buku Tamu</h2>
        <p style="text-align: justify">
            Buku tamu <strong>BAZNAS Kabupaten Cirebon</strong> merupakan media pencatatan kunjungan masyarakat
            dalam rangka memperoleh layanan, informasi, konsultasi, maupun pengajuan bantuan zakat, infak,
            dan sedekah. Data buku tamu ini digunakan sebagai bahan evaluasi pelayanan BAZNAS Kabupaten Cirebon.
            Berikut ringkasan data buku tamu:
        </p>
    </div>

    <div class="card-header">
        <p style="text-align: center">Total Pengunjung : <strong>{{$customer}}</strong> orang</p>
        <p style="text-align: center">Total Layanan : <strong>{{$transaction}}</strong> kali</p>
    </div>

    <!-- 1 -->
    <h4>1. Jumlah Pengunjung Berdasarkan Pekerjaan</h4>
    <table id="emp" border="2">
        <title>Data Pengunjung - BAZNAS Kabupaten Cirebon</title>
        <thead class="thead-dark">
            <tr>
                <th>Aparatur Sipil Negara (ASN)</th>
                <th>Pelajar / Mahasiswa</th>
                <th>Pendidik (Guru / Dosen)</th>
                <th>Peneliti / Akademisi</th>
                <th>Masyarakat Umum</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$asn}}</td>
                <td>{{$student}}</td>
                <td>{{$lecturer}}</td>
                <td>{{$researcher}}</td>
                <td>{{$general_job}}</td>
            </tr>
        </tbody>
    </table>

    <!-- 2 -->
    <h4>2. Jumlah Pengunjung Berdasarkan Pendidikan Terakhir</h4>
    <table id="emp" border="2">
        <thead class="thead-dark">
            <tr>
                <th>SMP/Sederajat atau di Bawahnya</th>
                <th>SMA/SMK/Sederajat</th>
                <th>Diploma (D1/D2/D3)</th>
                <th>Sarjana (D4/S1)</th>
                <th>Magister (S2)</th>
                <th>Doktor (S3)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$smp}}</td>
                <td>{{$sma}}</td>
                <td>{{$diploma}}</td>
                <td>{{$sarjana}}</td>
                <td>{{$magister}}</td>
                <td>{{$doktor}}</td>
            </tr>
        </tbody>
    </table>

    <!-- 3 -->
    <h4>3. Jumlah Layanan Berdasarkan Jenis Pelayanan</h4>
    <table id="emp" border="2">
        <thead class="thead-dark">
            <tr>
                <th>Permohonan Informasi dan Data Zakat</th>
                <th>Konsultasi Zakat, Infak, dan Sedekah (ZIS)</th>
                <th>Pengajuan Bantuan / Rekomendasi Mustahik</th>
                <th>Layanan Umum</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$service1}}</td>
                <td>{{$service2}}</td>
                <td>{{$service3}}</td>
                <td>{{$service4}}</td>
            </tr>
        </tbody>
    </table>

    <!-- 4 -->
    <h4>4. Jumlah Layanan Berdasarkan Media Pelayanan</h4>
    <table id="emp" border="2">
        <thead class="thead-dark">
            <tr>
                <th>WhatsApp</th>
                <th>Email</th>
                <th>Facebook</th>
                <th>Instagram</th>
                <th>Datang Langsung</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$media1}}</td>
                <td>{{$media2}}</td>
                <td>{{$media3}}</td>
                <td>{{$media4}}</td>
                <td>{{$media5}}</td>
            </tr>
        </tbody>
    </table>

    <!-- 5 -->
    <h4>5. Jumlah Layanan Berdasarkan Tujuan Kunjungan</h4>
    <table id="emp" border="2">
        <thead class="thead-dark">
            <tr>
                <th>Permohonan Informasi dan Data BAZNAS</th>
                <th>Konsultasi Layanan ZIS</th>
                <th>Pengajuan Bantuan Mustahik</th>
                <th>Penelitian / Kegiatan Akademik</th>
                <th>Layanan Umum</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$purpose1}}</td>
                <td>{{$purpose2}}</td>
                <td>{{$purpose3}}</td>
                <td>{{$purpose4}}</td>
                <td>{{$purpose5}}</td>
            </tr>
        </tbody>
    </table>
</body>

</html>