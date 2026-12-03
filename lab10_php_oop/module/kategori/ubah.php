<h2>Ubah Kategori</h2>
<?php
$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$kat = $id > 0 ? $db->getKategori($id) : null;
if (!$kat) {
    http_response_code(404);
    echo "<p>Kategori tidak ditemukan.</p>";
    return;
}

$form = new Form("", "Perbarui Kategori");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->setValues(["nama" => $kat["nama"]]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    if (!csrf_ok()) {
        echo "<p>Token tidak valid.</p>";
    } elseif ($nama === "" || mb_strlen($nama) > 100) {
        $form->setValues(["nama" => $nama]);
        $form->setErrors(["nama" => "Nama kategori wajib diisi (maks. 100 karakter)."]);
    } else {
        try {
            $db->updateKategori($id, $nama);
            flash("Kategori berhasil diperbarui.");
            redirect("/kategori/index");
        } catch (RuntimeException $ex) {
            $form->setValues(["nama" => $nama]);
            $form->setErrors(["nama" => "Nama kategori sudah dipakai atau gagal disimpan."]);
        }
    }
}
$form->displayForm();
