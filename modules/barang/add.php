<?php
require_once __DIR__ . '/../../config/database.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama       = trim($_POST['nama'] ?? '');
    $kategori   = $_POST['kategori'] ?? '';
    $harga_jual = (float) ($_POST['harga_jual'] ?? 0);
    $harga_beli = (float) ($_POST['harga_beli'] ?? 0);
    $stok       = (int) ($_POST['stok'] ?? 0);
    $gambar     = '';

    if ($nama === '') {
        $pesan = 'Nama barang wajib diisi.';
    } else {

        // Upload gambar jika tersedia
        if (isset($_FILES['file_gambar']) &&
            $_FILES['file_gambar']['error'] === UPLOAD_ERR_OK) {

            $ekstensi = strtolower(
                pathinfo($_FILES['file_gambar']['name'], PATHINFO_EXTENSION)
            );

            $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($ekstensi, $ekstensiDiizinkan)) {
                $pesan = 'Format gambar harus JPG, PNG, atau WEBP.';
            } else {
                $gambar = uniqid('barang_', true) . '.' . $ekstensi;

                $folderGambar = dirname(__DIR__, 2) . '/gambar/';

                if (!move_uploaded_file(
                    $_FILES['file_gambar']['tmp_name'],
                    $folderGambar . $gambar
                )) {
                    $pesan = 'Gagal mengunggah gambar.';
                }
            }
        }

        if ($pesan === '') {

            $sql = "INSERT INTO data_barang
                    (nama, kategori, harga_jual, harga_beli, stok, gambar)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssddis",
                $nama,
                $kategori,
                $harga_jual,
                $harga_beli,
                $stok,
                $gambar
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header('Location: index.php?page=barang/list');
                exit;
            } else {
                $pesan = 'Gagal menyimpan data barang.';
            }

            mysqli_stmt_close($stmt);
        }
    }
}

?>

<section class="content">

    <h2>Tambah Barang</h2>

    <?php if ($pesan !== ''): ?>
        <p style="color:red;">
            <?= htmlspecialchars($pesan); ?>
        </p>
    <?php endif; ?>

    <form method="POST"
          action=""
          enctype="multipart/form-data">

        <p>
            <label>Nama Barang</label><br>
            <input type="text" name="nama" required>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori" required>
                <option value="Komputer">Komputer</option>
                <option value="Elektronik">Elektronik</option>
                <option value="Hand Phone">Hand Phone</option>
            </select>
        </p>

        <p>
            <label>Harga Jual</label><br>
            <input type="number" name="harga_jual" min="0" required>
        </p>

        <p>
            <label>Harga Beli</label><br>
            <input type="number" name="harga_beli" min="0" required>
        </p>

        <p>
            <label>Stok</label><br>
            <input type="number" name="stok" min="0" required>
        </p>

        <p>
            <label>File Gambar</label><br>
            <input type="file"
                   name="file_gambar"
                   accept=".jpg,.jpeg,.png,.webp">
        </p>

        <button type="submit">Simpan Barang</button>

        <a href="index.php?page=barang/list">
            Kembali
        </a>

    </form>

</section>