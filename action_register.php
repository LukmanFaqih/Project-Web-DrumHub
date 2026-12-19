<?php

require_once __DIR__ . '/koneksi.php';

$nama      = trim($_POST['registerNama'] ?? '');
$email     = trim($_POST['registerEmail'] ?? '');
$password  = $_POST['registerPassword'] ?? '';
$tgl_lahir = $_POST['registerDate'] ?? '';
$telepon   = trim($_POST['registerTelp'] ?? '');
$alamat    = trim($_POST['registerAlamat'] ?? '');

function redirectRegister($pesan, $tujuan)
{
    $pesan = json_encode($pesan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    $tujuan = json_encode($tujuan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

    echo "<script>
        alert($pesan);
        window.location.href = $tujuan;
    </script>";
    exit;
}

// Validasi input
if (
    $nama === '' ||
    $email === '' ||
    $password === '' ||
    $tgl_lahir === '' ||
    $telepon === '' ||
    $alamat === ''
) {
    redirectRegister('Semua kolom wajib diisi.', 'register.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirectRegister('Format email tidak valid.', 'register.php');
}

try {

    // Cek email yang sudah terdaftar
    $cek = $koneksi->prepare(
        "SELECT id FROM tb_user WHERE email = :email"
    );

    $cek->execute([
        'email' => $email
    ]);

    if ($cek->fetch()) {
        redirectRegister('Email sudah terdaftar.', 'register.php');
    }

    // Hash password
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Simpan data pengguna
    $stmt = $koneksi->prepare(
        "INSERT INTO tb_user
        (nama_lengkap, email, password, tanggal_lahir, nomor_hp, alamat)
        VALUES
        (:nama, :email, :password, :tanggal_lahir, :nomor_hp, :alamat)"
    );

    $stmt->execute([
        'nama'          => $nama,
        'email'         => $email,
        'password'      => $passwordHash,
        'tanggal_lahir' => $tgl_lahir,
        'nomor_hp'      => $telepon,
        'alamat'        => $alamat
    ]);

    redirectRegister('Registrasi berhasil.', 'index.php');

} catch (PDOException $e) {

    error_log('Register Supabase gagal: ' . $e->getMessage());

    redirectRegister('Registrasi gagal. Silakan coba lagi.', 'register.php');
}
?>