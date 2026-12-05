<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kandidat Karyawan Direkrut</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin-bottom: 4px; }
        p { margin-top: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #ccc; padding: 7px 8px; text-align: left; }
        th { background-color: #1b3b6f; color: #fff; }
        img.foto { width: 42px; height: 42px; object-fit: cover; }
    </style>
</head>
<body>
    <h2>Laporan Kandidat Karyawan Direkrut</h2>
    <p>PT. Berkah Lestari Solusi • Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Lengkap</th>
                <th>Posisi</th>
                <th>Departemen</th>
                <th>Tgl Direkrut</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($candidates as $i => $row)
                @php
                    $fotoSrc = null;
                    if (!empty($row->foto)) {
                        if (\Illuminate\Support\Str::startsWith($row->foto, ['http://', 'https://'])) {
                            $fotoSrc = $row->foto;
                        } elseif (file_exists(public_path('storage/' . ltrim($row->foto, '/')))) {
                            $fotoSrc = public_path('storage/' . ltrim($row->foto, '/'));
                        }
                    }
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if ($fotoSrc)
                            <img src="{{ $fotoSrc }}" class="foto" alt="{{ $row->nama_lengkap }}">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $row->nama_lengkap }}</td>
                    <td>{{ $row->posisi }}</td>
                    <td>{{ $row->departemen ?? '-' }}</td>
                    <td>{{ $row->tanggal_direkrut->format('d/m/Y') }}</td>
                    <td>{{ $row->status }}</td>
                    <td>{{ $row->catatan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>