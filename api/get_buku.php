<?php
header("Content-Type: application/json");

require_once __DIR__ . "/middleware.php";

// ================= AMBIL DATA USER DARI MIDDLEWARE =================
$user = $GLOBALS["user"];

// ================= AMBIL DATA PRODUK =================
$file = __DIR__ . "/data_buku.json";

if (!file_exists($file)) {
    $produk = [];
} else {
    $produk = json_decode(file_get_contents($file), true);
}

// ================= RESPONSE =================
echo json_encode([
    "user" => [
        "username" => $user["username"],
        "role" => $user["role"],
        "exp" => $user["exp"]
    ],
    "produk" => $produk
]);