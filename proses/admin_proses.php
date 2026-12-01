<?php

require '../config/koneksi.php';



// --- BAGIAN AKUN PENGGUNA ---



function daftarAkun($nama, $email, $password, $peran = 'Konsumen') {

    global $pdo;

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO pengguna (nama_lengkap, email, password, peran) VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$nama, $email, $hash, $peran]);

}



function getSemuaAkun() {

    global $pdo;

    $stmt = $pdo->query("SELECT id_pengguna, nama_lengkap, email, peran, status_aktif, tanggal_daftar FROM pengguna");

    return $stmt->fetchAll();

}



function updateStatusAkun($id_pengguna, $peran, $status_aktif) {

    global $pdo;

    $sql = "UPDATE pengguna SET peran = ?, status_aktif = ? WHERE id_pengguna = ?";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$peran, $status_aktif, $id_pengguna]);

}



function hapusAkun($id_pengguna) {

    global $pdo;

    $stmt = $pdo->prepare("DELETE FROM pengguna WHERE id_pengguna = ?");

    return $stmt->execute([$id_pengguna]);

}



// --- BAGIAN KOMODITAS ---



function tambahKomoditas($nama_komoditas, $deskripsi, $id_admin) {

    global $pdo;

    $sql = "INSERT INTO komoditas (nama_komoditas, deskripsi_komoditas, ditambahkan_oleh) VALUES (?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$nama_komoditas, $deskripsi, $id_admin]);

}



function getKomoditas() {

    global $pdo;

    return $pdo->query("SELECT * FROM komoditas")->fetchAll();

}



function hapusKomoditas($id_komoditas) {

    global $pdo;

    $stmt = $pdo->prepare("DELETE FROM komoditas WHERE id_komoditas = ?");

    return $stmt->execute([$id_komoditas]);

}

?>

