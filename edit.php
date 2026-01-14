<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_GET['id'];

// Ambil data produk yang akan diedit
$query = "SELECT * FROM produk WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    // Validasi input
    $errors = [];
    
    if (empty($nama)) {
        $errors[] = "Nama produk harus diisi";
    }
    
    if (!is_numeric($harga) || $harga <= 0) {
        $errors[] = "Harga harus berupa angka positif";
    }
    
    if (!is_numeric($stok) || $stok < 0) {
        $errors[] = "Stok harus berupa angka positif";
    }
    
    if (empty($errors)) {
        // Update data di database
        $query = "UPDATE produk SET 
                  nama = '$nama',
                  harga = '$harga',
                  stok = '$stok',
                  deskripsi = '$deskripsi'
                  WHERE id = $id";
        
        if (mysqli_query($koneksi, $query)) {
            header('Location: index.php?status=edit_sukses');
            exit();
        } else {
            $error_message = "Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Edit Produk</h1>
            <a href="index.php" class="btn-back">← Kembali</a>
        </header>
        
        <div class="form-container">
            <?php
            if (!empty($errors)) {
                echo '<div class="alert error">';
                echo '<ul>';
                foreach ($errors as $error) {
                    echo '<li>' . $error . '</li>';
                }
                echo '</ul>';
                echo '</div>';
            }
            
            if (isset($error_message)) {
                echo '<div class="alert error">' . $error_message . '</div>';
            }
            ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama">Nama Produk *</label>
                    <input type="text" id="nama" name="nama" 
                           value="<?php echo htmlspecialchars($produk['nama']); ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="harga">Harga (Rp) *</label>
                    <input type="number" id="harga" name="harga" min="0" step="1000" 
                           value="<?php echo $produk['harga']; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="stok">Stok *</label>
                    <input type="number" id="stok" name="stok" min="0" 
                           value="<?php echo $produk['stok']; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"><?php 
                        echo htmlspecialchars($produk['deskripsi']); 
                    ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Produk</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>