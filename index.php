<?php
include 'koneksi.php';

// Ambil data produk
$query = "SELECT * FROM produk ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);

// Cek jika ada pencarian
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM produk WHERE nama LIKE '%$search%' OR deskripsi LIKE '%$search%' ORDER BY id DESC";
    $result = mysqli_query($koneksi, $query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem CRUD Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Sistem CRUD Produk</h1>
            <p>Manajemen Data Produk Sederhana</p>
        </header>
        
        <div class="actions">
            <a href="tambah.php" class="btn btn-primary">+ Tambah Produk</a>
            
            <form method="GET" class="search-form">
                <input type="text" name="search" placeholder="Cari produk..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Cari</button>
                <?php if($search): ?>
                    <a href="index.php" class="btn-clear">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="message">
            <?php
            if (isset($_GET['status'])) {
                $status = $_GET['status'];
                if ($status == 'tambah_sukses') {
                    echo '<div class="alert success">Produk berhasil ditambahkan!</div>';
                } elseif ($status == 'edit_sukses') {
                    echo '<div class="alert success">Produk berhasil diperbarui!</div>';
                } elseif ($status == 'hapus_sukses') {
                    echo '<div class="alert success">Produk berhasil dihapus!</div>';
                }
            }
            ?>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Input</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo $row['stok']; ?></td>
                                <td><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 50)) . '...'; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                                <td class="actions-cell">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                                    <a href="hapus.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data produk ditemukan.</td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <footer>
            <p>Sistem CRUD PHP & MySQL &copy; 2023</p>
        </footer>
    </div>
</body>
</html>

<?php
// Tutup koneksi
mysqli_close($koneksi);
?>