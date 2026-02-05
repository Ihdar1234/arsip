<!DOCTYPE html>
<html>
<head>
    <title>Laporan Program TVRI</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #003366; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #003366; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #f2f2f2; color: #444; padding: 10px; border: 1px solid #ddd; text-align: left; text-transform: uppercase; font-size: 10px; }
        td { padding: 8px; border: 1px solid #ddd; vertical-align: top; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; }
        .status { font-weight: bold; color: #003366; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Arsip Program TVRI</h2>
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Program</th>
                <th>Kategori</th>
                <th>Produser</th>
                <th>Tanggal Produksi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($programs as $index => $program)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $program->judul }}</strong></td>
                <td>{{ $program->kategori->nama ?? '-' }}</td>
                <td>{{ $program->produser->nama ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($program->tgl_produksi)->format('d/m/Y') }}</td>
                <td class="status">{{ $program->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Sistem Manajemen Arsip Digital TVRI &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>