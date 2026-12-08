<?php
session_start();
// Cek login
if(!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}
require '../config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil info gambar untuk dihapus
    $stmt = $pdo->prepare("SELECT gambar_url FROM produk_batik WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if ($product) {
        // Hapus file gambar jika ada di folder uploads
        if (!empty($product['gambar_url']) && !filter_var($product['gambar_url'], FILTER_VALIDATE_URL)) {
            $file_path = '../uploads/' . $product['gambar_url'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        // Hapus dari database
        $stmt_del = $pdo->prepare("DELETE FROM produk_batik WHERE id = ?");
        $stmt_del->execute([$id]);
    }
}

header("Location: produk.php?status=deleted");
exit;
?>
