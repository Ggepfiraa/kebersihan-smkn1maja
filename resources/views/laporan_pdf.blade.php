<h1 style="text-align: center;">LAPORAN KEBERSIHAN KELAS</h1>
<table border="1" width="100%" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kelas</th>
            <th>Skor</th>
        </tr>
    </thead>
    <tbody>
        @foreach($laporan as $index => $lp)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $lp->tanggal }}</td>
            <td>{{ $lp->kelas->nama_kelas }}</td>
            <td>{{ $lp->poin }}</td>
        </tr>
        @endforeach
    </tbody>
</table>