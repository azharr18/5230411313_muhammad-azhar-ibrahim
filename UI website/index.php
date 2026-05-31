<?php
// Mengambil data dari API Node.js
$api_url = 'http://localhost:3000/api/products';
$response = @file_get_contents($api_url);
$data = json_decode($response, true);
$products = $data['data'] ?? [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Daftar Produk</h2>
            <a href="tambah.php" class="btn btn-primary">+ Tambah Produk</a>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($products)): ?>
                            <tr><td colspan="6" class="text-center">Tidak ada data atau API mati.</td></tr>
                        <?php else: ?>
                            <?php foreach($products as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['id']) ?></td>
                                <td><?= htmlspecialchars($p['name']) ?></td>
                                <td><?= htmlspecialchars($p['category']) ?></td>
                                <td>Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                                <td><?= htmlspecialchars($p['stock']) ?></td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $p['id'] ?>&name=<?= urlencode($p['name']) ?>&price=<?= $p['price'] ?>&stock=<?= $p['stock'] ?>" class="btn btn-sm btn-warning">Update</a>
                                    
                                    <a href="proses.php?action=delete&id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>