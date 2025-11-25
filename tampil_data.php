<?php
include "database.php";
$db = new database();

// Tombol Cari
if(isset($_POST['cari'])){
    $keyword = $_POST['keyword'];
    $data_barang = $db->cari_data($keyword);
} else {
    $data_barang = $db->tampil_data();
}
?>

<h2>Data Barang</h2>

<!-- Tombol Tambah Data -->
<a href="tambah_data.php" style="padding:5px 10px; color:black; text-decoration:none;">Tambah Data</a>

<!-- Form Pencarian -->
<form method="post" style="margin-top:10px;">
    <input type="text" name="keyword" placeholder="Cari Nama Barang" value="<?php if(isset($keyword)) echo $keyword; ?>">
    <button type="submit" name="cari">Cari</button>
</form>

<!-- Tabel Data Barang -->
<table border="1" cellpadding="5" cellspacing="0" style="margin-top:10px;">
    <tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Stok</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Action</th>
    </tr>
    <?php
    $no = 1;
    if($data_barang){
        foreach($data_barang as $row){
    ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['kode_barang']; ?></td>
        <td><?= $row['nama_barang']; ?></td>
        <td><?= $row['stok']; ?></td>
        <td><?= $row['harga_beli']; ?></td>
        <td><?= $row['harga_jual']; ?></td>
        <td>
            <a href="edit_data.php?id_barang=<?= $row['id_barang']; ?>">Edit</a> | 
            <a href="delete_data.php?id_barang=<?= $row['id_barang']; ?>" onclick="return confirm('Yakin hapus?');">Hapus</a>
        </td>
    </tr>
    <?php
        }
    } else {
        echo "<tr><td colspan='7'>Data tidak ditemukan</td></tr>";
    }
    ?>
</table>
