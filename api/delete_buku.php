<?php
header("Content-Type: application/json");

require_once __DIR__ . "/middleware.php";

// ================= HANYA ADMIN =================
onlyRole(["admin"]);

$file = __DIR__ . "/data_buku.json";

// ================= CEK FILE =================
if (!file_exists($file)) {
    echo json_encode([
        "success" => false,
        "message" => "File data tidak ditemukan"
    ]);
    exit;
}

$data = json_decode(file_get_contents($file), true);
if (!is_array($data)) {
    $data = [];
}

// ================= AMBIL INPUT =================
$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input["id"])) {
    echo json_encode([
        "success" => false,
        "message" => "ID buku wajib dikirim"
    ]);
    exit;
}

$id = (string)$input["id"];
$found = false;

// ================= HAPUS DATA =================
$data = array_filter($data, function ($buku) use ($id, &$found) {
    if ((string)$buku["id"] === $id) {
        $found = true;
        return false;
    }
    return true;
});

if (!$found) {
    echo json_encode([
        "success" => false,
        "message" => "Buku tidak ditemukan"
    ]);
    exit;
}

// ================= SIMPAN =================
file_put_contents(
    $file,
    json_encode(array_values($data), JSON_PRETTY_PRINT)
);

// ================= RESPONSE =================
echo json_encode([
    "success" => true,
    "message" => "Buku berhasil dihapus",
    "user" => [
        "username" => $GLOBALS["user"]["username"],
        "role" => $GLOBALS["user"]["role"]
    ]
]);