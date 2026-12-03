<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && csrf_ok()) {
    $db = new Database();
    $db->deleteArtikel((int)($_POST["id"] ?? 0));
    flash("Artikel berhasil dihapus.");
} else {
    flash("Permintaan hapus tidak valid.");
}
redirect("/artikel/index");
