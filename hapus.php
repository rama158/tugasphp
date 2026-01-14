<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus data dari database
    $query = "DELETE FROM produk WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        header('Location: index.php?status=hapus_sukses');
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header('Location: index.php');
}

// Tutup koneksi
mysqli_close($koneksi);
?>