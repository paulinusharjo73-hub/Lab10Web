<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_ok()) {
    (new Database())->deleteKategori((int)($_POST["id"] ?? 0));
    flash("Kategori berhasil dihapus.");
} else {
    flash("Permintaan hapus tidak valid.");
}
redirect("/kategori/index");
