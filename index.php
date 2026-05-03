<?php 
require_once 'database.php';
$db = new Database();

if (isset($_POST['delete_id'])) {
    $db->deleteProduk($_POST['delete_id']);
    header("Location: index.php");
    exit();
}

if (isset($_POST['buy_id'])) {
    $id_produk = $_POST['buy_id'];
    if ($db->beliProduk($id_produk)) {
        header("Location: index.php?status=success");
        exit();
    }
}

$dataProduk = $db->getAllProduk();

require_once 'layout/web_header.php'; 
?> 

<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-white p-4 d-flex justify-content-between align-items-center border-0">
            <div>
                <h4 class="fw-bold mb-0" style="color:#0954a4">
                    <i class="bi bi-sneakers me-2"></i>TOKO AAN
                </h4>
                <p class="text-secondary mb-0 small">Katalog Sepatu Lari Terbaru</p>
            </div>
            <a href="tambah.php" class="btn btn-success rounded-pill px-4 shadow-sm" style="background:#09a44c; border:none">
                <i class="bi bi-plus-lg me-1"></i> Tambah Produk
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Produk</th>
                        <th>Brand</th>
                        <th>Harga</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataProduk as $index => $row): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="img/<?= $row['gambar'] ?>" class="rounded-3 me-3 shadow-sm" style="width:55px;height:55px;object-fit:cover; border: 1px solid #eee;">
                                <div>
                                    <span class="fw-bold d-block"><?= htmlspecialchars($row['nama']) ?></span>
                                  
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-10 text-dark border border-secondary border-opacity-25 px-3 py-2 rounded-pill">
                                <?= htmlspecialchars($row['brand']) ?>
                            </span>
                        </td>
                        <td class="fw-bold text-dark">
                            Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                        </td>
                        <td class="text-center">
                            <!-- Status Stok -->
                            <?php if ($row['stok'] > 0): ?>
                                <span class="badge bg-info text-dark rounded-pill px-3 py-2">
                                    <?= $row['stok'] ?> Psg
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger rounded-pill px-3 py-2">Habis</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <form method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin membeli <?= htmlspecialchars($row['nama']) ?>?');">
                                <input type="hidden" name="buy_id" value="<?= $row['id'] ?>">
                                <?php if ($row['stok'] > 0): ?>
                                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm">
                                        <i class="bi bi-cart-plus me-1"></i> Beli
                                    </button>
                                <?php else: ?>
                                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3" disabled>
                                         Habis
                                    </button>
                                <?php endif; ?>
                            </form>

                            <span class="mx-2 text-muted opacity-25">|</span>

                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning rounded-circle shadow-sm" title="Edit Data">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus <?= htmlspecialchars($row['nama']) ?> dari katalog?');">
                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle shadow-sm" title="Hapus Data">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($dataProduk)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada produk yang terdaftar.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php' ?>