<?php
$totalMk = count($dataMataKuliah);
$totalAktif = 0;
$totalSks = 0;
foreach ($dataMataKuliah as $item) {
    if ($item['Status'] === 'Aktif') {
        $totalAktif++;
    }
    $totalSks += (int)$item['SKS'];
}
$totalNonAktif = $totalMk - $totalAktif;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Mata Kuliah - STMIK IKMI Cirebon</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            line-height: 1.5;
        }
        .container { max-width: 1080px; margin: 32px auto; padding: 0 20px; }
        .header {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #fff;
            padding: 24px 28px;
            border-radius: 14px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.2);
        }
        .header h1 { margin: 0; font-size: 1.45rem; }
        .header p { margin: 4px 0 0; font-size: 0.9rem; color: #dbeafe; }
        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform 0.1s ease, opacity 0.15s ease;
        }
        .btn:hover { opacity: 0.92; transform: translateY(-1px); }
        .btn-primary { background: #ffffff; color: #1e3a8a; }
        .btn-edit { background: #e0f2fe; color: #0369a1; padding: 6px 12px; font-size: 0.8rem; }
        .btn-delete { background: #fee2e2; color: #b91c1c; padding: 6px 12px; font-size: 0.8rem; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin: 20px 0;
        }
        .stat-card {
            background: #fff;
            padding: 16px 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .stat-label { font-size: 0.8rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-top: 4px; }
        .alert {
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        thead { background: #f8fafc; border-bottom: 2px solid #e2e8f0; }
        th, td { padding: 13px 16px; font-size: 0.9rem; border-bottom: 1px solid #f1f5f9; }
        th { font-weight: 600; color: #475569; font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.03em; }
        tbody tr:hover { background: #f8fafc; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .badge-aktif { background: #dcfce7; color: #15803d; }
        .badge-nonaktif { background: #f1f5f9; color: #64748b; }
        .aksi { display: flex; gap: 8px; }
        .empty { text-align: center; padding: 36px; color: #64748b; }
        .footer { text-align: center; margin-top: 22px; font-size: 0.82rem; color: #64748b; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Sistem Manajemen Data Mata Kuliah</h1>
            <p>Arsitektur MVC Native PHP &amp; OOP PDO &bull; STMIK IKMI Cirebon</p>
        </div>
        <a href="index.php?action=create" class="btn btn-primary">+ Tambah Mata Kuliah</a>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-label">Total Mata Kuliah</div>
            <div class="stat-value"><?= htmlspecialchars((string)$totalMk, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Status Aktif</div>
            <div class="stat-value" style="color:#15803d;"><?= htmlspecialchars((string)$totalAktif, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tidak Aktif</div>
            <div class="stat-value" style="color:#64748b;"><?= htmlspecialchars((string)$totalNonAktif, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Bobot SKS</div>
            <div class="stat-value" style="color:#1d4ed8;"><?= htmlspecialchars((string)$totalSks, ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </div>

    <?php if ($pesanNotif !== ''): ?>
        <div class="alert <?= ($statusNotif === 'error') ? 'alert-error' : 'alert-success' ?>">
            <?= htmlspecialchars($pesanNotif, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>Program Studi</th>
                        <th>Semester</th>
                        <th>SKS</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($dataMataKuliah)): ?>
                        <tr>
                            <td colspan="8" class="empty">Belum ada data mata kuliah. Silakan tambahkan data baru.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($dataMataKuliah as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= htmlspecialchars($row['KodeMataKuliah'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars($row['NamaMataKuliah'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($row['ProgramStudi'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>Semester <?= htmlspecialchars((string)$row['Semester'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$row['SKS'], ENT_QUOTES, 'UTF-8') ?> SKS</td>
                                <td>
                                    <?php $isAktif = ($row['Status'] === 'Aktif'); ?>
                                    <span class="badge <?= $isAktif ? 'badge-aktif' : 'badge-nonaktif' ?>">
                                        <?= htmlspecialchars($row['Status'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="aksi">
                                        <a href="index.php?action=edit&id=<?= htmlspecialchars((string)$row['IdMataKuliah'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-edit">Edit</a>
                                        <a href="index.php?action=delete&id=<?= htmlspecialchars((string)$row['IdMataKuliah'], ENT_QUOTES, 'UTF-8') ?>"
                                           class="btn btn-delete"
                                           onclick="return confirm('Yakin ingin menghapus mata kuliah <?= htmlspecialchars($row['NamaMataKuliah'], ENT_QUOTES, 'UTF-8') ?>?');">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">
        Pemrograman Web Dasar &bull; MVC Native PHP &amp; PDO Prepared Statements
    </div>
</div>
</body>
</html>
