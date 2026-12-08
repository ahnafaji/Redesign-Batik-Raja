<?php
$page_title = 'Dashboard';
include 'includes/header.php';

// Hitung total produk
$stmt_total = $pdo->query("SELECT COUNT(*) as total FROM produk_batik");
$total_produk = $stmt_total->fetch()['total'];

// Hitung total stok
$stmt_stok = $pdo->query("SELECT SUM(stok) as total_stok FROM produk_batik");
$total_stok = $stmt_stok->fetch()['total_stok'] ?? 0;

// Ambil 5 produk terbaru
$stmt_latest = $pdo->query("SELECT * FROM produk_batik ORDER BY created_at DESC LIMIT 5");
$latest_products = $stmt_latest->fetchAll();
?>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-batik-brown flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500 font-semibold mb-1 uppercase tracking-wide">Total Produk Batik</p>
            <h3 class="text-3xl font-bold text-gray-800"><?= number_format($total_produk) ?></h3>
        </div>
        <div class="p-3 bg-yellow-100 text-batik-brown rounded-full text-2xl">
            <i class="fas fa-boxes"></i>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-batik-gold flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500 font-semibold mb-1 uppercase tracking-wide">Total Stok Tersedia</p>
            <h3 class="text-3xl font-bold text-gray-800"><?= number_format($total_stok) ?></h3>
        </div>
        <div class="p-3 bg-yellow-100 text-batik-gold rounded-full text-2xl">
            <i class="fas fa-cubes"></i>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mb-8">
    <a href="tambah_produk.php" class="bg-batik-brown hover:bg-batik-gold text-white hover:text-batik-brown font-bold py-2 px-4 rounded shadow transition duration-200 inline-block">
        <i class="fas fa-plus mr-2"></i> Tambah Produk Baru
    </a>
</div>

<!-- Recent Products Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 border-b bg-gray-50 flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-800">Produk Terbaru</h3>
        <a href="produk.php" class="text-sm text-batik-brown hover:underline font-semibold">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal border-b">
                    <th class="py-3 px-6">ID</th>
                    <th class="py-3 px-6">Nama Motif</th>
                    <th class="py-3 px-6">Kategori</th>
                    <th class="py-3 px-6">Harga</th>
                    <th class="py-3 px-6">Stok</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <?php if(count($latest_products) > 0): ?>
                    <?php foreach($latest_products as $row): ?>
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="py-3 px-6 text-left whitespace-nowrap">#<?= $row['id'] ?></td>
                        <td class="py-3 px-6 font-medium text-gray-800"><?= htmlspecialchars($row['nama_motif']) ?></td>
                        <td class="py-3 px-6"><?= htmlspecialchars($row['kategori']) ?></td>
                        <td class="py-3 px-6">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td class="py-3 px-6">
                            <?php if($row['stok'] > 10): ?>
                                <span class="bg-green-100 text-green-700 py-1 px-3 rounded-full text-xs font-bold"><?= $row['stok'] ?></span>
                            <?php elseif($row['stok'] > 0): ?>
                                <span class="bg-yellow-100 text-yellow-700 py-1 px-3 rounded-full text-xs font-bold"><?= $row['stok'] ?></span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-700 py-1 px-3 rounded-full text-xs font-bold">Habis</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3 px-6 text-center">
                            <div class="flex item-center justify-center space-x-2">
                                <a href="../detail.php?id=<?= $row['id'] ?>" target="_blank" class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit_produk.php?id=<?= $row['id'] ?>" class="w-4 mr-2 transform hover:text-yellow-500 hover:scale-110" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="py-4 px-6 text-center text-gray-500">Belum ada data produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
