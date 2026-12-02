<?php

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/MataKuliah.php';
require_once __DIR__ . '/controllers/MataKuliahController.php';

/**
 * Helper sanitasi output HTML untuk mencegah serangan Cross-Site Scripting (XSS).
 *
 * @param mixed $data
 * @return string
 */
function e($data): string
{
    return htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8');
}

try {
    $database = new Database();
    $pdo = $database->getConnection();

    $model = new MataKuliah($pdo);
    $controller = new MataKuliahController($model);

    $action = $_GET['action'] ?? 'index';

    switch ($action) {
        case 'create':
            $controller->create();
            break;
        case 'edit':
            $controller->edit();
            break;
        case 'delete':
            $controller->delete();
            break;
        default:
            $controller->index();
            break;
    }
} catch (PDOException $ex) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Koneksi Database Gagal</title>';
    echo '<style>body{font-family:system-ui,sans-serif;background:#f8fafc;color:#1e293b;padding:40px;}';
    echo '.box{max-width:640px;margin:auto;background:#fff;border:1px solid #fecaca;border-radius:10px;padding:24px;box-shadow:0 4px 12px rgba(0,0,0,.05);}';
    echo 'h2{color:#b91c1c;margin-top:0;}code{background:#f1f5f9;padding:2px 6px;border-radius:4px;}</style></head><body>';
    echo '<div class="box"><h2>Koneksi Database Gagal</h2>';
    echo '<p>Pastikan layanan <strong>MySQL</strong> di XAMPP sudah berjalan dan database <code>db_akademik</code> beserta tabel <code>mata_kuliah</code> sudah diimpor dari file <code>database.sql</code>.</p>';
    echo '<p><strong>Detail:</strong> ' . e($ex->getMessage()) . '</p>';
    echo '</div></body></html>';
}
