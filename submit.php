<?php
// Set header agar browser membaca ini sebagai data JSON, bukan halaman HTML biasa
header('Content-Type: application/json');

// --- 1. ENDPOINT API ROOT (GET) ---
// Jika diakses langsung tanpa kirim form, tampilkan info server
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Kode ini untuk menyimpan ke file
        $data_ke_file = "[" . date("Y-m-d H:i:s") . "] Nama: $name | Email: $email | HP: $phone | Pesan: $message" . PHP_EOL;
        file_put_contents("laporan.txt", $data_ke_file, FILE_APPEND);
    echo json_encode([
        "status" => "online",
        "api_name" => "Surya Ningshi API",
        "server_time" => date("H:i:s"),
        "message" => "Silahkan kirim data melalui Form POST."
    ], JSON_PRETTY_PRINT);
    exit;
}

// --- 2. LOGIKA VALIDASI & PEMROSESAN (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data dan bersihkan (seperti logika kamu sebelumnya)
    $name    = htmlspecialchars(trim($_POST['nama'] ?? ''));
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $message = htmlspecialchars(trim($_POST['pesan'] ?? ''));

    $errors = [];

    // Validasi Nama: Tidak boleh kosong
    if (empty($name)) {
        $errors['nama'] = "Nama tidak boleh kosong.";
    }

    // Validasi Email: Harus ada @gmail atau @yahoo
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid.";
    } elseif (!preg_match('/@(gmail\.com|yahoo\.com)$/i', $email)) {
        $errors['email'] = "Email harus menggunakan domain @gmail.com atau @yahoo.com.";
    }

    // Validasi HP: Harus angka
    if (!ctype_digit($phone)) {
        $errors['phone'] = "Nomor HP harus berupa angka saja.";
    }

    // --- 3. OUTPUT HASIL ---
    if (!empty($errors)) {
        // Jika gagal validasi
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Validasi Gagal",
            "errors" => $errors
        ], JSON_PRETTY_PRINT);
    } else {
        // Jika berhasil (Menggantikan echo <h2> kamu)
        echo json_encode([
            "success" => true,
            "message" => "Terima kasih $name, data berhasil diterima!",
            "payload" => [
                "nama" => $name,
                "email" => $email,
                "phone" => $phone,
                "pesan" => $message
            ]
        ], JSON_PRETTY_PRINT);
    }
    exit;
}