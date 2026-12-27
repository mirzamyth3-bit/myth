<?php
class AdminController
{
    private $admission;

    public function __construct($conn) {
        $this->admission = new Admission($conn);
    }

    public function index() {
        $error = "";

        if (isset($_POST["password"])) {
            if ($_POST["password"] === "admin123") {
                session_regenerate_id(true);
                $_SESSION["admin"] = true;
            } else {
                $error = "Wrong password";
            }
        }

        if (!isset($_SESSION["admin"])) {
            view("login", ["error" => $error]);
            return;
        }

        if (isset($_POST["id"], $_POST["status"])) {
            $status = $_POST["status"] === "Approved" ? "Approved" : "Rejected";
            $this->admission->updateStatus((int)$_POST["id"], $status);
            header("Location: index.php?page=admin");
            exit;
        }

        view("admin", ["applications" => $this->admission->all()]);
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?page=admin");
        exit;
    }
}
