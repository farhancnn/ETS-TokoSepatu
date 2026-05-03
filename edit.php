<?php 
require_once 'database.php';
$db = new Database();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$p = $db->getProduk($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gambar = $p['gambar']; 
    if ($_FILES['gambar']['name'] != "") {
        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "img/" . $gambar);
    }
    
    $db->updateProduk($id, $_POST['nama'], $_POST['brand'], $_POST['harga'], $_POST['stok'], $gambar);
    header("Location: index.php");
    exit();
}

require_once 'layout/web_header.php'; 
?>

<div class="container py-5 d-flex justify-content-center">
    <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 600px;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-pencil-square fs-3"></i>
                </div>
                <h3 class="fw-bold mb-0">Edit Produk</h3>
                <p class="text-secondary small">Perbarui detail stok atau harga</p>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded-3" id="nama" name="nama" value="<?= htmlspecialchars($p['nama']) ?>" required>
                    <label for="nama">Nama Sepatu</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded-3" id="brand" name="brand" value="<?= htmlspecialchars($p['brand']) ?>" required>
                    <label for="brand">Brand</label>
                </div>
                
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" class="form-control rounded-3" id="harga" name="harga" value="<?= $p['harga'] ?>" required>
                            <label for="harga">Harga (Rp)</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" class="form-control rounded-3" id="stok" name="stok" value="<?= $p['stok'] ?>" required>
                            <label for="stok">Stok</label>
                        </div>
                    </div>
                </div>


                <div class="mb-4 text-center p-3 border rounded-3 bg-light">
                    <p class="small fw-bold text-secondary mb-2">Gambar Saat Ini:</p>
                    <img src="img/<?= $p['gambar'] ?>" class="rounded shadow-sm mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                    <input type="file" name="gambar" class="form-control form-control-sm shadow-sm">
                    <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengganti gambar</small>
                </div>

                <button class="btn btn-warning w-100 py-3 rounded-pill fw-bold shadow-sm mb-3 text-dark" type="submit">
                    <i class="bi bi-check2-circle me-2"></i>Simpan Perubahan
                </button>
                <a href="index.php" class="btn btn-outline-secondary w-100 py-2 rounded-pill">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php' ?>