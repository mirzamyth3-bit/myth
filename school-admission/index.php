<?php
session_start();
require "config/database.php";
require "models/Admission.php";
require "controllers/PageController.php";
require "controllers/AdmissionController.php";
require "controllers/AdminController.php";

function e($text) {
    return htmlspecialchars((string)$text);
}

function view($name, $data = []) {
    extract($data);
    require "views/header.php";
    require "views/$name.php";
}

$routes = [
    "home"    => ["PageController", "home"],
    "gallery" => ["PageController", "gallery"],
    "apply"   => ["AdmissionController", "apply"],
    "save"    => ["AdmissionController", "save"],
    "track"   => ["AdmissionController", "track"],
    "check"   => ["AdmissionController", "check"],
    "slip"    => ["AdmissionController", "slip"],
    "admin"   => ["AdminController", "index"],
    "logout"  => ["AdminController", "logout"],
];

$page = $_GET["page"] ?? "home";
if (!is_string($page) || !isset($routes[$page])) {
    http_response_code(404);
    die("Page not found");
}

[$class, $method] = $routes[$page];
(new $class($conn))->$method();
