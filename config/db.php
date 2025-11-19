<?php
// config/db.php

// Detect environment: localhost for development, InfinityFree for production
if ($_SERVER['HTTP_HOST'] === 'localhost' || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false) {
  // Local development
  $host     = "localhost";
  $username = "root";
  $password = ""; // ganti kalau MySQL lokal pakai password
  $database = "gui_imk";
} else {
  // InfinityFree production
  $host     = "sql200.infinityfree.com";
  $username = "if0_40451645";
  $password = "m4Qr8qPZRV";
  $database = "if0_40451645_imk";
}

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
  // In production, don't show detailed error messages
  error_log("Database connection failed: " . $conn->connect_error);
  die("Koneksi database gagal. Silakan coba lagi nanti.");
}

$conn->set_charset("utf8mb4");

// Set timezone for consistency
date_default_timezone_set('Asia/Jakarta');
