<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../config/database.php';
        mysqli_report(MYSQLI_REPORT_OFF);

        $this->conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['database']
        );

        if ($this->conn->connect_error) {
            error_log('Koneksi database gagal: ' . $this->conn->connect_error);
            throw new RuntimeException('Koneksi database gagal. Periksa config/database.php.');
        }

        $this->conn->set_charset($config['charset'] ?? 'utf8mb4');
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function prepare($sql)
    {
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) {
            error_log('Prepare statement gagal: ' . $this->conn->error);
            throw new RuntimeException('Query database tidak dapat diproses.');
        }
        return $stmt;
    }

    public function fetchAll($sql)
    {
        $result = $this->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getConnection()
    {
        return $this->conn;
    }

    public function lastError()
    {
        return $this->conn->error;
    }

    public function close()
    {
        if ($this->conn instanceof mysqli) {
            $this->conn->close();
        }
    }
}
