<?php
class Admission
{
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    private function run($sql, $types = "", ...$values) {
        $stmt = mysqli_prepare($this->conn, $sql);
        if ($types != "") {
            mysqli_stmt_bind_param($stmt, $types, ...$values);
        }
        mysqli_stmt_execute($stmt);
        return $stmt;
    }

    public function create($name, $dob, $class, $guardian, $phone, $address) {
        $this->run("INSERT INTO admission (name, dob, class, guardian, phone, address) VALUES (?,?,?,?,?,?)",
            "ssisss", $name, $dob, $class, $guardian, $phone, $address);
        return mysqli_insert_id($this->conn);
    }

    public function find($id) {
        $stmt = $this->run("SELECT * FROM admission WHERE id = ?", "i", $id);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function findByIdAndDob($id, $dob) {
        $stmt = $this->run("SELECT * FROM admission WHERE id = ? AND dob = ?", "is", $id, $dob);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function all() {
        $stmt = $this->run("SELECT * FROM admission ORDER BY id DESC");
        return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    }

    public function updateStatus($id, $status) {
        $this->run("UPDATE admission SET status = ? WHERE id = ?", "si", $status, $id);
    }
}
