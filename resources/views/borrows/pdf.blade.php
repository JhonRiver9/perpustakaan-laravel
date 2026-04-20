<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Buku</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>

    <h2>Laporan Peminjaman Perpustakaan</h2>
    <p>Tanggal Cetak: {{ date('d M Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrows as $index => $borrow)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $borrow->student->nama }}</td>
                <td>{{ $borrow->book->nama }}</td>
                <td>{{ $borrow->tanggal_pinjam }}</td>
                <td>{{ $borrow->tanggal_kembali }}</td>
                <td>{{ strtoupper($borrow->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>