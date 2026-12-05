<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);

$connection = mysqli_connect(
    "sql109.infinityfree.com",
    "if0_43595313",
    "tJ56A1TbnlA",
    "if0_43595313_online_retail_store"
);

if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($connection, "utf8mb4");