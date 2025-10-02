<?php
header('Content-Type: application/json'); // Set response type ke JSON

// Menghubungkan ke database
$servername = "localhost"; // atau "127.0.0.1"
$username = "root"; // Ganti dengan username database Anda
$password = ""; // Ganti dengan password database Anda
$dbname = "bina_jaya"; // Nama database Anda

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi ke database gagal"]);
    exit();
}

// Mengambil data JSON dari request
$data = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($data['email']) && isset($data['password'])) {
    $email = $data['email'];
    $password = $data['password'];

    // Cek apakah email dan password tidak kosong
    if (!empty($email) && !empty($password)) {
        // Mencegah SQL Injection
        $email = mysqli_real_escape_string($conn, $email);
        
        // Query untuk mengambil data user berdasarkan email
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Mengambil data user
            $user = $result->fetch_assoc();
            
            // Verifikasi password (asumsi password di-hash menggunakan password_hash)
            if (password_verify($password, $user['password'])) {
                // Login berhasil
                echo json_encode(["status" => "success", "message" => "Login berhasil", "user_id" => $user['id']]);
            } else {
                // Password salah
                echo json_encode(["status" => "error", "message" => "Password salah"]);
            }
        } else {
            // Email tidak ditemukan
            echo json_encode(["status" => "error", "message" => "Email tidak ditemukan"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Email dan password harus diisi"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Metode request tidak valid atau data tidak lengkap"]);
}

$conn->close(); // Menutup koneksi
?>
