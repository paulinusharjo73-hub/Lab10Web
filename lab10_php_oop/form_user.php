<?php
// Latihan 3 + Bagian 6: integrasi Form dan Database (insert, baca, hapus)
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

session_start();
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
function csrf_token() {
    if (empty($_SESSION['_token'])) $_SESSION['_token'] = bin2hex(random_bytes(32));
    return $_SESSION['_token'];
}
function csrf_ok() {
    return isset($_POST['_token'], $_SESSION['_token'])
        && hash_equals($_SESSION['_token'], $_POST['_token']);
}

$pesan = "";
$errors = [];
$old = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_ok()) {
        $pesan = "Token tidak valid.";
    } else {
        try {
            $db = new Database();
            if (isset($_POST["hapus_id"])) {
                $pesan = $db->deleteUser((int)$_POST["hapus_id"])
                    ? "Data berhasil dihapus." : "Data gagal dihapus.";
            } else {
                $nama  = trim($_POST["nama"] ?? "");
                $email = trim($_POST["email"] ?? "");
                $old = ["nama" => $nama, "email" => $email];
                if ($nama === "") $errors["nama"] = "Nama wajib diisi.";
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors["email"] = "Email tidak valid.";
                if (!$errors) {
                    $pesan = $db->insertUser($nama, $email)
                        ? "Data berhasil disimpan." : "Data gagal disimpan.";
                    $old = [];
                } else {
                    $pesan = "Nama wajib diisi dan email harus valid.";
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat memproses data (email mungkin sudah terdaftar).";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->setValues($old);
$form->setErrors($errors);

try {
    $db = $db ?? new Database();
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    $users = [];
    $pesan = $pesan ?: "Koneksi database gagal.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Pengguna</title></head>
<body>
<h2>Form Input User (OOP)</h2>
<p><?= e($pesan) ?></p>
<?php $form->displayForm(); ?>

<h3>Daftar User</h3>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= e($u["id"]) ?></td>
        <td><?= e($u["nama"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td>
            <form method="post" onsubmit="return confirm('Hapus data ini?')">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="hapus_id" value="<?= e($u["id"]) ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
