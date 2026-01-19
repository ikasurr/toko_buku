<?php
header("Content-Type: application/json");

require_once __DIR__ . "/middleware.php";

// ================= ROLE YANG BOLEH UPDATE =================
// admin & staff boleh edit
// customer boleh beli (stok saja)
onlyRole(["admin", "staff", "customer"]);

$file = __DIR__ . "/data_buku.json";

if (!file_exists($file)) {
    echo json_encode([
        "success" => false,
        "message" => "Data buku tidak ditemukan"
    ]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input["id"])) {
    echo json_encode([
        "success" => false,
        "message" => "ID wajib diisi"
    ]);
    exit;
}

$data = json_decode(file_get_contents($file), true);
$found = false;

foreach ($data as &$buku) {
    if ((int)$buku["id"] === (int)$input["id"]) {

        // ================= EDIT DATA =================
        if (isset($input["nama"])) {
            $buku["nama"] = $input["nama"];
        }

        if (isset($input["harga"])) {
            $buku["harga"] = (int)$input["harga"];
        }

        if (isset($input["stok"])) {
            if ($input["stok"] < 0) {
                echo json_encode([
                    "success" => false,
                    "message" => "Stok tidak boleh negatif"
                ]);
                exit;
            }
            $buku["stok"] = (int)$input["stok"];
        }

        $found = true;
        break;
    }
}

if (!$found) {
    echo json_encode([
        "success" => false,
        "message" => "Buku tidak ditemukan"
    ]);
    exit;
}

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

// ================= RESPONSE =================
echo json_encode([
    "success" => true,
    "message" => "Data buku berhasil diperbarui",
    "user" => [
        "username" => $GLOBALS["user"]["username"],
        "role" => $GLOBALS["user"]["role"]
    ]
]);