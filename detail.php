<?php
$page_title = 'Detail Produk';
include 'includes/header.php';
require 'config/db.php';

if (!isset($_GET['id'])) {
    header('Location: koleksi.php');
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM produk_batik WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<div class='container mx-auto px-4 py-20 text-center'><h1 class='text-2xl'>Produk tidak ditemukan.</h1></div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="bg-white py-12">
    <div class="container mx-auto px-4">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-8">
            <a href="index.php" class="hover:text-batik-brown">Home</a> &gt; 
            <a href="koleksi.php" class="hover:text-batik-brown">Koleksi</a> &gt; 
            <span class="text-batik-brown font-semibold"><?= htmlspecialchars($product['nama_motif']) ?></span>
        </nav>

        <div class="flex flex-col md:flex-row gap-12">
            <!-- Product Image -->
            <div class="md:w-1/2">
                <div class="rounded-lg overflow-hidden shadow-lg">
                    <?php
                        $img = !empty($product['gambar_url']) ? $product['gambar_url'] : 'https://via.placeholder.com/800x600?text=No+Image';
                        if(!filter_var($img, FILTER_VALIDATE_URL)) {
                            $img = 'uploads/' . $img;
                        }
                    ?>
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($product['nama_motif']) ?>" class="w-full h-auto object-cover">
                </div>
            </div>

            <!-- Product Info -->
            <div class="md:w-1/2">
                <div class="mb-2">
                    <span class="bg-batik-cream text-batik-brown text-sm px-3 py-1 rounded-full font-semibold mr-2 border border-batik-brown">
                        <?= htmlspecialchars($product['kategori']) ?>
                    </span>
                    <span class="text-gray-500 text-sm"><i class="fas fa-map-marker-alt"></i> Asal: <?= htmlspecialchars($product['asal_daerah']) ?></span>
                </div>
                
                <h1 class="text-3xl md:text-4xl font-playfair font-bold text-batik-brown mt-4 mb-2"><?= htmlspecialchars($product['nama_motif']) ?></h1>
                <p class="text-2xl font-bold text-batik-gold mb-6">Rp <?= number_format($product['harga'], 0, ',', '.') ?></p>

                <div class="prose prose-sm text-gray-700 mb-8 max-w-none">
                    <h3 class="font-bold text-lg mb-2 text-batik-brown border-b pb-2">Deskripsi Motif</h3>
                    <p class="whitespace-pre-line"><?= nl2br(htmlspecialchars($product['deskripsi'])) ?></p>
                </div>

                <div class="bg-batik-cream p-6 rounded-lg mb-8 border border-yellow-800 border-opacity-20">
                    <h3 class="font-bold text-lg mb-4 text-batik-brown">Spesifikasi Kain</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <span class="w-24 text-gray-600 font-semibold">Bahan</span>
                            <span class="text-gray-800">: <?= htmlspecialchars($product['bahan']) ?></span>
                        </li>
                        <li class="flex items-start">
                            <span class="w-24 text-gray-600 font-semibold">Ukuran</span>
                            <span class="text-gray-800">: <?= htmlspecialchars($product['ukuran']) ?></span>
                        </li>
                        <li class="flex items-start">
                            <span class="w-24 text-gray-600 font-semibold">Ketersediaan</span>
                            <span class="font-bold <?= $product['stok'] > 0 ? 'text-green-600' : 'text-red-600' ?>">
                                : <?= $product['stok'] > 0 ? $product['stok'] . ' potong (Ready Stock)' : 'Habis' ?>
                            </span>
                        </li>
                    </ul>
                </div>

                <!-- Action Button -->
                <div>
                    <?php if($product['stok'] > 0): ?>
                        <a href="https://wa.me/6281234567890?text=Halo%20Batikraja,%20saya%20tertarik%20dengan%20produk%20<?= urlencode($product['nama_motif']) ?>" target="_blank" class="block w-full text-center bg-batik-brown text-batik-cream py-4 rounded-lg font-bold text-lg hover:bg-batik-gold hover:text-batik-brown transition shadow-lg flex justify-center items-center">
                            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            Beli via WhatsApp
                        </a>
                    <?php else: ?>
                        <button disabled class="w-full text-center bg-gray-400 text-white py-4 rounded-lg font-bold text-lg cursor-not-allowed">Stok Habis</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Produk Lainnya -->
<?php
$stmt_other = $pdo->prepare("SELECT * FROM produk_batik WHERE id != ? ORDER BY RAND() LIMIT 4");
$stmt_other->execute([$id]);
$others = $stmt_other->fetchAll();

if(count($others) > 0):
?>
<div class="bg-batik-cream py-12">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-playfair font-bold text-batik-brown mb-8 text-center border-b border-yellow-800 pb-4">Lihat Koleksi Lainnya</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <?php foreach($others as $row): ?>
            <a href="detail.php?id=<?= $row['id'] ?>" class="bg-white rounded shadow hover:shadow-md transition overflow-hidden group block">
                <div class="h-40 md:h-48 overflow-hidden">
                    <?php
                        $img = !empty($row['gambar_url']) ? $row['gambar_url'] : 'https://via.placeholder.com/400x300';
                        if(!filter_var($img, FILTER_VALIDATE_URL)) {
                            $img = 'uploads/' . $img;
                        }
                    ?>
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($row['nama_motif']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                </div>
                <div class="p-3">
                    <h4 class="font-playfair font-bold text-batik-brown truncate text-sm md:text-base"><?= htmlspecialchars($row['nama_motif']) ?></h4>
                    <p class="text-batik-gold font-bold text-xs md:text-sm">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
