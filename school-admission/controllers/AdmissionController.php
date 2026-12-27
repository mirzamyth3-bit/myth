<?php
class AdmissionController
{
    private $admission;

    public function __construct($conn) {
        $this->admission = new Admission($conn);
    }

    public function apply() {
        view("apply");
    }

    // AJAX
    public function save() {
        $name     = trim($_POST["name"] ?? "");
        $dob      = $_POST["dob"] ?? "";
        $class    = (int)($_POST["class"] ?? 0);
        $guardian = trim($_POST["guardian"] ?? "");
        $phone    = trim($_POST["phone"] ?? "");
        $address  = trim($_POST["address"] ?? "");

        if ($name == "" || $dob == "" || $class < 1 || $class > 10 || $guardian == "" || $phone == "" || $address == "") {
            die("Please fill in all fields correctly.");
        }

        $id = $this->admission->create($name, $dob, $class, $guardian, $phone, $address);
        $_SESSION["my_id"] = $id;                              // session
        setcookie("last_id", $id, time() + 86400 * 30, "/");   // cookie (30 days)

        echo "Submitted! Your application ID is <b>$id</b>. <a href='index.php?page=slip'>Download slip</a>";
    }

    public function track() {
        view("track", ["lastId" => (int)($_COOKIE["last_id"] ?? 0)]);
    }

    public function check() {
        $id  = (int)($_POST["id"] ?? 0);
        $row = $this->admission->findByIdAndDob($id, $_POST["dob"] ?? "");
        if (!$row) {
            die("No application found.");
        }
        $_SESSION["my_id"] = $id;
        echo e($row["name"]) . ": <b>" . e($row["status"]) . "</b> <a href='index.php?page=slip'>Download slip</a>";
    }

    public function slip() {
        $row = $this->admission->find((int)($_SESSION["my_id"] ?? 0));
        if (!$row) {
            header("Location: index.php?page=track");
            exit;
        }
        view("slip", ["row" => $row]);
    }
}
