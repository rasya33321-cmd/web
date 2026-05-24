<!DOCTYPE html>
<head>
 <meta charset="UTF-8">
 <title>Data Mahasiswa</title>
 <style>
 body { font-family: Arial, sans-serif; padding: 20px; }
 table { width: 100%; border-collapse: collapse; margin-top: 15px; }
 th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
 th { background-color: #0056b3; color: white; }
 tr:nth-child(even) { background-color: #f2f2f2; }
 </style>
</head>
<body>
 <h2>Daftar Mahasiswa</h2>
 <hr>
 <table>
 <thead>
 <tr>
 <th>No</th>
 <th>NIM</th>
 <th>Nama Lengkap</th>
 <th>Jurusan</th>
 <th>Alamat</th>
 </tr>
 </thead>
 <tbody>
    <?php $no = 1; if (! empty($mahasiswa) && is_array($mahasiswa)): foreach ($mahasiswa as $mhs): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= esc($mhs['nim']) ?></td>
        <td><?= esc($mhs['nama_lengkap']) ?></td>
        <td><?= esc($mhs['jurusan']) ?></td>
        <td><?= esc($mhs['alamat']) ?></td>
    </tr>
    <?php endforeach; else: ?>
    <tr>
        <td colspan="5">Tidak ada data mahasiswa.</td>
    </tr>
    <?php endif; ?>
 </tbody>
 </table>
</body>
</html>
