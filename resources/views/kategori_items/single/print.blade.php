{{-- resources/views/kategori-items/pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Kategori Item - {{$data->nama}}</title>
    <style>
        * {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        body {
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
        }
        .detail-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .detail-table th {
            width: 150px;
            text-align: left;
            font-weight: bold;
        }
        .detail-table td {
            padding: 3px 0;
        }
        .badge {
            background-color: #0d6efd;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .items-table th {
            background-color: #343a40;
            color: white;
            padding: 8px;
            text-align: left;
            border: 1px solid #dee2e6;
        }
        .items-table td {
            padding: 6px 8px;
            border: 1px solid #dee2e6;
        }
        .items-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .items-table tr:hover {
            background-color: #e9ecef;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            border-top: 1px solid #000;
            padding-top: 10px;
        }
        .signature {
            float: right;
            text-align: center;
            margin-right: 50px;
        }
        .signature .line {
            margin-top: 60px;
            border-top: 1px solid #000;
            width: 150px;
        }
        .total-row {
            background-color: #e9ecef !important;
            font-weight: bold;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            padding: 5px;
            background-color: #f8f9fa;
            border-left: 4px solid #0d6efd;
        }
        .empty-message {
            text-align: center;
            padding: 20px;
            color: #666;
            font-style: italic;
        }
        .print-date {
            font-size: 10px;
            color: #666;
            text-align: right;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header">
        <h2>Detail Kategori Item</h2>
        <p>{{ config('app.name') }}</p>
    </div>

    {{-- Print Date --}}
    <div class="print-date">
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
    </div>

    {{-- Kategori Detail --}}
    <div class="section-title">Informasi Kategori</div>
    <table class="detail-table">
        <tr>
            <th>Kode</th>
            <td>: {{$data->kode}}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <td>: {{$data->nama}}</td>
        </tr>
        <tr>
            <th>Total Item</th>
            <td>: {{$data->masterItems->count()}} Item</td>
        </tr>
    </table>

    {{-- Items Table --}}
    <div class="section-title">Daftar Master Item</div>
    @if($data->masterItems->isEmpty())
        <div class="empty-message">
            Belum ada master item yang terhubung
        </div>
    @else
        <table class="items-table">
            <thead>
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th width="10%">Kode</th>
                    <th width="25%">Nama</th>
                    <th width="15%" class="text-right">Harga Beli</th>
                    <th width="10%" class="text-center">Laba</th>
                    <th width="15%" class="text-right">Harga Jual</th>
                    <th width="10%" class="text-center">Jenis</th>
                    <th width="10%">Supplier</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalHargaBeli = 0;
                    $totalHargaJual = 0;
                @endphp

                @foreach($data->masterItems as $index => $item)
                    @php
                        $harga_jual = $item->harga_beli + $item->harga_beli * $item->laba / 100;
                        $harga_jual = round($harga_jual);
                        $totalHargaBeli += $item->harga_beli;
                        $totalHargaJual += $harga_jual;
                    @endphp
                    <tr>
                        <td class="text-center">{{$index + 1}}</td>
                        <td>{{$item->kode}}</td>
                        <td>{{$item->nama}}</td>
                        <td class="text-right">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-center">{{$item->laba}}%</td>
                        <td class="text-right">Rp {{ number_format($harga_jual, 0, ',', '.') }}</td>
                        <td class="text-center">{{$item->jenis}}</td>
                        <td>{{$item->supplier}}</td>
                    </tr>
                @endforeach

                {{-- Total Row --}}
                <tr class="total-row">
                    <td colspan="3" class="text-right">Total:</td>
                    <td class="text-right">Rp {{ number_format($totalHargaBeli, 0, ',', '.') }}</td>
                    <td></td>
                    <td class="text-right">Rp {{ number_format($totalHargaJual, 0, ',', '.') }}</td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <div class="signature">
            <p>{{ \Carbon\Carbon::now()->format('d F Y') }}</p>
            <p>Mengetahui,</p>
            <div class="line"></div>
            <p>( _________________ )</p>
        </div>
        <div style="clear:both"></div>
    </div>

</body>
</html>