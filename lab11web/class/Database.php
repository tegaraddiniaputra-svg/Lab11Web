<?php
class Database
{
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $conn;

    public function __construct()
    {
        $this->getConfig();
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name);
        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    private function getConfig()
    {
        include __DIR__ . "/../config.php";
        $this->host     = $config["host"];
        $this->user     = $config["username"];
        $this->password = $config["password"];
        $this->db_name  = $config["db_name"];
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllBarang()
    {
        $result = $this->conn->query("SELECT * FROM data_barang ORDER BY id_barang DESC");
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $row;
    }

    public function insertBarang($data)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "sssddi",
            $data["kategori"],
            $data["nama"],
            $data["gambar"],
            $data["harga_beli"],
            $data["harga_jual"],
            $data["stok"]
        );
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateBarang($id, $data)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang SET kategori = ?, nama = ?, gambar = ?, harga_beli = ?, harga_jual = ?, stok = ? WHERE id_barang = ?"
        );
        $stmt->bind_param(
            "sssddii",
            $data["kategori"],
            $data["nama"],
            $data["gambar"],
            $data["harga_beli"],
            $data["harga_jual"],
            $data["stok"],
            $id
        );
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM data_barang WHERE id_barang = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare("SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res ? $res->fetch_assoc() : null;
        $stmt->close();
        return $user;
    }

    public function registerUser($nama, $email, $passwordHash, $role = "user")
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id ASC");
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }

    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
