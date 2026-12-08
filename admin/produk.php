<?php
$page_title = 'Manajemen Produk';
include 'includes/header.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM produk_batik WHERE nama_motif LIKE :search OR kategori LIKE :search OR asal_daerah LIKE :search ORDER BY created_at DESC");
    $stmt->execute(['search' => "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM produk_batik ORDER BY created_at DESC");
}
$products = $stmt->fetchAll();
?>

<!-- Action Bar -->
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <a href="tambah_produk.php" class="bg-batik-brown hover:bg-batik-gold text-white font-bold py-2 px-4 rounded shadow transition w-full md:w-auto text-center">
        <i class="fas fa-plus mr-2"></i> Tambah Produk Baru
    </a>
    
    <form action="produk.php" method="GET" class="w-full md:w-1/3">
        <div class="relative flex items-center w-full h-10 rounded-lg focus-within:shadow-lg bg-white overflow-hidden border border-gray-300">
            <div class="grid place-items-center h-full w-12 text-gray-300">
                <i class="fas fa-search"></i>
            </div>
            <input
            class="peer h-full w-full outline-none text-sm text-gray-700 pr-2"
            type="text"
            name="search"
            value="<?= htmlspecialchars($search) ?>"
            placeholder="Cari produk..." />
        </div>
    </form>
</div>

<!-- Alert Messages (jika ada) -->
<?php if(isset($_GET['status'])): ?>
    <?php if($_GET['status'] == 'deleted'): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
            <p>Produk berhasil dihapus.</p>
        </div>
    <?php elseif($_GET['status'] == 'added'): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded" role="alert">
            <p>Produk baru berhasil ditambahkan.</p>
        </div>
    <?php elseif($_GET['status'] == 'updated'): ?>
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded" role="alert">
            <p>Data produk berhasil diperbarui.</p>
        </div>
    <?php endif; ?>
<?php endif; ?>

<!-- Products Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-batik-brown text-white uppercase text-sm leading-normal">
                    <th class="py-3 px-6">Gambar</th>
                    <th class="py-3 px-6">Nama Motif</th>
                    <th class="py-3 px-6">Kategori</th>
                    <th class="py-3 px-6">Harga</th>
                    <th class="py-3 px-6">Stok</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <?php if(count($products) > 0): ?>
                    <?php foreach($products as $row): ?>
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="py-3 px-6">
                            <?php
                                $img = !empty($row['gambar_url']) ? $row['gambar_url'] : 'https://via.placeholder.com/150?text=No+Image';
                                if(!filter_var($img, FILTER_VALIDATE_URL)) {
                                    $img = '../uploads/' . $img;
                                }
                            ?>
                            <img src="<?= htmlspecialchars($img) ?>" alt="img" class="w-12 h-12 rounded object-cover border border-gray-300">
                        </td>
                        <td class="py-3 px-6 font-medium text-gray-800">
                            <?= htmlspecialchars($row['nama_motif']) ?>
                            <div class="text-xs text-gray-500 mt-1"><?= htmlspecialchars($row['asal_daerah']) ?></div>
                        </td>
                        <td class="py-3 px-6"><?= htmlspecialchars($row['kategori']) ?></td>
                        <td class="py-3 px-6 font-bold text-batik-gold">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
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
                            <div class="flex item-center justify-center space-x-3">
                                <a href="../detail.php?id=<?= $row['id'] ?>" target="_blank" class="transform text-blue-500 hover:scale-110" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="edit_produk.php?id=<?= $row['id'] ?>" class="transform text-yellow-500 hover:scale-110" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="hapus_produk.php?id=<?= $row['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')" class="transform text-red-500 hover:scale-110" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="py-8 px-6 text-center text-gray-500">
                            Tidak ada data produk yang ditemukan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
