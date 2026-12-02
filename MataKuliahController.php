<?php

/**
 * Class MataKuliahController
 * Pengatur alur aksi aplikasi (index, create, edit, delete)
 * serta validasi input dan penanganan error database.
 */
class MataKuliahController
{
    private $model;

    private const DAFTAR_PRODI = [
        'D3 Komputerisasi Akuntansi',
        'S1 Sistem Informasi',
        'S1 Rekayasa Perangkat Lunak',
    ];

    private const DAFTAR_STATUS = ['Aktif', 'Tidak Aktif'];

    public function __construct(MataKuliah $model)
    {
        $this->model = $model;
    }

    /**
     * Menampilkan daftar seluruh data mata kuliah.
     */
    public function index()
    {
        $dataMataKuliah = $this->model->getAll();
        $statusNotif = $_GET['status'] ?? '';
        $pesanNotif = $_GET['msg'] ?? '';

        $this->render('index', [
            'dataMataKuliah' => $dataMataKuliah,
            'statusNotif'    => $statusNotif,
            'pesanNotif'     => $pesanNotif,
        ]);
    }

    /**
     * Menampilkan form tambah data & memproses penyimpanan data baru.
     */
    public function create()
    {
        $error = '';
        $old = [
            'kode'   => '',
            'nama'   => '',
            'prodi'  => '',
            'smt'    => 1,
            'sks'    => 2,
            'status' => 'Aktif',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$input, $validationError] = $this->extractAndValidateInput($_POST);
            $old = $input;

            if ($validationError !== '') {
                $error = $validationError;
            } else {
                $error = $this->executeSave(function () use ($input) {
                    return $this->model->create($input);
                });

                if ($error === '') {
                    $this->redirectWithMessage('success', 'Data mata kuliah berhasil ditambahkan.');
                }
            }
        }

        $this->render('create', [
            'error'        => $error,
            'old'          => $old,
            'daftarProdi'  => self::DAFTAR_PRODI,
            'daftarStatus' => self::DAFTAR_STATUS,
        ]);
    }

    /**
     * Menampilkan form edit data & memproses pembaruan data.
     */
    public function edit()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        }

        if (!$id || $id <= 0) {
            $this->redirectWithMessage('error', 'ID mata kuliah tidak valid.');
        }

        $row = $this->model->getById($id);
        if (!$row) {
            $this->redirectWithMessage('error', 'Data mata kuliah tidak ditemukan.');
        }

        $error = '';
        $formData = [
            'id'     => $row['IdMataKuliah'],
            'kode'   => $row['KodeMataKuliah'],
            'nama'   => $row['NamaMataKuliah'],
            'prodi'  => $row['ProgramStudi'],
            'smt'    => $row['Semester'],
            'sks'    => $row['SKS'],
            'status' => $row['Status'],
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            [$input, $validationError] = $this->extractAndValidateInput($_POST);
            $formData = array_merge(['id' => $id], $input);

            if ($validationError !== '') {
                $error = $validationError;
            } else {
                $error = $this->executeSave(function () use ($id, $input) {
                    return $this->model->update($id, $input);
                });

                if ($error === '') {
                    $this->redirectWithMessage('success', 'Data mata kuliah berhasil diperbarui.');
                }
            }
        }

        $this->render('edit', [
            'error'        => $error,
            'formData'     => $formData,
            'daftarProdi'  => self::DAFTAR_PRODI,
            'daftarStatus' => self::DAFTAR_STATUS,
        ]);
    }

    /**
     * Menghapus data mata kuliah berdasarkan ID.
     */
    public function delete()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id || $id <= 0) {
            $this->redirectWithMessage('error', 'ID mata kuliah tidak valid.');
        }

        $row = $this->model->getById($id);
        if (!$row) {
            $this->redirectWithMessage('error', 'Data mata kuliah tidak ditemukan.');
        }

        try {
            $this->model->delete($id);
            $this->redirectWithMessage('success', 'Data mata kuliah berhasil dihapus.');
        } catch (PDOException $e) {
            $this->redirectWithMessage('error', 'Gagal menghapus data mata kuliah.');
        }
    }

    /**
     * Mengambil dan memvalidasi input form create/edit secara seragam.
     *
     * @param array $post
     * @return array [array $input, string $error]
     */
    private function extractAndValidateInput(array $post): array
    {
        $input = [
            'kode'   => trim((string)($post['kode'] ?? '')),
            'nama'   => trim((string)($post['nama'] ?? '')),
            'prodi'  => trim((string)($post['prodi'] ?? '')),
            'smt'    => (int)($post['smt'] ?? 0),
            'sks'    => (int)($post['sks'] ?? 0),
            'status' => trim((string)($post['status'] ?? 'Aktif')),
        ];

        if ($input['kode'] === '' || mb_strlen($input['kode']) > 20) {
            return [$input, 'Kode Mata Kuliah wajib diisi (maksimal 20 karakter).'];
        }
        if ($input['nama'] === '' || mb_strlen($input['nama']) > 100) {
            return [$input, 'Nama Mata Kuliah wajib diisi (maksimal 100 karakter).'];
        }
        if (!in_array($input['prodi'], self::DAFTAR_PRODI, true)) {
            return [$input, 'Silakan pilih Program Studi yang valid.'];
        }
        if ($input['smt'] < 1 || $input['smt'] > 8) {
            return [$input, 'Semester harus berupa angka antara 1 sampai 8.'];
        }
        if ($input['sks'] < 1 || $input['sks'] > 6) {
            return [$input, 'Bobot SKS harus berupa angka antara 1 sampai 6.'];
        }
        if (!in_array($input['status'], self::DAFTAR_STATUS, true)) {
            return [$input, 'Status mata kuliah harus Aktif atau Tidak Aktif.'];
        }

        return [$input, ''];
    }

    /**
     * Menjalankan operasi simpan (create/update) dan menangkap pelanggaran constraint unik.
     *
     * @param callable $operation
     * @return string Pesan error (kosong jika berhasil)
     */
    private function executeSave(callable $operation): string
    {
        try {
            $operation();
            return '';
        } catch (PDOException $e) {
            if ((string)$e->getCode() === '23000') {
                return 'Kode Mata Kuliah atau Nama Mata Kuliah sudah terdaftar. Gunakan nilai yang unik.';
            }
            return 'Terjadi kesalahan saat menyimpan data ke database.';
        }
    }

    /**
     * Memuat file view dengan variabel yang terisolasi.
     */
    private function render(string $viewName, array $data = [])
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . "/../views/{$viewName}.php";
    }

    /**
     * Mengalihkan ke halaman utama dengan pesan status.
     */
    private function redirectWithMessage(string $status, string $message)
    {
        $query = http_build_query([
            'status' => $status,
            'msg'    => $message,
        ]);
        header("Location: index.php?{$query}");
        exit;
    }
}
