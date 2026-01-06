<?php
session_start();

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: /uaswebsite/index.php?pesan=belum_login");
    exit;
}
