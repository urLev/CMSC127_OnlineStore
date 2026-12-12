<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_OFF);


$connection = mysqli_connect(
    "localhost",
    "root",
    "",
    "online_retail_store"
);


if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}


mysqli_set_charset($connection, "utf8mb4");
