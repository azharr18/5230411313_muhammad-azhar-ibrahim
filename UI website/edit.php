<?php
$id = $_GET['id'] ?? '';
$name = $_GET['name'] ?? '';
$price = $_GET['price'] ?? '';
$stock = $_GET['stock'] ?? '';

if(!$id) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2>Update Produk: <?= htmlspecialchars($name) ?></h2>
        <div class="card shadow-sm mt-3" style="max-width: 500px;">
            <div class="card-body">
                <form action="proses.php?action=update" method="POST">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                    <div class="mb-3">
                        <label>Harga Baru</label>
                        <input type="number" name="price" class="form-control" value="<?= htmlspecialchars($price) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok Baru</label>
                        <input type="number" name="stock" class="form-control" value="<?= htmlspecialchars($stock) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-warning">Update Data</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>