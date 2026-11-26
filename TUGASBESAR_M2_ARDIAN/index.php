<?php
require "koneksi.php";

$namaPaket = $jenisPaket = $durasi = $harga = $ketentuan = "";
$fasilitas = [];

$namaPaketErr = $jenisPaketErr = $durasiErr = $hargaErr = $ketentuanErr = $fasilitasErr = "";

$daftarJenis     = ["Lepas Kunci", "All-in", "Luar Kota"];
$daftarFasilitas = ["Sopir", "BBM", "Tol & Parkir", "Asuransi"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $namaPaket = trim($_POST["nama_paket"] ?? "");
    if (empty($namaPaket)) {
        $namaPaketErr = "Nama paket wajib diisi";
       } elseif (strlen($namaPaket) < 3) {
        $namaPaketErr = "Nama paket minimal 3 karakter";
    } else {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM paket_rental WHERE nama_paket = ?");
        $cek->execute([$namaPaket]);
        if ($cek->fetchColumn() > 0) {
            $namaPaketErr = "Nama paket sudah terdaftar";
        }
    }

    $jenisPaket = $_POST["jenis_paket"] ?? "";
    if (empty($jenisPaket)) {
        $jenisPaketErr = "Pilih jenis paket";
    } elseif (!in_array($jenisPaket, $daftarJenis)) {
        $jenisPaketErr = "Jenis paket tidak valid";
    }

    $durasi = trim($_POST["durasi"] ?? "");
    if ($durasi === "") {
        $durasiErr = "Durasi sewa wajib diisi";
    } elseif (!ctype_digit($durasi)) {
        $durasiErr = "Durasi hanya boleh angka";
    } elseif ($durasi < 1 || $durasi > 30) {
        $durasiErr = "Durasi sewa antara 1-30 hari";
    }

    $harga = trim($_POST["harga"] ?? "");
    if ($harga === "") {
        $hargaErr = "Harga paket wajib diisi";
    } elseif (!ctype_digit($harga)) {
        $hargaErr = "Harga hanya boleh angka (tanpa titik)";
    } elseif ($harga < 100000) {
        $hargaErr = "Harga minimal Rp 100.000";
    }

    $fasilitas = $_POST["fasilitas"] ?? [];
    foreach ($fasilitas as $f) {
        if (!in_array($f, $daftarFasilitas)) {
            $fasilitasErr = "Fasilitas tidak valid";
        }
    }
    if ($jenisPaket == "All-in" && (!in_array("Sopir", $fasilitas) || !in_array("BBM", $fasilitas))) {
        $fasilitasErr = "Paket All-in wajib termasuk Sopir dan BBM";
    }

    $ketentuan = trim($_POST["ketentuan"] ?? "");
    if (empty($ketentuan)) {
        $ketentuanErr = "Ketentuan wajib diisi";
    } elseif (strlen($ketentuan) < 10) {
        $ketentuanErr = "Ketentuan minimal 10 karakter";
    }

    if (!$namaPaketErr && !$jenisPaketErr && !$durasiErr && !$hargaErr && !$fasilitasErr && !$ketentuanErr) {

        $sql = "INSERT INTO paket_rental (nama_paket, jenis_paket, durasi, harga, fasilitas, ketentuan)
                VALUES (:nama, :jenis, :durasi, :harga, :fasilitas, :ketentuan)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":nama"      => $namaPaket,
            ":jenis"     => $jenisPaket,
            ":durasi"    => $durasi,
            ":harga"     => $harga,
            ":fasilitas" => empty($fasilitas) ? null : implode(",", $fasilitas),
            ":ketentuan" => $ketentuan,
        ]);

        header("Location: data_paket.php?pesan=berhasil");
        exit();
    }
}

function e($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, "UTF-8");
}

