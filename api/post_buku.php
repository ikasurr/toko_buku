<?php
header("Content-Type: application/json");

require_once __DIR__ . "/middleware.php";

// ================= HANYA ADMIN =================
onlyRole(["admin"]);

$file = __DIR__ . "/data_buku.json";

// ================= PASTIKAN FILE ADA =================
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$data = json_decode(file_get_contents($file), true);
if (!is_array($data)) {
    $data = [];
}

// ================= AMBIL INPUT =================
$input = json_decode(file_get_contents("php://input"), true);

if (
    empty($input["nama"]) ||
    !isset($input["harga"]) ||
    !isset($input["stok"])
) {
    echo json_encode([
        "success" => false,
        "message" => "Data tidak lengkap"
    ]);
    exit;
}

// ================= VALIDASI =================
if ($input["harga"] < 0 || $input["stok"] < 0) {
    echo json_encode([
        "success" => false,
        "message" => "Harga dan stok tidak boleh negatif"
    ]);
    exit;
}

// ================= SIMPAN DATA =================
$data[] = [
    "id"    => time(), // cukup untuk project belajar
    "nama"  => $input["nama"],
    "harga" => (int)$input["harga"],
    "stok"  => (int)$input["stok"]
];

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

// ================= RESPONSE =================
echo json_encode([
    "success" => true,
    "message" => "Buku berhasil disimpan",
    "user" => [
        "username" => $GLOBALS["user"]["username"],
        "role" => $GLOBALS["user"]["role"]
    ]
]);