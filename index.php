<?php
$page_title = 'Beranda';
include 'includes/header.php';
require 'config/db.php';

// Ambil 3 produk terbaru untuk ditampilkan di Home
$stmt = $pdo->query("SELECT * FROM produk_batik ORDER BY created_at DESC LIMIT 3");
$latest_products = $stmt->fetchAll();
?>

<!-- Hero Section -->
<section class="relative bg-batik-brown text-batik-cream">
    <div class="absolute inset-0 overflow-hidden">
        <img src="https://i.pinimg.com/1200x/c4/7c/86/c47c86ad03fca0f82cc3f9ed18dccbea.jpg" alt="Batik Background" class="w-full h-full object-cover opacity-20">
    </div>
    <div class="container mx-auto px-4 py-24 relative z-10 text-center">
        <h1 class="text-5xl md:text-6xl font-playfair font-bold text-batik-gold mb-4">Selamat Datang di BatikRaja</h1>
        <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">Melestarikan Warisan Nusantara Melalui Karya Seni Batik Berkualitas Tinggi</p>
        <a href="koleksi.php" class="inline-block bg-batik-gold text-batik-brown px-8 py-3 rounded-full font-bold text-lg hover:bg-yellow-600 transition shadow-lg">Lihat Koleksi Kami</a>
    </div>
</section>

<!-- Deskripsi Singkat -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 text-center max-w-4xl">
        <h2 class="text-3xl font-playfair font-bold text-batik-brown mb-6">Cerita Kami</h2>
        <p class="text-gray-600 text-lg leading-relaxed mb-6">
            Batikraja adalah UMKM yang berdedikasi untuk mempromosikan dan menjual batik asli buatan para pengrajin lokal. Kami percaya bahwa setiap lembar kain batik menyimpan cerita dan filosofi mendalam dari budaya Indonesia.
        </p>
        <a href="tentang.php" class="text-batik-brown font-bold hover:text-batik-gold transition underline decoration-2 underline-offset-4">Pelajari Lebih Lanjut</a>
    </div>
</section>

<!-- Produk Unggulan -->
<section class="py-16 bg-batik-cream">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-playfair font-bold text-batik-brown mb-2">Koleksi Terbaru</h2>
            <p class="text-gray-600">Pilihan batik terbaik untuk mempercantik penampilan Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach($latest_products as $row): ?>
            <div class="bg-white rounded-lg shadow-md overflow-hidden transform hover:-translate-y-1 transition duration-300">
                <div class="h-64 overflow-hidden relative">
                    <?php
                        $img = !empty($row['gambar_url']) ? $row['gambar_url'] : 'https://via.placeholder.com/400x300?text=No+Image';
                        if(!filter_var($img, FILTER_VALIDATE_URL)) {
                            $img = 'uploads/' . $img;
                        }
                    ?>
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($row['nama_motif']) ?>" class="w-full h-full object-cover">
                    <div class="absolute top-4 right-4 bg-batik-brown text-batik-cream text-xs px-2 py-1 rounded font-bold">
                        <?= htmlspecialchars($row['kategori']) ?>
                    </div>
                </div>
                <div class="p-6">
                    <p class="text-sm text-gray-500 mb-1"><?= htmlspecialchars($row['asal_daerah']) ?></p>
                    <h3 class="text-xl font-playfair font-bold text-batik-brown mb-2"><?= htmlspecialchars($row['nama_motif']) ?></h3>
                    <p class="text-batik-gold font-bold text-lg mb-4">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                    <a href="detail.php?id=<?= $row['id'] ?>" class="block w-full text-center border border-batik-brown text-batik-brown py-2 rounded hover:bg-batik-brown hover:text-batik-cream transition">Lihat Detail</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-12">
            <a href="koleksi.php" class="inline-block btn-primary px-8 py-3 rounded-full font-bold">Lihat Semua Koleksi</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
