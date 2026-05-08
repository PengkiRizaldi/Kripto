<?php
// Fungsi: Generate RSA Keys
function generate_rsa_keys() {
    // 1. Tentukan path file openssl.cnf di XAMPP (sesuaikan jika berbeda)
    $opensslConfig = 'C:/xampp/php/extras/ssl/openssl.cnf';

    $config = [
        "digest_alg" => "sha256",
        "private_key_bits" => 2048,
        "private_key_type" => OPENSSL_KEYTYPE_RSA,
        "config" => $opensslConfig,
    ];

    // 2. Generate Key
    $res = openssl_pkey_new($config);

    // 3. Cek apakah terjadi error
    if (!$res) {
        $errors = [];
        while ($msg = openssl_error_string()) {
            $errors[] = $msg;
        }
        return ['error' => 'Gagal generate: ' . implode(', ', $errors)];
    }
    
    // 4. Export Private Key
    openssl_pkey_export($res, $private_key, null, $config);
    
    // 5. Get Public Key
    $key_details = openssl_pkey_get_details($res);
    $public_key = $key_details["key"];

    return ['public' => $public_key, 'private' => $private_key];
}

// Fungsi: Tanda Tangani (Sign)
function sign_document($data, $private_key) {
    $signature = '';
    // Gunakan SHA-256 untuk hashing data
    $success = openssl_sign($data, $signature, $private_key, OPENSSL_ALGO_SHA256);
    
    if ($success) {
        return base64_encode($signature);
    }
    return false;
}

// Fungsi: Verify
function verify_document($dokumen, $signature_b64, $public_key_string) {
    // Format kunci agar valid untuk PHP
    $public_key = openssl_pkey_get_public($public_key_string);
    if (!$public_key) return "Error: Public Key tidak valid.";
    
    // Cairkan Tanda tangan ke biner
    $signature_biner = base64_decode($signature_b64, true);
    if (!$signature_biner) return "Error: Format Signature bukan Base64.";

    // Validasi keaslian
    $status = openssl_verify($dokumen, $signature_biner, $public_key, OPENSSL_ALGO_SHA256);
    
    return ($status === 1) ? "✅ SAH! Dokumen ASLI." : "❌ PALSU! Dokumen tidak cocok.";
}

$hasil = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Gunakan null coalescing '??' untuk mencegah error jika variabel kosong
    $aksi = $_POST['aksi'] ?? '';
    $dok = $_POST['dokumen'] ?? '';
    $sign = $_POST['signature'] ?? '';
    $kunci = $_POST['kunci'] ?? '';

    switch ($aksi) {
        case 'generate':
            $keys = generate_rsa_keys();
            // Jika ada error saat konfigurasi Laragon
            if(isset($keys['error'])) {
                $hasil = $keys['error'];
            } else {
                $hasil = "--- PRIVATE KEY ---\n" . $keys['private'] . 
                         "\n--- PUBLIC KEY ---\n" . $keys['public'];
            }
            break;
        case 'sign':
            $hasil = sign_document($dok, $kunci);
            break;
        case 'verify':
            $hasil = verify_document($dok, $sign, $kunci);
            break;
    }
}
?> 