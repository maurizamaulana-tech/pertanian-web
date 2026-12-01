<?php

session_start();

require '../config/koneksi.php';



$id_pengguna = $_SESSION['id_pengguna'];



// UPDATE PROFIL & LOKASI (Produsen & Konsumen)

if (isset($_POST['update_profil'])) {

    $alamat    = $_POST['alamat'];

    $deskripsi = $_POST['deskripsi'];

    $tanaman   = $_POST['jenis_tanaman_dijual'] ?? null;

    $lat       = $_POST['latitude'] ?? null;

    $lng       = $_POST['longitude'] ?? null;



    if (!empty($_FILES['foto_profil']['name'])) {

        $nama_file = time() . "_" . $_FILES['foto_profil']['name'];

        move_uploaded_file($_FILES['foto_profil']['tmp_name'], "../uploads/" . $nama_file);



        $sql = "UPDATE profil SET alamat=?, deskripsi=?, jenis_tanaman_dijual=?, latitude=?, longitude=?, foto_profil=? WHERE id_pengguna=?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$alamat, $deskripsi, $tanaman, $lat, $lng, $nama_file, $id_pengguna]);

    } else {

        $sql = "UPDATE profil SET alamat=?, deskripsi=?, jenis_tanaman_dijual=?, latitude=?, longitude=? WHERE id_pengguna=?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$alamat, $deskripsi, $tanaman, $lat, $lng, $id_pengguna]);

    }



    header("Location: " . $_SERVER['HTTP_REFERER'] . "?pesan=profil_updated");

    exit;

}



// TAMBAH INTEREST PRODUK (Konsumen)

if (isset($_POST['tambah_interest'])) {

    $id_komoditas = $_POST['id_komoditas'];

    $stmt = $pdo->prepare("INSERT IGNORE INTO interest_produk (id_pembeli, id_komoditas) VALUES (?, ?)");

    $stmt->execute([$id_pengguna, $id_komoditas]);



    header("Location: ../dashboard_konsumen.php?pesan=interest_ditambahkan");

    exit;

}

?>