<h2>Tambah Artikel</h2>
<?php
require_once __DIR__ . "/_form.php";

$db = new Database();
$kategori = $db->getAllKategori();
$form = buildArtikelForm($kategori, "Simpan Artikel");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_ok()) {
        http_response_code(400);
        echo "<p>Token tidak valid.</p>";
    } else {
        [$data, $errors] = validateArtikel($_POST, $kategori);
        if (!$errors) {
            $db->insertArtikel($data["judul"], (int)$data["kategori_id"], $data["status"],
                               implode(",", $data["tag"]), $data["isi"]);
            flash("Artikel berhasil ditambahkan.");
            redirect("/artikel/index");
        }
        $form->setValues($data);   // data input tidak hilang
        $form->setErrors($errors);
    }
}
$form->displayForm();
