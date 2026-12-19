<?php

declare(strict_types=1);

session_start();

function redirectDenganPesan(string $pesan, string $tujuan): never
{
    $pesanJson = json_encode($pesan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    $tujuanJson = json_encode($tujuan, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

    echo "<script>alert($pesanJson); window.location.href = $tujuanJson;</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = trim($_POST['loginEmail'] ?? '');
$password = (string) ($_POST['loginPassword'] ?? '');

if ($email === '' || $password === '') {
    redirectDenganPesan('Email dan password wajib diisi.', 'index.php');
}

require_once __DIR__ . '/koneksi.php';

try {
    $stmt = $koneksi->prepare(
        'SELECT id, nama_lengkap, email, password
        FROM tb_user
        WHERE email = :email
        LIMIT 1'
    );

    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        redirectDenganPesan('Email atau password salah.', 'index.php');
    }

    $passwordTersimpan = (string) $user['password'];
    $passwordValid = password_verify($password, $passwordTersimpan);

    // Kompatibilitas untuk akun lama yang password-nya masih berupa teks biasa.
    if (!$passwordValid && hash_equals($passwordTersimpan, $password)) {
        $passwordValid = true;

        // Setelah login lama berhasil, ubah password menjadi hash.
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $update = $koneksi->prepare(
            'UPDATE tb_user SET password = :password WHERE id = :id'
        );

        $update->execute([
            'password' => $passwordHash,
            'id' => $user['id'],
        ]);
    }

    if (!$passwordValid) {
        redirectDenganPesan('Email atau password salah.', 'index.php');
    }

    session_regenerate_id(true);

    $_SESSION['id'] = $user['id'];
    $_SESSION['nama'] = $user['nama_lengkap'];
    $_SESSION['email'] = $user['email'];

    redirectDenganPesan('Berhasil login.', 'dashboard.php');

} catch (PDOException $e) {
    error_log('Login Supabase gagal: ' . $e->getMessage());
    redirectDenganPesan('Terjadi kesalahan saat login. Coba lagi.', 'index.php');
}

?>