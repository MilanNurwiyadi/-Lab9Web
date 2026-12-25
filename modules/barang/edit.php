<?php
require_once __DIR__ . '/../../config/database.php';

$id = (int) ($_GET['id'] ?? 0);

$query = mysqli_prepare(
    $conn,
    "SELECT * FROM data_barang WHERE id_barang = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($query);

if (!$data) {
    http_response_code(404);
    exit("Data barang tidak ditemukan.");
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama       = trim($_POST['nama'] ?? '');
    $kategori   = $_POST['kategori'] ?? '';
    $harga_jual = (float) ($_POST['harga_jual'] ?? 0);
    $harga_beli = (float) ($_POST['harga_beli'] ?? 0);
    $stok       = (int) ($_POST['stok'] ?? 0);
    $gambar     = $data['gambar'];

    if ($nama === '') {
        $pesan = 'Nama barang wajib diisi.';
    }

    // Upload gambar baru jika tersedia
    if (
        $pesan === '' &&
        isset($_FILES['file_gambar']) &&
        $_FILES['file_gambar']['error'] === UPLOAD_ERR_OK
    ) {
        $ekstensi = strtolower(
            pathinfo($_FILES['file_gambar']['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'])) {
            $pesan = 'Format gambar tidak didukung.';
        } else {
            $namaGambar = uniqid('barang_', true) . '.' . $ekstensi;
            $folder = dirname(__DIR__, 2) . '/gambar/';

            if (move_uploaded_file(
                $_FILES['file_gambar']['tmp_name'],
                $folder . $namaGambar
            )) {
                $gambar = $namaGambar;
            } else {
                $pesan = 'Gagal mengunggah gambar.';
            }
        }
    }

    if ($pesan === '') {

        $sql = "UPDATE data_barang
                SET nama = ?, kategori = ?,
                    harga_jual = ?, harga_beli = ?,
                    stok = ?, gambar = ?
                WHERE id_barang = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssddisi",
            $nama,
            $kategori,
            $harga_jual,
            $harga_beli,
            $stok,
            $gambar,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            header('Location: index.php?page=barang/list');
            exit;
        } else {
            $pesan = 'Gagal mengubah data barang.';
        }

        mysqli_stmt_close($stmt);
    }

    // Perbarui tampilan form
    $data['nama'] = $nama;
    $data['kategori'] = $kategori;
    $data['harga_jual'] = $harga_jual;
    $data['harga_beli'] = $harga_beli;
    $data['stok'] = $stok;
    $data['gambar'] = $gambar;
}
?>

<section class="content">

    <h2>Edit Data Barang</h2>

    <?php if ($pesan !== ''): ?>
        <p style="color:red;">
            <?= htmlspecialchars($pesan); ?>
        </p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <p>
            <label>Nama Barang</label><br>
            <input type="text" name="nama"
                value="<?= htmlspecialchars($data['nama']); ?>" required>
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="kategori" required>
                <?php foreach (['Komputer', 'Elektronik', 'Hand Phone'] as $kategori): ?>
                    <option value="<?= $kategori; ?>"
                        <?= $data['kategori'] === $kategori ? 'selected' : ''; ?>>
                        <?= $kategori; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Harga Jual</label><br>
            <input type="number" name="harga_jual"
                value="<?= htmlspecialchars((string)$data['harga_jual']); ?>"
                min="0" required>
        </p>

        <p>
            <label>Harga Beli</label><br>
            <input type="number" name="harga_beli"
                value="<?= htmlspecialchars((string)$data['harga_beli']); ?>"
                min="0" required>
        </p>

        <p>
            <label>Stok</label><br>
            <input type="number" name="stok"
                value="<?= htmlspecialchars((string)$data['stok']); ?>"
                min="0" required>
        </p>

        <p>
            <label>Ganti Gambar (opsional)</label><br>
            <input type="file" name="file_gambar"
                accept=".jpg,.jpeg,.png,.webp">
        </p>

        <button type="submit">Simpan Perubahan</button>

        <a href="index.php?page=barang/list">Kembali</a>

    </form>

</section>