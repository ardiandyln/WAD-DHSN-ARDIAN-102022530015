<?php
require "koneksi.php";

$stmt = $pdo->query("SELECT * FROM paket_rental ORDER BY id_paket DESC");
$daftarPaket = $stmt->fetchAll();

$warnaJenis = [
    "Lepas Kunci" => "primary",
    "All-in"      => "success",
    "Luar Kota"   => "warning",
];

function e($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Paket Rental</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand navbar-dark bg-rental mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold"> Rental Mobil</span>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Tambah Paket</a>
            <a class="nav-link active" href="data_paket.php">Data Paket</a>
        </div>
    </div>
</nav>

<div class="container">

    <?php if (isset($_GET["pesan"]) && $_GET["pesan"] == "berhasil"): ?>
        <div class="alert alert-success alert-dismissible fade show">
            ✅ Paket rental berhasil disimpan!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif (isset($_GET["pesan"]) && $_GET["pesan"] == "diubah"): ?>
    <div class="alert alert-success alert-dismissible fade show">
        ✅ Paket rental berhasil diubah!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif (isset($_GET["pesan"]) && $_GET["pesan"] == "dihapus"): ?>
    <div class="alert alert-secondary alert-dismissible fade show">
        Paket rental berhasil dihapus.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card border-0 shadow-sm text-center p-3">
                <div class="small text-muted">Total Paket</div>
                <div class="fs-3 fw-bold"><?php echo count($daftarPaket); ?></div>
            </div>
        </div>
        <?php foreach ($warnaJenis as $jenis => $warna): ?>
            <?php
            $jumlah = 0;
            foreach ($daftarPaket as $p) {
                if ($p["jenis_paket"] == $jenis) {
                    $jumlah++;
                }
            }
            ?>
            <div class="col-6 col-md-3">
                <div class="card stat-card border-0 shadow-sm text-center p-3">
                    <div class="small text-muted"><?php echo $jenis; ?></div>
                    <div class="fs-3 fw-bold text-<?php echo $warna; ?>"><?php echo $jumlah; ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-rental text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Paket Rental</h5>
            <div>
                <a href="index.php" class="btn btn-light btn-sm">+ Tambah Paket</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle mb-0">
                    <thead class="table-rental text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="18%">Nama Paket</th>
                            <th width="12%">Jenis</th>
                            <th width="9%">Durasi</th>
                            <th width="13%">Harga</th>
                            <th width="16%">Fasilitas</th>
                            <th width="27%">Ketentuan</th>
                            <th width="12%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarPaket)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada data paket. <a href="index.php">Tambah paket sekarang</a>.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($daftarPaket as $i => $p): ?>
                                <tr>
                                    <td class="text-center"><?php echo $i + 1; ?></td>
                                    <td class="fw-semibold"><?php echo e($p["nama_paket"]); ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-<?php echo $warnaJenis[$p["jenis_paket"]]; ?>">
                                            <?php echo e($p["jenis_paket"]); ?>
                                        </span>
                                    </td>
                                    <td class="text-center"><?php echo $p["durasi"]; ?> hari</td>
                                    <td class="text-end"><?php echo rupiah($p["harga"]); ?></td>
                                    <td>
                                        <?php if (empty($p["fasilitas"])): ?>
                                            <span class="text-muted">-</span>
                                        <?php else: ?>
                                            <?php foreach(explode(",",$p["fasilitas"]) as $f): ?>
                                                <span class="badge bg-light text-dark border mb-1"><?php echo e($f); ?></span>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo nl2br(e($p["ketentuan"])); ?></td>
                                    <td class="text-center">
                                    <a href="edit_paket.php?id=<?php echo $p["id_paket"]; ?>" class="btn btn-warning btn-sm mb-1">Edit</a>

                                    <form method="POST" action="hapus_paket.php" class="d-inline"
                                        data-pesan="Hapus paket &quot;<?php echo e($p["nama_paket"]); ?>&quot;?"
                                        onsubmit="return confirm(this.dataset.pesan)">
                                        <input type="hidden" name="id_paket" value="<?php echo $p["id_paket"]; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm mb-1">Hapus</button>
                                    </form>
                                </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<footer class="text-center text-muted small py-3">
    &copy; <?php echo date("Y"); ?> Rental Mobil &middot; Modul Paket Rental
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
