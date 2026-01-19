<?php
header("Content-Type: application/json");

$headers = getallheaders();
$auth = $headers["Authorization"] ?? "";

if (!$auth) {
  echo json_encode(["error" => "Token kosong"]);
  exit;
}

$token = str_replace("Bearer ", "", $auth);
$parts = explode(".", $token);

if (count($parts) != 3) {
  echo json_encode(["error" => "Token invalid"]);
  exit;
}

list($h, $p, $s) = $parts;
$secret = "jwtsecret";

$verify = base64_encode(
  hash_hmac("sha256", "$h.$p", $secret, true)
);

if ($verify !== $s) {
  echo json_encode(["error" => "Signature salah"]);
  exit;
}

$data = json_decode(base64_decode($p), true);

if ($data["exp"] < time()) {
  echo json_encode(["error" => "Token expired"]);
  exit;
}

$GLOBALS["user"] = $data;

function onlyRole($roles = []) {
  if (!in_array($GLOBALS["user"]["role"], $roles)) {
    echo json_encode([
      "error" => "Akses ditolak",
      "role" => $GLOBALS["user"]["role"]
    ]);
    exit;
  }
}
