<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/crypto.php';

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$pdo = db();
$message = '';
$error = '';
$editRecord = null;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'create' || $action === 'update') {
            $name = trim((string)($_POST['name'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $note = trim((string)($_POST['note'] ?? ''));

            if ($name === '' || $email === '') {
                throw new RuntimeException('Nama dan email wajib diisi.');
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('Format email tidak valid.');
            }

            $nameEnc = xorEncrypt($name);
            $emailEnc = xorEncrypt($email);
            $noteEnc = xorEncrypt($note);

            if ($action === 'create') {
                $stmt = $pdo->prepare(
                    'INSERT INTO contacts (name_enc, email_enc, note_enc) VALUES (?, ?, ?)'
                );
                $stmt->execute([$nameEnc, $emailEnc, $noteEnc]);
                $message = 'Data berhasil ditambahkan dan disimpan dalam bentuk terenkripsi.';
            } else {
                $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
                if (!$id) {
                    throw new RuntimeException('ID data tidak valid.');
                }
                $stmt = $pdo->prepare(
                    'UPDATE contacts SET name_enc = ?, email_enc = ?, note_enc = ? WHERE id = ?'
                );
                $stmt->execute([$nameEnc, $emailEnc, $noteEnc, $id]);
                $message = 'Data berhasil diperbarui.';
            }
        } elseif ($action === 'delete') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) {
                throw new RuntimeException('ID data tidak valid.');
            }
            $stmt = $pdo->prepare('DELETE FROM contacts WHERE id = ?');
            $stmt->execute([$id]);
            $message = 'Data berhasil dihapus.';
        }

        // Redirect mencegah pengiriman ulang form ketika halaman di-refresh.
        $status = rawurlencode($message);
        header('Location: index.php?status=' . $status);
        exit;
    }

    if (isset($_GET['edit'])) {
        $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
        if ($id) {
            $stmt = $pdo->prepare('SELECT * FROM contacts WHERE id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if ($row) {
                $editRecord = [
                    'id' => $row['id'],
                    'name' => xorDecrypt($row['name_enc']),
                    'email' => xorDecrypt($row['email_enc']),
                    'note' => xorDecrypt($row['note_enc']),
                ];
            }
        }
    }

    $rows = $pdo->query('SELECT id, name_enc, email_enc, note_enc, created_at FROM contacts ORDER BY id DESC')->fetchAll();
    $contacts = [];
    foreach ($rows as $row) {
        $contacts[] = [
            'id' => $row['id'],
            'name' => xorDecrypt($row['name_enc']),
            'email' => xorDecrypt($row['email_enc']),
            'note' => xorDecrypt($row['note_enc']),
            'created_at' => $row['created_at'],
        ];
    }
} catch (Throwable $ex) {
    $error = $ex->getMessage();
    $contacts = $contacts ?? [];
}

if (isset($_GET['status'])) {
    $message = (string)$_GET['status'];
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Stream XOR</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main class="container">
    <header class="hero">
        <p class="eyebrow">SIMULASI KRIPTOGRAFI SIMETRIS</p>
        <h1>CRUD dengan Stream XOR</h1>
        <p>Data dienkripsi sebelum disimpan ke MySQL dan didekripsi saat ditampilkan.</p>
    </header>

    <?php if ($message !== ''): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <section class="panel">
        <h2><?= $editRecord ? 'Update Data' : 'Create Data' ?></h2>
        <form method="post" action="index.php" class="form-grid">
            <input type="hidden" name="action" value="<?= $editRecord ? 'update' : 'create' ?>">
            <?php if ($editRecord): ?><input type="hidden" name="id" value="<?= e((string)$editRecord['id']) ?>"><?php endif; ?>
            <label>Nama
                <input name="name" required maxlength="150" value="<?= e($editRecord['name'] ?? '') ?>" placeholder="Contoh: Andi">
            </label>
            <label>Email
                <input type="email" name="email" required maxlength="190" value="<?= e($editRecord['email'] ?? '') ?>" placeholder="andi@email.com">
            </label>
            <label class="full">Catatan
                <textarea name="note" rows="3" placeholder="Catatan tambahan..."><?= e($editRecord['note'] ?? '') ?></textarea>
            </label>
            <div class="actions full">
                <button type="submit"><?= $editRecord ? 'Simpan Perubahan' : 'Tambah Data' ?></button>
                <?php if ($editRecord): ?><a class="button secondary" href="index.php">Batal</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="section-heading">
            <div><h2>Read Data</h2><p><?= count($contacts) ?> data ditemukan</p></div>
            <span class="tag">Tampilan plaintext hasil dekripsi</span>
        </div>
        <?php if (!$contacts): ?>
            <p class="empty">Belum ada data. Tambahkan data melalui formulir di atas.</p>
        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Catatan</th><th>Dibuat</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><?= e((string)$contact['id']) ?></td>
                        <td><?= e($contact['name']) ?></td>
                        <td><?= e($contact['email']) ?></td>
                        <td><?= nl2br(e($contact['note'])) ?></td>
                        <td><?= e($contact['created_at']) ?></td>
                        <td class="row-actions">
                            <a class="button small secondary" href="index.php?edit=<?= e((string)$contact['id']) ?>">Edit</a>
                            <form method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e((string)$contact['id']) ?>">
                                <button class="small danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>

    <section class="notice">
        <strong>Catatan demonstrasi:</strong> Stream XOR memakai operasi XOR byte-per-byte dengan kunci yang diulang.
        Implementasi ini hanya untuk memahami konsep tugas. Jangan gunakan untuk melindungi data sungguhan.
    </section>
    <footer>PHP · MySQL · PDO · Stream XOR</footer>
</main>
</body>
</html>
