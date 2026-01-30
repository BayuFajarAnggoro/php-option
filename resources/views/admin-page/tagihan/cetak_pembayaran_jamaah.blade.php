<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Invoice</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 50px;
        }

        p {
            margin: 0 0 2px 0;
        }

        th {
            text-align: left;
            padding: 10px 0;
        }

        table {
            border-collapse: separate;
            border-spacing: 0pt;
            border-radius: 10px;
        }

        table tr:first-child th:first-child,
        table tr:first-child td:first-child {
            border-top-left-radius: 10px;
        }

        table tr:first-child th:last-child,
        table tr:first-child td:last-child {
            border-top-right-radius: 10px;
        }

        table tr:last-child th:first-child,
        table tr:last-child td:first-child {
            border-bottom-left-radius: 10px;
        }

        table tr:last-child th:last-child,
        table tr:last-child td:last-child {
            border-bottom-right-radius: 10px;
        }
    </style>
</head>

<body>
    {{-- <div style="padding: 10px; background-color:#F2F5F9; border-radius:10px"> --}}
    <table style=" width: 100%;">
        <tr>
            <td style="width: 25%;">
                {{-- <div style="border-bottom:2px solid #C4C4C4; padding: 0 0 10px 0"> --}}
                <img src="{{ public_path('assets/logo-kantor/' . @$travel['LogoKantor']) }}" style="width:150px" alt="">
                {{-- </div> --}}
            </td>
            <td style="width: 75%;text-align:center;">
                <b style="color:black; font-size: 20pt;">{{ @$travel['NamaTravel'] }}</b><br>
                <b style=" color: #60737D; font-size: 14pt;">Umroh dan Haji Travel</b> <br><br>
                {{ @$travel['Alamat'] }}<br>
                Telp: {{ @$travel['TelpCP'] }}, Email: <br>
                Website: <br><br>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div style="border-bottom: 2px solid black; margin-bottom: 1px;">
                </div>
                <div style="border-bottom: 2px solid black; margin-bottom: 20px;">
                </div>
            </td>
        </tr>
        <tr style="border-bottom:2px solid #040404;">
            <td colspan="2" style="width: 100%;text-align:center;">
                <b style="color:black; font-size: 12pt;">Pembayaran Jamaah</b><br>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <br>
            </td>
        </tr>
    </table>
    <table style=" width: 100%;">
        <tr style="border-radius: 10px 0 0 0;">
            <td width="30%"
                style="border-radius: 10px 0 0 0; background-color:#f1f1f1; border:1px solid #8b8b8b; padding: 10px;">
                <p style="color: #000000">Tanggal</p>
            </td>
            <td width="70%" style="border:1px solid #8b8b8b; padding: 10px;">
                {{ @$data_cetak['Tanggal'] == '' ? '' : $data_cetak['Tanggal'] }}</td>
        </tr>
        <tr style="border:1px solid#8b8b8b; padding: 10px;">
            <td width="30%" style="background-color:#f1f1f1; border:1px solid #8b8b8b; padding: 10px;">
                <p style="color: #000000">Nama Jamaah</p>
            </td>
            <td width="70%" style="border:1px solid #8b8b8b; padding: 10px;">{{ $data_cetak['NamaJamaah'] }}</td>
        </tr>
        <tr style="border:1px solid#8b8b8b; padding: 10px;">
            <td width="30%" style="background-color:#f1f1f1; border:1px solid #8b8b8b; padding: 10px;">
                <p style="color: #000000">Nama Paket</p>
            </td>
            <td width="70%" style="border:1px solid #8b8b8b; padding: 10px;">{{ $data_cetak['NamaPaket'] }}</td>
        </tr>
        <tr style="border:1px solid#8b8b8b; padding: 10px;">
            <td width="30%" style="background-color:#f1f1f1; border:1px solid #8b8b8b; padding: 10px;">
                <p style="color: #000000">Harga Paket</p>
            </td>
            <td width="70%" style="border:1px solid #8b8b8b; padding: 10px;">{{ $data_cetak['HargaPaket'] }}</td>
        </tr>
        <tr style="border:1px solid#8b8b8b; padding: 10px;">
            <td width="30%" style="background-color:#f1f1f1; border:1px solid #8b8b8b; padding: 10px;">
                <p style="color: #000000">Potongan Voucher</p>
            </td>
            <td width="70%" style="border:1px solid #8b8b8b; padding: 10px;">{{ $data_cetak['PotonganVoucher']??'-' }}</td>
        </tr>
        <tr style="border:1px solid#8b8b8b; padding: 10px;">
            <td width="30%" style="background-color:#f1f1f1; border:1px solid #8b8b8b; padding: 10px;">
                <p style="color: #000000">Terbayar</p>
            </td>
            <td width="70%" style="border:1px solid #8b8b8b; padding: 10px;">{{ $data_cetak['Terbayar'] }}</td>
        </tr>
        <tr style="border:1px solid#8b8b8b; padding: 10px;">
            <td width="30%" style="background-color:#f1f1f1; border:1px solid #8b8b8b; padding: 10px;">
                <p style="color: #000000">Sisa Tagihan</p>
            </td>
            <td width="70%" style="border:1px solid #8b8b8b; padding: 10px;">{{ $data_cetak['SisaTagihan'] }}</td>
        </tr>
        <tr style="border:1px solid#8b8b8b; padding: 10px;">
            <td width="30%" style="background-color:#f1f1f1; border:1px solid #8b8b8b; padding: 10px;">
                <p style="color: #000000">Keterangan</p>
            </td>
            <td width="70%" style="border:1px solid #8b8b8b; padding: 10px;">{{ $data_cetak['Keterangan'] }}</td>
        </tr>
        <tr style="border:1px solid#8b8b8b; padding: 10px;">
            <td width="30%" style="background-color:#f1f1f1; border:1px solid #8b8b8b; padding: 10px;">
                <p style="color: #000000">Nominal Pembayaran</p>
            </td>
            <td width="70%" style="border:1px solid #8b8b8b; padding: 10px;">{{ $data_cetak['NominalPembayaran'] }}</td>
        </tr>
    </table>
    {{-- </div> --}}

    {{-- <div style="margin:1rem 0 0 0">
        <table style="width: 100%;">
            <tr>
                <th>Deskripsi</th>
                <th>Jumlah Jamaah</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>
            <tr>
                <td style="color:#60737D">{{ $NamaPaket }}</td>
                <td style="color:#60737D">{{ $JumlahJamaah }}</td>
                <td style="color:#60737D">{{ $NominalPaid }}</td>
                <td style="color:#60737D">{{ $Total }}</td>
            </tr>
        </table>
    </div> --}}

    {{-- <div style="width:100%">
        <div style="width: 60%;"></div>
        <div style="padding: 10px; background-color:#F2F5F9; border-radius:10px; width:40%; float:right; text-align:right; margin:2rem 0 0 0">
            Total (Rupiah): <b style="font-size: 16pt;">{{ $Total }}</b>
        </div>
    </div> --}}

    {{-- <div style="margin:8rem 0 0 0;padding: 10px; background-color:#F2F5F9; border-radius:10px;">
        <b>Daftar Jama'ah:</b>
        <table style="width: 100%;">
            <tr>
                <td style="padding: 0 10px 0 10px;">
                    @foreach ($JamaahPaket as $key => $row)
                        <div>{{ $loop->iteration }}. {{ $row->NamaJamaah }}</div>
                    @endforeach
                </td>
            </tr>
        </table>
    </div> --}}
</body>

</html>
