<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Laporan Penjualan') ?></title>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; color: #1f1623; background: #fff7fa; margin: 0; padding: 24px; }
        .wrap { max-width: 960px; margin: 0 auto; background: #fff; border: 1px solid #ffcfdf; border-radius: 18px; padding: 28px; }
        .hdr { border-bottom: 2px solid #cc3a70; padding-bottom: 12px; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: flex-end; }
        h1 { margin: 0; font-size: 22px; color: #cc3a70; }
        .muted { color: #6a5170; font-size: 12px; margin: 2px 0; }
        .grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
        .box { border: 1px solid #ffe6ee; background: #fff7fa; border-radius: 12px; padding: 12px; }
        .box .lbl { font-size: 11px; color: #6a5170; }
        .box .val { font-size: 17px; font-weight: 800; color: #2a1f2d; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 10px; }
        th, td { border: 1px solid #f3e8f5; padding: 7px 8px; text-align: left; }
        th { background: #ffe6ee; color: #6b1f39; text-transform: uppercase; font-size: 10.5px; }
        .right { text-align: right; }
        .actions { max-width: 960px; margin: 0 auto 12px; text-align: right; }
        .btn { background: #cc3a70; color: #fff; border: none; border-radius: 999px; padding: 9px 18px; font-weight: 700; cursor: pointer; }
        @media print { body { background: #fff; padding: 0; } .wrap { border: none; padding: 0; } .actions { display: none; } }
    </style>
</head>
<body>
<?php $p = $profil ?? toko_profil(); ?>
<div class="actions">
    <button type="button" class="btn" onclick="window.print()">Cetak Laporan / Simpan PDF</button>
</div>
<div class="wrap">
    <div class="hdr">
        <div>
            <h1>Laporan Penjualan &amp; Evaluasi CRM</h1>
            <p class="muted"><strong><?= esc($p['nama_toko']) ?></strong> &bull; Pemilik: <?= esc($p['nama_pemilik']) ?> &bull; <?= esc($p['alamat']) ?></p>
        </div>
        <div class="right">
            <p class="muted">Periode: <strong><?= esc(indo_date($startDate)) ?> – <?= esc(indo_date($endDate)) ?></strong></p>
            <p class="muted">Dicetak: <?= esc(indo_date(date('Y-m-d H:i:s'), true)) ?></p>
        </div>
    </div>

    <div class="grid">
        <div class="box"><div class="lbl">Total Omzet Selesai</div><div class="val"><?= rupiah($report['total_revenue']) ?></div></div>
        <div class="box"><div class="lbl">Transaksi Selesai</div><div class="val"><?= (int) $report['total_orders'] ?> trx</div></div>
        <div class="box"><div class="lbl">Total Diskon Promo</div><div class="val"><?= rupiah($report['total_discount']) ?></div></div>
        <div class="box"><div class="lbl">Retensi &amp; Skor RFM</div><div class="val"><?= (int) $kpis['retention_rate'] ?>% / <?= number_format((float) $kpis['avg_rfm_score'], 1, ',', '.') ?></div></div>
    </div>

    <h3 style="margin:0 0 6px; font-size:14px;">Rincian Transaksi Selesai</h3>
    <table>
        <thead>
            <tr>
                <th>Faktur</th><th>Tanggal</th><th>Pelanggan</th><th>Kanal</th><th>Metode</th><th class="right">Diskon</th><th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($report['orders'] as $o): ?>
                <tr>
                    <td><?= esc($o['kode_invoice'] ?: ('#' . $o['id'])) ?></td>
                    <td><?= esc(indo_date($o['created_at'], true)) ?></td>
                    <td><?= esc($o['nama_pelanggan'] ?: ($o['member_nama'] ?? 'Umum')) ?></td>
                    <td><?= ($o['channel'] ?? 'online') === 'kasir' ? 'Kasir POS' : 'Online' ?></td>
                    <td><?= esc(metode_bayar_label($o['pembayaran'])) ?></td>
                    <td class="right"><?= rupiah($o['diskon']) ?></td>
                    <td class="right"><strong><?= rupiah($o['total']) ?></strong></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

    <h3 style="margin:20px 0 6px; font-size:14px;">Efektivitas Kampanye Voucher CRM</h3>
    <table>
        <thead>
            <tr><th>Kode</th><th>Program</th><th>Target</th><th class="right">Dipakai</th><th class="right">Total Diskon</th><th class="right">Omzet Dihasilkan</th></tr>
        </thead>
        <tbody>
            <?php foreach ($promos as $pr): ?>
                <tr>
                    <td><strong><?= esc($pr['kode']) ?></strong></td>
                    <td><?= esc($pr['judul'] ?: '-') ?></td>
                    <td><?= esc($pr['target_segment']) ?></td>
                    <td class="right"><?= (int) ($pr['total_dipakai'] ?? 0) ?>x</td>
                    <td class="right"><?= rupiah($pr['total_diskon'] ?? 0) ?></td>
                    <td class="right"><strong><?= rupiah($pr['total_omzet'] ?? 0) ?></strong></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
</body>
</html>
