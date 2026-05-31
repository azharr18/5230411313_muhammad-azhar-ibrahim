<?php
$api_url = 'http://localhost:3000/api/products';
$action = $_GET['action'] ?? '';

if ($action === 'add') {
    // 1. Eksekusi POST (Tambah)
    $data = array(
        "name" => $_POST['name'],
        "price" => (int)$_POST['price'],
        "stock" => (int)$_POST['stock'],
        "category" => $_POST['category']
    );

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_exec($ch);
    curl_close($ch);

} elseif ($action === 'update') {
    // 2. Eksekusi PUT (Update)
    $id = $_POST['id'];
    $data = array(
        "price" => (int)$_POST['price'],
        "stock" => (int)$_POST['stock']
    );

    $ch = curl_init($api_url . '/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    curl_exec($ch);
    curl_close($ch);

} elseif ($action === 'delete') {
    // 3. Eksekusi DELETE (Hapus)
    $id = $_GET['id'];
    $ch = curl_init($api_url . '/' . $id);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
    curl_exec($ch);
    curl_close($ch);
}

// Setelah proses selesai, redirect kembali ke halaman utama
header("Location: index.php");
exit;
?>