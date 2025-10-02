<?php
// Menghubungkan ke database (pastikan sudah membuat database dan tabel users)
$servername = "localhost"; // atau "127.0.0.1"
$username = "root"; // Ganti dengan username database Anda
$password = ""; // Ganti dengan password database Anda
$dbname = "bina_jaya"; // Nama database Anda

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Memeriksa apakah form telah di-submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Memeriksa apakah semua field telah diisi
    if (!empty($nama) && !empty($email) && !empty($password)) {
        // Mencegah SQL Injection
        $nama = mysqli_real_escape_string($conn, $nama);
        $email = mysqli_real_escape_string($conn, $email);
        $password = mysqli_real_escape_string($conn, $password);
        
        // Enkripsi password sebelum disimpan ke database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Memeriksa apakah email sudah digunakan
        $checkEmail = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($checkEmail);

        if ($result->num_rows > 0) {
            // Jika email sudah digunakan
            echo "Email sudah terdaftar. Silakan gunakan email lain atau login.";
        } else {
            // Menyimpan data pengguna baru
            $sql = "INSERT INTO users (nama, email, password) VALUES ('$nama', '$email', '$hashed_password')";
            
            if ($conn->query($sql) === TRUE) {
                header("location:index.php?pesan=sukses");
                // Anda bisa mengarahkan pengguna ke halaman login setelah sukses
                // header("Location: login.php");
            } else {
                echo "Terjadi kesalahan: " . $conn->error;
            }
        }
    } else {
        echo "Semua field harus diisi!";
    }
}

$conn->close(); // Menutup koneksi
?>
