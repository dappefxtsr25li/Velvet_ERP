<!DOCTYPE html>
<html>
<head>
    <title>SPK - {{ $batch->batch_code }}</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    @include('production.pdf_css')

</head>
<body>

    <header>
        <div class="brand">VELVET ERP</div>
        <div class="sub-brand">Fashion Production Management System</div>
    </header>

    <main>
        <h2 class="doc-title">Surat Perintah Kerja (SPK)</h2>

        <table class="meta-table">
            <tr>
                <td class="label">Kode Batch</td>
                <td>: <strong>{{ $batch->batch_code }}</strong></td>
            </tr>
            <tr>
                <td class="label">Produk</td>
                <td>: {{ $batch->product->name }}</td>
            </tr>
            <tr>
                <td class="label">Target Produksi</td>
                <td>: <strong>{{ $batch->quantity_target }} Pcs</strong></td>
            </tr>
            <tr>
                <td class="label">Deadline</td>
                <td style="color: #b91c1c;">: {{ \Carbon\Carbon::parse($batch->due_date)->format('d F Y') }}</td>
            </tr>
        </table>

        <h3>1. Bukti Pengambilan Bahan (Gudang)</h3>
        <p class="instruction">
            Gudang harap menyerahkan bahan sesuai daftar. Catat jumlah aktual pada kolom "Realisasi".
        </p>

        <table class="content-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Bahan Baku</th>
                    <th width="15%">Std / Pcs</th>
                    <th width="20%">Total Target</th>
                    <th width="20%">Realisasi</th>
                    <th width="10%">Paraf</th>
                </tr>
            </thead>
            <tbody>
                @foreach($batch->product->materials as $index => $material)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $material->name }}</td>
                    <td class="center">{{ $material->pivot->quantity_needed }} {{ $material->unit }}</td>
                    <td class="center bold">
                        {{ $material->pivot->quantity_needed * $batch->quantity_target }} {{ $material->unit }}
                    </td>
                    <td></td>
                    <td></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h3>2. Laporan Hasil Produksi (Diisi Operator)</h3>
        <p class="instruction">
            Setelah proses selesai, harap isi hasil produksi di bawah ini:
        </p>

        <table class="content-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Target</th>
                    <th>Hasil Bagus (Good)</th>
                    <th>Barang Cacat (Reject)</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 15px 5px;"><strong>{{ $batch->product->name }}</strong></td>
                    <td class="center">{{ $batch->quantity_target }} Pcs</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <table class="signature-table">
                <tr>
                    <td>
                        <br> <p style="margin: 0;">Diserahkan Oleh,</p>
                        <div class="signature-line">Admin Gudang</div>
                    </td>

                    <td>
                        <p style="margin: 0 0 5px 0;">Balikpapan, {{ date('d F Y') }}</p>
                        <p style="margin: 0;">Diterima Oleh,</p>
                        <div class="signature-line">Ka. Produksi</div>
                    </td>
                </tr>
            </table>
        </div>
    </main>

</body>
</html>
