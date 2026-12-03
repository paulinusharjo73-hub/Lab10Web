<h2>Tambah Kategori</h2>
<?php
$form = new Form("", "Simpan Kategori");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    if (!csrf_ok()) {
        echo "<p>Token tidak valid.</p>";
    } elseif ($nama === "" || mb_strlen($nama) > 100) {
        $form->setValues(["nama" => $nama]);
        $form->setErrors(["nama" => "Nama kategori wajib diisi (maks. 100 karakter)."]);
    } else {
        try {
            (new Database())->insertKategori($nama);
            flash("Kategori berhasil ditambahkan.");
            redirect("/kategori/index");
        } catch (RuntimeException $ex) {
            $form->setValues(["nama" => $nama]);
            $form->setErrors(["nama" => "Kategori sudah ada atau gagal disimpan."]);
        }
    }
}
$form->displayForm();
