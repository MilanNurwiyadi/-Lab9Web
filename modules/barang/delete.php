<?php

require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    exit('ID barang tidak valid.');
}

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM data_barang WHERE id_barang = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    header('Location: index.php?page=barang/list');
    exit;
}

mysqli_stmt_close($stmt);

echo "Gagal menghapus data barang.";

?>