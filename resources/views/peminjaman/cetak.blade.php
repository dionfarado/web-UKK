<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Peminjaman - {{ $peminjaman->kode_peminjaman }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; border: 2px solid #333; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { font-size: 20px; margin-bottom: 5px; }
        .header p { font-size: 12px; color: #666; }
        .qr-section { text-align: center; margin: 20px 0; }
        .qr-code { width: 150px; height: 150px; border: 1px solid #ddd; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; font-size: 60px; }
        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .info-table th, .info-table td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        .info-table th { width: 40%; background: #f5f5f5; }
        .status { display: inline-block; padding: 5px 15px; border-radius: 20px; font-weight: bold; }
        .status-disetujui { background: #d4edda; color: #155724; }
        .status-dipinjam { background: #cce5ff; color: #004085; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
        .signatures { display: flex; justify-content: space-between; margin-top: 50px; }
        .sign-box { text-align: center; width: 45%; }
        .sign-line { border-top: 1px solid #333; margin-top: 60px; padding-top: 5px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏫 SMK NEGERI</h1>
            <h2>BUKTI PEMINJAMAN SARPRAS</h2>
            <p>Sistem Manajemen Sarana Prasarana</p>
        </div>

        <div class="qr-section">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($peminjaman->kode_peminjaman) }}" 
                 alt="QR Code {{ $peminjaman->kode_peminjaman }}" 
                 class="qr-code"
                 style="width: 150px; height: 150px; border: none;">
            <br>
            <strong style="font-size: 18px;">{{ $peminjaman->kode_peminjaman }}</strong>
        </div>

        <table class="info-table">
            <tr>
                <th>Status</th>
                <td><span class="status status-{{ $peminjaman->status }}">{{ strtoupper($peminjaman->status) }}</span></td>
            </tr>
            <tr><th>Nama Peminjam</th><td>{{ $peminjaman->user->name }}</td></tr>
            <tr><th>NIP/NIS</th><td>{{ $peminjaman->user->nip_nis ?? '-' }}</td></tr>
            <tr><th>Sarpras</th><td>{{ $peminjaman->sarpras->nama }} ({{ $peminjaman->sarpras->kode }})</td></tr>
            <tr><th>Kategori</th><td>{{ $peminjaman->sarpras->kategori->nama }}</td></tr>
            <tr><th>Jumlah</th><td>{{ $peminjaman->jumlah }} unit</td></tr>
            <tr><th>Lokasi Sarpras</th><td>{{ $peminjaman->sarpras->lokasi }}</td></tr>
            <tr><th>Tanggal Pinjam</th><td>{{ $peminjaman->tgl_pinjam->format('d M Y') }}</td></tr>
            <tr><th>Tanggal Kembali</th><td>{{ $peminjaman->tgl_kembali_rencana->format('d M Y') }}</td></tr>
            <tr><th>Tujuan</th><td>{{ $peminjaman->tujuan }}</td></tr>
            <tr><th>Disetujui Oleh</th><td>{{ $peminjaman->approver->name ?? '-' }}</td></tr>
            <tr><th>Tgl Persetujuan</th><td>{{ $peminjaman->approved_at ? $peminjaman->approved_at->format('d M Y H:i') : '-' }}</td></tr>
        </table>

        <div class="signatures">
            <div class="sign-box">
                <p>Peminjam</p>
                <div class="sign-line">{{ $peminjaman->user->name }}</div>
            </div>
            <div class="sign-box">
                <p>Petugas</p>
                <div class="sign-line">{{ $peminjaman->approver->name ?? '________________' }}</div>
            </div>
        </div>

        <div class="footer">
            <p>Dicetak pada: {{ now()->format('d M Y H:i:s') }}</p>
            <p>Harap simpan bukti ini untuk proses pengembalian.</p>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 30px; font-size: 16px; cursor: pointer;">🖨️ Cetak</button>
    </div>
</body>
</html>
