<?php
$page_title = 'Koleksi Batik';
include 'includes/header.php';
require 'config/db.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM produk_batik WHERE nama_motif LIKE :search OR kategori LIKE :search OR asal_daerah LIKE :search ORDER BY created_at DESC");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM produk_batik ORDER BY created_at DESC");
}
$products = $stmt->fetchAll();
?>

<!-- Header -->
<div class="bg-batik-brown text-batik-cream py-12">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl font-playfair font-bold text-batik-gold mb-4">Koleksi Batik Kami</h1>
        <p class="max-w-2xl mx-auto">Temukan berbagai motif batik pilihan dari seluruh Nusantara.</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <!-- Search Bar -->
    <div class="mb-8 max-w-md mx-auto">
        <form action="koleksi.php" method="GET" class="flex items-center bg-white rounded-full shadow overflow-hidden p-1 border border-gray-200">
            <input type="text" name="search" placeholder="Cari motif, kategori, atau daerah..." value="<?= htmlspecialchars($search) ?>" class="w-full px-4 py-2 focus:outline-none text-gray-700">
            <button type="submit" class="bg-batik-brown text-batik-cream px-6 py-2 rounded-full hover:bg-batik-gold hover:text-batik-brown transition">Cari</button>
        </form>
    </div>

    <!-- Product Grid -->
    <?php if(count($products) > 0): ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach($products as $row): ?>
        <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col h-full transform hover:-translate-y-1 transition duration-300">
            <div class="h-56 overflow-hidden relative group">
                <?php
                    $img = !empty($row['gambar_url']) ? $row['gambar_url'] : 'https://via.placeholder.com/400x300?text=No+Image';
                    if(!filter_var($img, FILTER_VALIDATE_URL)) {
                        $img = 'uploads/' . $img;
                    }
                ?>
                <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($row['nama_motif']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute top-2 right-2 bg-batik-brown text-batik-cream text-xs px-2 py-1 rounded shadow">
                    <?= htmlspecialchars($row['kategori']) ?>
                </div>
            </div>
            <div class="p-5 flex flex-col flex-grow">
                <div class="flex justify-between items-start mb-2">
                    <p class="text-xs text-gray-500 uppercase tracking-wide"><?= htmlspecialchars($row['asal_daerah']) ?></p>
                    <p class="text-xs <?= $row['stok'] > 0 ? 'text-green-600' : 'text-red-500' ?> font-semibold">
                        <?= $row['stok'] > 0 ? 'Stok: '.$row['stok'] : 'Habis' ?>
                    </p>
                </div>
                <h3 class="text-lg font-playfair font-bold text-batik-brown mb-2 flex-grow"><?= htmlspecialchars($row['nama_motif']) ?></h3>
                <p class="text-batik-gold font-bold text-lg mb-4">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                <a href="detail.php?id=<?= $row['id'] ?>" class="block w-full text-center border border-batik-brown text-batik-brown py-2 rounded hover:bg-batik-brown hover:text-batik-cream transition mt-auto">Lihat Detail</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <div class="text-center py-20">
            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <h2 class="text-2xl font-playfair font-bold text-gray-600 mb-2">Produk Tidak Ditemukan</h2>
            <p class="text-gray-500 mb-6">Maaf, kami tidak menemukan produk yang sesuai dengan pencarian "<?= htmlspecialchars($search) ?>"</p>
            <a href="koleksi.php" class="text-batik-brown font-bold hover:underline">Tampilkan Semua Produk</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
