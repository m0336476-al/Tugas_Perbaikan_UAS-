<?php

/**
 * Class Database
 * Mengelola koneksi PDO MySQL dengan mode error exception
 * dan prepared statements native (anti-SQL Injection).
 */
class Database
{
    private $host = '127.0.0.1';
    private $dbName = 'db_akademik';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    private $conn = null;

    /**
     * Membuka dan mengembalikan objek koneksi PDO.
     *
     * @return PDO
     * @throws PDOException jika koneksi ke MySQL gagal
     */
    public function getConnection(): PDO
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        return $this->conn;
    }
}
