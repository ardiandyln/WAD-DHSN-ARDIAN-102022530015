<?php
require "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: data_paket.php");
    exit();
}

$id = $_POST["id_paket"] ?? "";
if (!ctype_digit($id)) {
    header("Location: data_paket.php");
    exit();
}

$stmt = $pdo->prepare("DELETE FROM paket_rental WHERE id_paket = ?");
$stmt->execute([$id]);

if ($stmt->rowCount() > 0) {
    header("Location: data_paket.php?pesan=dihapus");
} else {
    header("Location: data_paket.php?pesan=tidak_ditemukan");
}
exit();
?>
