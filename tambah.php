<?php 
require_once 'database.php';
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gambar = $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "img/" . $gambar);
    
    $db->insertProduk($_POST['nama'], $_POST['brand'], $_POST['harga'], $_POST['stok'], $gambar);
    header("Location: index.php");
    exit();
}

require_once 'layout/web_header.php'; 
?>

<div class="container py-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 600px;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-plus-circle fs-3"></i>
                </div>
                <h3 class="fw-bold mb-0">Tambah Produk</h3>
                <p class="text-secondary small">Tambahkan koleksi sepatu lari terbaru</p>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded-3" id="nama" name="nama" placeholder="Nama Sepatu" required>
                    <label for="nama"><i class="bi bi-tag me-2"></i>Nama Sepatu</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded-3" id="brand" name="brand" placeholder="Brand" required>
                    <label for="brand"><i class="bi bi-patch-check me-2"></i>Brand / Merk</label>
                </div>
                
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" class="form-control rounded-3" id="harga" name="harga" placeholder="Harga" required>
                            <label for="harga"><i class="bi bi-cash-stack me-2"></i>Harga (Rp)</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" class="form-control rounded-3" id="stok" name="stok" placeholder="Stok" required>
                            <label for="stok"><i class="bi bi-box-seam me-2"></i>Stok (Psg)</label>
                        </div>
                    </div>
                </div>

              

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary ps-1">Foto Produk</label>
                    <input type="file" name="gambar" class="form-control rounded-3 shadow-sm" required accept="image/*">
                </div>

                <button class="btn btn-success w-100 py-3 rounded-pill fw-bold shadow-sm mb-3" type="submit">
                    <i class="bi bi-save me-2"></i>Simpan ke Katalog
                </button>
                <a href="index.php" class="btn btn-outline-secondary w-100 py-2 rounded-pill">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php' ?>