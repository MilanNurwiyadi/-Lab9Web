<?php
require_once __DIR__ . '/../../config/database.php';

$query = mysqli_query($conn, "SELECT * FROM data_barang ORDER BY id_barang DESC");
?>

<section class="content">

    <h2>Data Barang</h2>

    <p>Daftar barang yang tersimpan dalam database.</p>

    <a href="index.php?page=barang/add">
        + Tambah Barang
    </a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">

        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while ($data = mysqli_fetch_assoc($query)) :
        ?>

        <tr>
            <td><?= $no++; ?></td>

            <td>
                <?= htmlspecialchars($data['nama']); ?>
            </td>

            <td>
                <?= htmlspecialchars($data['kategori']); ?>
            </td>

            <td>
                Rp <?= number_format($data['harga_beli'], 0, ',', '.'); ?>
            </td>

            <td>
                Rp <?= number_format($data['harga_jual'], 0, ',', '.'); ?>
            </td>

            <td><?= $data['stok']; ?></td>

            <td>
                <a href="index.php?page=barang/edit&id=<?= $data['id_barang']; ?>">Edit
                </a>

                <form method="POST"
                        action="index.php?page=barang/delete"
                        style="display:inline;"
                        onsubmit="return confirm('Yakin ingin menghapus barang ini?');">

                    <input type="hidden"
                    name="id"
                    value="<?= $data['id_barang']; ?>">

                    <button type="submit">Hapus</button>

                </form>
            </td>
        </tr>

        <?php endwhile; ?>

    </table>

</section>