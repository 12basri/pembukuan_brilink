<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan PDF Pembukuan BRILink - <?= esc($label_periode) ?></title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 0;
            padding: 15px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }

        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #1e3a8a;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0 0;
            font-size: 11px;
            color: #475569;
        }

        .meta {
            text-align: right;
            font-size: 10px;
            color: #475569;
        }

        .summary-box {
            display: flex;
            gap: 12px;
            margin-bottom: 14px;
        }

        .card {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 12px;
            flex: 1;
            background: #f8fafc;
        }

        .card span {
            display: block;
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
        }

        .card strong {
            font-size: 13px;
            color: #0f172a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5px;
        }

        th,
        td {
            border: 1px solid #94a3b8;
            padding: 5px 6px;
        }

        thead th {
            background-color: #e2e8f0;
            color: #0f172a;
            font-weight: bold;
            text-align: center;
        }

        tfoot td {
            background-color: #f1f5f9;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .no-print {
            margin-bottom: 15px;
            padding: 10px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-print {
            background: #1d4ed8;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="no-print">
        <span>Gunakan opsi <strong>"Save as PDF" / "Simpan sebagai PDF"</strong> pada jendela cetak browser Anda.</span>
        <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <div>
            <h1>Laporan Pembukuan Agen BRILink</h1>
            <p><strong>Periode:</strong> <?= esc($label_periode) ?> &nbsp;|&nbsp; <strong>Rekening:</strong> <?= esc($nama_bank) ?></p>
        </div>
        <div class="meta">
            <div>Dicetak pada: <?= date('d/m/Y H:i') ?></div>
            <div>Petugas: <?= esc(session()->get('nama_lengkap') ?? 'Admin') ?></div>
        </div>
    </div>

    <div class="summary-box">
        <div class="card">
            <span>Total Keuntungan Admin</span>
            <strong>Rp <?= number_format($summary['laba_bersih'], 0, ',', '.') ?></strong>
            <div style="font-size:9px; color:#475569;">Tunai: Rp <?= number_format($summary['adm_tunai'], 0, ',', '.') ?> | Non-Tunai: Rp <?= number_format($summary['adm_non_tunai'], 0, ',', '.') ?></div>
        </div>
        <div class="card">
            <span>Total Perputaran Nominal</span>
            <strong>Rp <?= number_format($summary['nominal'], 0, ',', '.') ?></strong>
            <div style="font-size:9px; color:#475569;"><?= $summary['total_trx'] ?> Transaksi</div>
        </div>
        <div class="card">
            <span>Mutasi Rekening (Masuk / Keluar)</span>
            <strong>+<?= number_format($summary['rek_masuk'], 0, ',', '.') ?> / -<?= number_format($summary['rek_keluar'], 0, ',', '.') ?></strong>
        </div>
        <div class="card">
            <span>Mutasi Kas Laci (Masuk / Keluar)</span>
            <strong>+<?= number_format($summary['laci_masuk'], 0, ',', '.') ?> / -<?= number_format($summary['laci_keluar'], 0, ',', '.') ?></strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2">NO</th>
                <th rowspan="2">Tgl. Transaksi</th>
                <th rowspan="2">Jenis Transaksi</th>
                <th rowspan="2">Bank</th>
                <th rowspan="2">Nominal</th>
                <th colspan="2">Administrasi</th>
                <th colspan="2">Saldo Rekening</th>
                <th rowspan="2">Sisa Saldo Rek</th>
                <th colspan="2">Saldo Laci</th>
                <th rowspan="2">Sisa Saldo Laci</th>
                <th rowspan="2">Keterangan</th>
            </tr>
            <tr>
                <th>Tunai</th>
                <th>Non Tunai</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Masuk</th>
                <th>Keluar</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transaksi)) : ?>
                <tr>
                    <td colspan="14" class="text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            <?php else : ?>
                <?php foreach ($transaksi as $i => $t) : ?>
                    <tr>
                        <td class="text-center"><?= $i + 1 ?></td>
                        <td class="text-center"><?= esc($t['tgl_transaksi']) ?></td>
                        <td><?= esc($t['nama_transaksi']) ?></td>
                        <td class="text-center"><?= esc($t['nama_bank']) ?></td>
                        <td class="text-right"><?= number_format($t['nominal'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($t['adm_tunai'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($t['adm_non_tunai'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($t['saldo_rekening_masuk'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($t['saldo_rekening_keluar'], 0, ',', '.') ?></td>
                        <td class="text-right"><strong><?= number_format($t['sisa_saldo_rekening'], 0, ',', '.') ?></strong></td>
                        <td class="text-right"><?= number_format($t['saldo_laci_masuk'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($t['saldo_laci_keluar'], 0, ',', '.') ?></td>
                        <td class="text-right"><strong><?= number_format($t['sisa_saldo_laci'], 0, ',', '.') ?></strong></td>
                        <td><?= esc($t['keterangan_tambahan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <?php if (!empty($transaksi)) : ?>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-center">TOTAL KESELURUHAN</td>
                    <td class="text-right"><?= number_format($summary['nominal'], 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($summary['adm_tunai'], 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($summary['adm_non_tunai'], 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($summary['rek_masuk'], 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($summary['rek_keluar'], 0, ',', '.') ?></td>
                    <td class="text-center">-</td>
                    <td class="text-right"><?= number_format($summary['laci_masuk'], 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($summary['laci_keluar'], 0, ',', '.') ?></td>
                    <td class="text-center">-</td>
                    <td></td>
                </tr>
            </tfoot>
        <?php endif; ?>
    </table>

</body>

</html>