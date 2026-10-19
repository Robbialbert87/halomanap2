<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Permohonan Bimbingan Rohani</title>
    <style>
        @page { margin: 18px 16px; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        /* ── Kop ── */
        .kop {
            border-bottom: 3px solid #059669;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .kop-row { display: table; width: 100%; }
        .kop-logo { display: table-cell; width: 64px; vertical-align: middle; }
        .kop-logo img { width: 56px; height: 56px; }
        .kop-text { display: table-cell; vertical-align: middle; }
        .kop-text .rs { font-size: 16px; font-weight: 900; letter-spacing: .5px; color: #065f46; }
        .kop-text .alamat { font-size: 9px; color: #64748b; margin-top: 2px; }
        .judul {
            text-align: center;
            margin-top: 14px;
        }
        .judul h2 {
            margin: 0;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #065f46;
        }
        .judul .periode {
            margin-top: 3px;
            font-size: 10px;
            color: #475569;
        }

        /* ── Ringkasan ── */
        .ringkasan { display: table; width: 100%; margin: 12px 0 14px; border-collapse: separate; border-spacing: 6px 0; }
        .ringkasan .item {
            display: table-cell;
            width: 20%;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 6px;
            padding: 7px 8px;
            text-align: center;
        }
        .ringkasan .item.total { background: #059669; border-color: #059669; }
        .ringkasan .num { font-size: 15px; font-weight: 900; color: #065f46; }
        .ringkasan .item.total .num { color: #ffffff; }
        .ringkasan .lbl { font-size: 8px; text-transform: uppercase; letter-spacing: .5px; color: #64748b; margin-top: 1px; }
        .ringkasan .item.total .lbl { color: #d1fae5; }

        /* ── Tabel ── */
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td {
            border: 1px solid #cbd5e1;
            padding: 5px 6px;
            vertical-align: middle;
        }
        table.data thead th {
            background: #059669;
            color: #ffffff;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            text-align: center;
        }
        table.data tbody td { font-size: 9.5px; }
        table.data tbody tr:nth-child(even) td { background: #f8fafc; }
        .text-center { text-align: center; }
        .mono { font-family: 'Courier New', monospace; font-size: 9px; }
        .muted { color: #94a3b8; }
        .status { font-weight: 700; }
        .status-Pending { color: #b45309; }
        .status-Diproses { color: #1d4ed8; }
        .status-Selesai { color: #047857; }
        .status-Dibatalkan { color: #b91c1c; }

        /* ── Kolom TTD (ruang kosong untuk tanda tangan pasien) ── */
        table.data td.ttd { height: 46px; }

        /* ── Footer tanda tangan ── */
        .ttd-footer { display: table; width: 100%; margin-top: 26px; }
        .ttd-footer .kolom { display: table-cell; width: 33.33%; text-align: center; font-size: 9.5px; }
        .ttd-footer .isi { height: 58px; }
        .ttd-footer .nama { font-weight: 700; text-decoration: underline; }
        .catatan { margin-top: 12px; font-size: 8.5px; color: #64748b; }
        .catatan b { color: #475569; }
    </style>
</head>
<body>

    {{-- Kop laporan --}}
    <div class="kop">
        <div class="kop-row">
            <div class="kop-logo">
                <img src="{{ public_path('assets/images/halomanaplogo.png') }}" alt="Logo">
            </div>
            <div class="kop-text">
                <div class="rs">RSUD H. ABDUL MANAP KOTA JAMBI</div>
                <div class="alamat">Jalan Jenderal Sudirman No. 1, Kota Jambi — Layanan Bimbingan Rohani</div>
            </div>
        </div>
        <div class="judul">
            <h2>Laporan Permohonan Bimbingan Rohani</h2>
            <div class="periode">
                Periode: {{ $periode }}
                @isset($unitNama) &nbsp;•&nbsp; Unit: {{ $unitNama }} @endisset
            </div>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="ringkasan">
        <div class="item total">
            <div class="num">{{ $ringkasan['total'] }}</div>
            <div class="lbl">Total</div>
        </div>
        <div class="item">
            <div class="num">{{ $ringkasan['Pending'] }}</div>
            <div class="lbl">Menunggu</div>
        </div>
        <div class="item">
            <div class="num">{{ $ringkasan['Diproses'] }}</div>
            <div class="lbl">Diproses</div>
        </div>
        <div class="item">
            <div class="num">{{ $ringkasan['Selesai'] }}</div>
            <div class="lbl">Selesai</div>
        </div>
        <div class="item">
            <div class="num">{{ $ringkasan['Dibatalkan'] }}</div>
            <div class="lbl">Dibatalkan</div>
        </div>
    </div>

    {{-- Tabel data --}}
    <table class="data">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 11%;">Kode</th>
                <th style="width: 9%;">Tanggal</th>
                <th style="width: 15%;">Pasien</th>
                <th style="width: 8%;">Agama</th>
                <th style="width: 17%;">Ruangan</th>
                <th style="width: 12%;">Jadwal Kunjungan</th>
                <th style="width: 8%;">Status</th>
                <th style="width: 16%;">TTD Pasien</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $p)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="mono text-center">{{ $p->kode_permohonan }}</td>
                <td class="text-center">{{ $p->created_at->format('d/m/Y') }}</td>
                <td>{{ $p->nama_pasien }}</td>
                <td class="text-center">{{ $p->agama }}</td>
                <td>
                    {{ $p->unit->nama ?? '-' }}
                    @if($p->room) <span class="muted">({{ $p->room->name }})</span> @endif
                </td>
                <td class="text-center">
                    @if($p->jadwal_kunjungan)
                    {{ $p->jadwal_kunjungan->format('d/m/Y H:i') }} WIB
                    @else
                    <span class="muted">On-Call</span>
                    @endif
                </td>
                <td class="text-center status status-{{ $p->status }}">{{ $p->status }}</td>
                <td class="ttd"></td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding: 18px;">Tidak ada data pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Tanda tangan petugas --}}
    <div class="ttd-footer">
        <div class="kolom">
            Pasien,
            <div class="isi"></div>
            <div class="nama">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</div>
        </div>
        <div class="kolom"></div>
        <div class="kolom">
            Petugas Rohani / Admin,
            <div class="isi"></div>
            <div class="nama">( {{ auth()->user()->name ?? 'Petugas' }} )</div>
        </div>
    </div>

    <div class="catatan">
        <b>Catatan:</b> Kolom <b>TTD Pasien</b> ditandatangani oleh pasien/pemohon ketika dokumen dicetak secara fisik.
        Dicetak pada {{ now()->isoFormat('dddd, D MMMM YYYY [pukul] HH:mm') }} WIB.
    </div>

</body>
</html>
