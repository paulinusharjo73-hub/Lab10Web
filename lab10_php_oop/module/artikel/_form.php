<?php
// Helper bersama untuk tambah & ubah artikel (bukan route, tidak ada di whitelist)
const ARTIKEL_TAG = ["Berita" => "Berita", "Tutorial" => "Tutorial", "Tips" => "Tips", "Pengumuman" => "Pengumuman"];
const ARTIKEL_STATUS = ["draft" => "Draft", "publish" => "Publish"];

function buildArtikelForm(array $kategori, $submitLabel)
{
    $opsiKategori = ["" => "-- Pilih kategori --"];
    foreach ($kategori as $k) $opsiKategori[$k["id"]] = $k["nama"];

    $form = new Form("", $submitLabel);
    $form->addField("judul", "Judul", "text", [], ["required" => true]);
    $form->addField("kategori_id", "Kategori", "select", $opsiKategori, ["required" => true]);
    $form->addField("status", "Status", "radio", ARTIKEL_STATUS, ["required" => true, "default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", ARTIKEL_TAG);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true]);
    return $form;
}

// Validasi server-side; return [data bersih, daftar error]
function validateArtikel(array $in, array $kategori)
{
    $errors = [];
    $judul  = trim($in["judul"] ?? "");
    $isi    = trim($in["isi"] ?? "");
    $status = $in["status"] ?? "";
    $katId  = $in["kategori_id"] ?? "";
    $tagIn  = isset($in["tag"]) && is_array($in["tag"]) ? $in["tag"] : [];

    $validKat = array_map('strval', array_column($kategori, "id"));

    if ($judul === "" || mb_strlen($judul) > 200) $errors["judul"] = "Judul wajib diisi (maks. 200 karakter).";
    if (!in_array((string)$katId, $validKat, true)) $errors["kategori_id"] = "Pilih kategori yang valid.";
    if (!isset(ARTIKEL_STATUS[$status])) $errors["status"] = "Pilih status.";
    if ($isi === "") $errors["isi"] = "Isi artikel wajib diisi.";

    $tag = array_values(array_intersect($tagIn, array_keys(ARTIKEL_TAG)));

    $data = [
        "judul" => $judul, "kategori_id" => $katId, "status" => $status,
        "tag" => $tag, "isi" => $isi
    ];
    return [$data, $errors];
}
?>
