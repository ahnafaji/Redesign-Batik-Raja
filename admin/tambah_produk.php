<?php
$page_title = 'Tambah Produk';
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_motif = $_POST['nama_motif'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $asal_daerah = $_POST['asal_daerah'];
    $bahan = $_POST['bahan'];
    $ukuran = $_POST['ukuran'];
    $deskripsi = $_POST['deskripsi'];
    
    // File upload logic
    $gambar_url = '';
    
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['gambar']['name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($file_ext, $allowed)) {
            $new_filename = uniqid() . '.' . $file_ext;
            $upload_path = '../uploads/' . $new_filename;
            
            // Create uploads directory if not exists
            if (!is_dir('../uploads')) {
                mkdir('../uploads', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                $gambar_url = $new_filename;
            } else {
                $error = "Gagal mengunggah gambar.";
            }
        } else {
            $error = "Format file tidak diizinkan. Gunakan JPG, PNG, atau WEBP.";
        }
    }
    
    // Jika upload via URL (Opsional/fallback)
    if (empty($gambar_url) && !empty($_POST['gambar_url_text'])) {
        $gambar_url = $_POST['gambar_url_text'];
    }

    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO produk_batik (nama_motif, kategori, harga, stok, asal_daerah, bahan, ukuran, deskripsi, gambar_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama_motif, $kategori, $harga, $stok, $asal_daerah, $bahan, $ukuran, $deskripsi, $gambar_url]);
            
            echo "<script>window.location.href = 'produk.php?status=added';</script>";
            exit;
        } catch(PDOException $e) {
            $error = "Gagal menyimpan data: " . $e->getMessage();
        }
    }
}
?>

<div class="bg-white rounded-lg shadow-md p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center border-b pb-4 mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Tambah Produk Baru</h2>
        <a href="produk.php" class="text-gray-600 hover:text-batik-brown"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>

    <?php if($error): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="tambah_produk.php" method="POST" enctype="multipart/form-data">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kolom Kiri -->
            <div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Motif *</label>
                    <input type="text" name="nama_motif" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown" placeholder="Contoh: Batik Tulis Kawung">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kategori *</label>
                    <select name="kategori" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Batik Tulis">Batik Tulis</option>
                        <option value="Batik Cap">Batik Cap</option>
                        <option value="Batik Print">Batik Print</option>
                        <option value="Batik Kombinasi">Batik Kombinasi</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp) *</label>
                        <input type="number" name="harga" required min="0" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown" placeholder="150000">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Stok *</label>
                        <input type="number" name="stok" required min="0" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown" placeholder="10">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Asal Daerah</label>
                    <input type="text" name="asal_daerah" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown" placeholder="Contoh: Yogyakarta, Solo, Cirebon">
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Bahan</label>
                        <input type="text" name="bahan" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown" placeholder="Contoh: Katun Prima">
                    </div>
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Ukuran</label>
                        <input type="text" name="ukuran" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown" placeholder="Contoh: 2m x 1.15m">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Upload Gambar Produk</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown bg-white text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-50 file:text-batik-brown hover:file:bg-yellow-100">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, WEBP (Max 2MB). Jika dikosongkan, bisa menggunakan URL gambar di bawah.</p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Atau URL Gambar</label>
                    <input type="text" name="gambar_url_text" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown" placeholder="https://example.com/image.jpg">
                </div>
            </div>
        </div>

        <div class="mb-6 mt-2">
            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Produk</label>
            <textarea name="deskripsi" rows="4" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-batik-brown" placeholder="Jelaskan filosofi motif atau keunggulan produk..."></textarea>
        </div>

        <div class="flex justify-end">
            <button type="reset" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-6 rounded mr-2 transition">Reset</button>
            <button type="submit" class="bg-batik-brown hover:bg-batik-gold text-white font-bold py-2 px-6 rounded shadow transition">Simpan Produk</button>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
