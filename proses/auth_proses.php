<?php

session_start();

require '../config/koneksi.php';



// PROSES DAFTAR AKUN

if (isset($_POST['daftar'])) {

    $nama     = $_POST['nama_lengkap'];

    $email    = $_POST['email'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $peran    = $_POST['peran']; // 'Produsen' atau 'Konsumen'



    try {

        $pdo->beginTransaction();



        $stmt = $pdo->prepare("INSERT INTO pengguna (nama_lengkap, email, password, peran) VALUES (?, ?, ?, ?)");

        $stmt->execute([$nama, $email, $password, $peran]);

        $id_pengguna = $pdo->lastInsertId();



        $stmtProfil = $pdo->prepare("INSERT INTO profil (id_pengguna) VALUES (?)");

        $stmtProfil->execute([$id_pengguna]);



        $pdo->commit();

        header("Location: ../login.php?pesan=daftar_berhasil");

        exit;

    } catch (Exception $e) {

        $pdo->rollBack();

        die("Gagal daftar: " . $e->getMessage());

    }

}



// PROSES LOGIN & REDIRECT SESUAI PERAN

if (isset($_POST['login'])) {

    $email    = $_POST['email'];

    $password = $_POST['password'];



    $stmt = $pdo->prepare("SELECT * FROM pengguna WHERE email = ? AND status_aktif = 1");

    $stmt->execute([$email]);

    $user = $stmt->fetch();



    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['id_pengguna']  = $user['id_pengguna'];

        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

        $_SESSION['peran']        = $user['peran'];



        if ($user['peran'] === 'Admin') {

            header("Location: ../dashboard_admin.php");

        } elseif ($user['peran'] === 'Produsen') {

            header("Location: ../dashboard_produsen.php");

        } else {

            header("Location: ../dashboard_konsumen.php");

        }

        exit;

    } else {

        header("Location: ../login.php?pesan=gagal");

        exit;

    }

}

?>

