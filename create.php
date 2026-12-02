-<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Kuliah - Sistem Manajemen Data Mata Kuliah</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            padding: 32px 16px;
        }
        .card {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #fff;
            padding: 20px 24px;
        }
        .card-header h2 { margin: 0; font-size: 1.25rem; }
        .card-header p { margin: 4px 0 0; font-size: 0.85rem; color: #dbeafe; }
        .card-body { padding: 24px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; font-size: 0.88rem; margin-bottom: 6px; color: #334155; }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.92rem;
            font-family: inherit;
        }
        .form-control:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15); }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .radio-group { display: flex; gap: 20px; padding-top: 4px; }
        .radio-label { display: flex; align-items: center; gap: 6px; font-weight: 500; cursor: pointer; }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 10px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.88rem;
        }
        .actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 22px; }
        .btn {
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-secondary { background: #e2e8f0; color: #334155; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <h2>Tambah Data Mata Kuliah</h2>
        <p>Lengkapi formulir di bawah untuk menambahkan mata kuliah baru.</p>
    </div>
    <div class="card-body">
        <?php if ($error !== ''): ?>
            <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="index.php?action=create" method="POST">
            <div class="form-group">
                <label for="kode">Kode Mata Kuliah:</label>
                <input type="text" id="kode" name="kode" class="form-control" required maxlength="20"
                       placeholder="Kode... (Contoh: SSI-0401)"
                       value="<?= htmlspecialchars($old['kode'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-group">
                <label for="nama">Nama Mata Kuliah:</label>
                <input type="text" id="nama" name="nama" class="form-control" required maxlength="100"
                       placeholder="Nama... (Contoh: Pemrograman Web Lanjut)"
                       value="<?= htmlspecialchars($old['nama'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-group">
                <label for="prodi">Program Studi:</label>
                <select id="prodi" name="prodi" required class="form-control">
                    <option value="">-- Pilih Program Studi --</option>
                    <?php foreach ($daftarProdi as $prodi): ?>
                        <option value="<?= htmlspecialchars($prodi, ENT_QUOTES, 'UTF-8') ?>"
                            <?= ($old['prodi'] === $prodi) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($prodi, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row-2">
                <div class="form-group">
                    <label for="smt">Semester (1 - 8):</label>
                    <input type="number" id="smt" name="smt" class="form-control" min="1" max="8" required
                           value="<?= htmlspecialchars((string)$old['smt'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label for="sks">Bobot SKS (1 - 6):</label>
                    <input type="number" id="sks" name="sks" class="form-control" min="1" max="6" required
                           value="<?= htmlspecialchars((string)$old['sks'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Status Mata Kuliah:</label>
                <div class="radio-group">
                    <?php foreach ($daftarStatus as $st): ?>
                        <label class="radio-label">
                            <input type="radio" name="status" value="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>"
                                <?= ($old['status'] === $st) ? 'checked' : '' ?> required>
                            <?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="actions">
                <a href="index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
