<?php
$page_title = 'Edit Produk';
include 'includes/header.php';

$error = '';
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<script>window.location.href = 'produk.php';</script>";
    exit;
}

// Ambil data produk
$stmt = $pdo->prepare("SELECT * FROM produk_batik WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<div class='p-6'>Produk tidak ditemukan. <a href='produk.php' class='text-blue-500'>Kembali</a></div>";
    include 'includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_motif = $_POST['nama_motif'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $asal_daerah = $_POST['asal_daerah'];
    $bahan = $_POST['bahan'];
    $ukuran = $_POST['ukuran'];
    $deskripsi = $_POST['deskripsi'];
    
    $gambar_url = $product['gambar_url']; // default gambar lama
    
    // File upload logic jika ada gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['gambar']['name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($file_ext, $allowed)) {
            $new_filename = uniqid() . '.' . $file_ext;
            $upload_path = '../uploads/' . $new_filename;
            
            if (!is_dir('../uploads')) {
                mkdir('../uploads', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                // Hapus gambar lama jika itu adalah file lokal (bukan URL internet)
                if (!empty($gambar_url) && !filter_var($gambar_url, FILTER_VALIDATE_URL)) {
                    $old_path = '../uploads/' . $gambar_url;
                    if (file_exists($old_path)) {
                        unlink($old_path);
                    }
                }
                $gambar_url = $new_filename;
            } else {
                $error = "Gagal mengunggah gambar baru.";
            }
        } else {
            $error = "Format file tidak diizinkan. Gunakan JPG, PNG, atau WEBP.";
        }
    } else if (!empty($_POST['gambar_url_text']) && $_POST['gambar_url_text'] != $gambar_url) {
        // Jika input URL diisi dan berbeda
        $gambar_url = $_POST['gambar_url_text'];
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("UPDATE produk_batik SET nama_motif=?, kategori=?, harga=?, stok=?, asal_daerah=?, bahan=?, ukuran=?, deskripsi=?, gambar_url=? WHERE id=?");
            $stmt->execute([$nama_motif, $kategori, $harga, $stok, $asal_daerah, $bahan, $ukuran, $deskripsi, $gambar_url, $id]);
            
            echo "<script>window.location.href = 'produk.php?status=updated';</script>";
            exit;
        } catch(PDOException $e) {
            $error = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}
?>

<div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center border-b pb-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Produk</h2>
        <a href="produk.php" class="text-gray-600 hover:text-batik-brown"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>

    <?php if($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="edit_produk.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kolom Kiri -->
            <div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Motif *</label>
                    <input type="text" name="nama_motif" value="<?= htmlspecialchars($product['nama_motif']) ?>" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategori *</label>
                    <select name="kategori" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown bg-white">
                        <option value="Batik Tulis" <?= $product['kategori'] == 'Batik Tulis' ? 'selected' : '' ?>>Batik Tulis</option>
                        <option value="Batik Cap" <?= $product['kategori'] == 'Batik Cap' ? 'selected' : '' ?>>Batik Cap</option>
                        <option value="Batik Print" <?= $product['kategori'] == 'Batik Print' ? 'selected' : '' ?>>Batik Print</option>
                        <option value="Batik Kombinasi" <?= $product['kategori'] == 'Batik Kombinasi' ? 'selected' : '' ?>>Batik Kombinasi</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp) *</label>
                        <input type="number" name="harga" value="<?= $product['harga'] ?>" required min="0" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Stok *</label>
                        <input type="number" name="stok" value="<?= $product['stok'] ?>" required min="0" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Asal Daerah</label>
                    <input type="text" name="asal_daerah" value="<?= htmlspecialchars($product['asal_daerah']) ?>" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown">
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Bahan</label>
                        <input type="text" name="bahan" value="<?= htmlspecialchars($product['bahan']) ?>" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Ukuran</label>
                        <input type="text" name="ukuran" value="<?= htmlspecialchars($product['ukuran']) ?>" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Gambar Saat Ini</label>
                    <?php
                        $img = !empty($product['gambar_url']) ? $product['gambar_url'] : 'https://via.placeholder.com/150';
                        if(!filter_var($img, FILTER_VALIDATE_URL)) {
                            $img = '../uploads/' . $img;
                        }
                    ?>
                    <img src="<?= htmlspecialchars($img) ?>" alt="Gambar Saat Ini" class="h-32 rounded object-cover mb-2 border">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown bg-white text-sm file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-50 file:text-batik-brown hover:file:bg-yellow-100">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Atau Ganti URL Gambar</label>
                    <input type="text" name="gambar_url_text" value="<?= filter_var($product['gambar_url'], FILTER_VALIDATE_URL) ? htmlspecialchars($product['gambar_url']) : '' ?>" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown" placeholder="https://example.com/image.jpg">
                </div>
            </div>
        </div>

        <div class="mb-6 mt-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Produk</label>
            <textarea name="deskripsi" rows="4" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown"><?= htmlspecialchars($product['deskripsi']) ?></textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-batik-brown hover:bg-batik-gold text-white font-bold py-2 px-6 rounded shadow transition">Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
