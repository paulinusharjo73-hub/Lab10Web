<h2>Ubah Artikel</h2>
<?php
require_once __DIR__ . "/_form.php";

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$artikel = $id > 0 ? $db->getArtikel($id) : null;

if (!$artikel) {
    http_response_code(404);
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}

$kategori = $db->getAllKategori();
$form = buildArtikelForm($kategori, "Perbarui Artikel");
$form->setValues([
    "judul" => $artikel["judul"], "kategori_id" => $artikel["kategori_id"],
    "status" => $artikel["status"],
    "tag" => $artikel["tag"] === "" ? [] : explode(",", $artikel["tag"]),
    "isi" => $artikel["isi"]
]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_ok()) {
        http_response_code(400);
        echo "<p>Token tidak valid.</p>";
    } else {
        [$data, $errors] = validateArtikel($_POST, $kategori);
        if (!$errors) {
            $db->updateArtikel($id, $data["judul"], (int)$data["kategori_id"], $data["status"],
                               implode(",", $data["tag"]), $data["isi"]);
            flash("Artikel berhasil diperbarui.");
            redirect("/artikel/index");
        }
        $form->setValues($data);
        $form->setErrors($errors);
    }
}
$form->displayForm();
