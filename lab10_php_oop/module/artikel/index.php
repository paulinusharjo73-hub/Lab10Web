<h2>Daftar Artikel</h2>
<?php
$db = new Database();
$rows = $db->getAllArtikel();
?>
<p><a href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a></p>
<table class="data">
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Aksi</th></tr>
    <?php if (!$rows): ?>
        <tr><td colspan="6">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($rows as $i => $r): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= e($r["judul"]) ?></td>
        <td><?= e($r["kategori"] ?? "-") ?></td>
        <td><?= e($r["status"]) ?></td>
        <td><?= e($r["tag"]) ?></td>
        <td>
            <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>/artikel/hapus" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
