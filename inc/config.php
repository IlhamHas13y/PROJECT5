<?php

// Laporan error
error_reporting(E_ALL);

// Mulai sesi
session_start();

// --- BAGIAN INI YANG DIUBAH UNTUK LARAGON & PROJECT5 ---
define("URL", "http://project5.test:90");
define("AST", URL . "/layouts/assets");

// Path root
define("ROOT", dirname(__DIR__) . DIRECTORY_SEPARATOR);

// Autoload
require_once ROOT. "vendor/autoload.php";

// Whoops (Error handling)
$whoops = new \Whoops\Run;
$whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler);
$whoops->register();