function invalid($err) {
    return $err ? "is-invalid" : "";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Paket Rental</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand navbar-dark bg-rental mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">Rental Mobil</span>
        <div class="navbar-nav">
            <a class="nav-link active" href="index.php">Tambah Paket</a>
            <a class="nav-link" href="data_paket.php">Data Paket</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0 mb-5">
                <div class="card-header bg-rental text-white">
                    <h4 class="mb-0 text-center">Form Paket Rental</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="<?php echo e($_SERVER["PHP_SELF"]); ?>" novalidate>
                        <div class="mb-3">
                            <label for="nama_paket" class="form-label">Nama Paket</label>
                            <input type="text" id="nama_paket" name="nama_paket"
                                   class="form-control <?php echo invalid($namaPaketErr); ?>"
                                   value="<?php echo e($namaPaket); ?>" placeholder="Contoh: Paket Hemat Weekend">
                            <div class="invalid-feedback">* <?php echo $namaPaketErr; ?></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-block">Jenis Paket</label>
                            <div class="row g-2">
                                <?php
                                $keterangan = [
                                    "Lepas Kunci" => "Penyewa menyetir sendiri",
                                    "All-in"      => "Termasuk sopir & BBM",
                                    "Luar Kota"   => "Perjalanan antar kota",
                                ];
                                foreach ($daftarJenis as $j): ?>
                                    <div class="col-md-4">
                                        <input type="radio" class="btn-check" name="jenis_paket"
                                               id="jenis_<?php echo str_replace(' ', '', $j); ?>"
                                               value="<?php echo $j; ?>" <?php echo ($jenisPaket == $j) ? "checked" : ""; ?>>
                                        <label class="btn btn-outline-rental w-100 py-2"
                                               for="jenis_<?php echo str_replace(' ', '', $j); ?>">
                                            <span class="fw-bold d-block"><?php echo $j; ?></span>
                                            <small><?php echo $keterangan[$j]; ?></small>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if ($jenisPaketErr): ?>
                                <div class="text-danger small mt-1">* <?php echo $jenisPaketErr; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="row">
                            
                            <div class="col-md-6 mb-3">
                                <label for="durasi" class="form-label">Durasi Sewa</label>
                                <div class="input-group has-validation">
                                    <input type="text" id="durasi" name="durasi"
                                           class="form-control <?php echo invalid($durasiErr); ?>"
                                           value="<?php echo e($durasi); ?>" placeholder="1-30">
                                    <span class="input-group-text">Hari</span>
                                    <div class="invalid-feedback">* <?php echo $durasiErr; ?></div>
                                </div>
                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label">Harga Paket</label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" id="harga" name="harga"
                                           class="form-control <?php echo invalid($hargaErr); ?>"
                                           value="<?php echo e($harga); ?>" placeholder="Contoh: 350000">
                                    <div class="invalid-feedback">* <?php echo $hargaErr; ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Fasilitas Termasuk</label>
                            <?php foreach ($daftarFasilitas as $f): ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]"
                                           id="f_<?php echo md5($f); ?>" value="<?php echo e($f); ?>"
                                           <?php echo in_array($f, $fasilitas) ? "checked" : ""; ?>>
                                    <label class="form-check-label" for="f_<?php echo md5($f); ?>"><?php echo e($f); ?></label>
                                </div>
                            <?php endforeach; ?>
                            <?php if ($fasilitasErr): ?>
                                <div class="text-danger small mt-1">* <?php echo $fasilitasErr; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="ketentuan" class="form-label">Ketentuan Sewa</label>
                            <textarea id="ketentuan" name="ketentuan" rows="4"
                                      class="form-control <?php echo invalid($ketentuanErr); ?>"
                                      placeholder="Contoh: Wajib menyerahkan KTP & SIM A asli, denda keterlambatan Rp 50.000/jam"><?php echo e($ketentuan); ?></textarea>
                            <div class="invalid-feedback">* <?php echo $ketentuanErr; ?></div>
                        </div>

                        <div class="d-flex justify-content-center gap-2 mt-4">
                            <button type="reset" class="btn btn-outline-secondary px-4">Reset</button>
                            <button type="submit" class="btn btn-rental px-4">Simpan Paket</button>
                        </div>
                    </form>
                </div>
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
