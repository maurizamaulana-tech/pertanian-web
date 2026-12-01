<?php

session_start();

require '../config/koneksi.php';



// CREATE: Tambah Produk Baru (Produsen)

function tambahProduk($id_penjual, $id_komoditas, $nama_produk, $deskripsi, $stok, $harga, $foto) {

    global $pdo;

    $sql = "INSERT INTO produk (id_penjual, id_komoditas, nama_produk, deskripsi_produk, stok, harga_sekarang, foto_produk) 

            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$id_penjual, $id_komoditas, $nama_produk, $deskripsi, $stok, $harga, $foto]);

}



// READ: Cari Produk (Konsumen: berdasarkan komoditas, lokasi, atau penjual)

function cariProduk($keyword = '', $filter = 'semua') {

    global $pdo;

    $sql = "SELECT p.*, k.nama_komoditas, u.nama_lengkap AS nama_penjual, pr.alamat AS lokasi 

            FROM produk p

            JOIN komoditas k ON p.id_komoditas = k.id_komoditas

            JOIN pengguna u ON p.id_penjual = u.id_pengguna

            LEFT JOIN profil pr ON u.id_pengguna = pr.id_pengguna

            WHERE 1=1";

    $params = [];



    if (!empty($keyword)) {

        if ($filter === 'komoditas') {

            $sql .= " AND k.nama_komoditas LIKE ?";

            $params[] = "%$keyword%";

        } elseif ($filter === 'lokasi') {

            $sql .= " AND pr.alamat LIKE ?";

            $params[] = "%$keyword%";

        } elseif ($filter === 'penjual') {

            $sql .= " AND u.nama_lengkap LIKE ?";

            $params[] = "%$keyword%";

        } else {

            $sql .= " AND (p.nama_produk LIKE ? OR k.nama_komoditas LIKE ?)";

            $params[] = "%$keyword%";

            $params[] = "%$keyword%";

        }

    }



    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetchAll();

}



// UPDATE: Tambah Stok (Produsen)

function tambahStokProduk($id_produk, $tambahan_stok) {

    global $pdo;

    $sql = "UPDATE produk SET stok = stok + ? WHERE id_produk = ?";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([$tambahan_stok, $id_produk]);

}



// UPDATE: Atur Harga & Catat Riwayat (Produsen / Admin)

function aturHargaProduk($id_produk, $harga_baru, $id_pengubah) {

    global $pdo;

    

    $stmt = $pdo->prepare("SELECT harga_sekarang, id_komoditas FROM produk WHERE id_produk = ?");

    $stmt->execute([$id_produk]);

    $produk = $stmt->fetch();



    if ($produk) {

        $update = $pdo->prepare("UPDATE produk SET harga_sekarang = ? WHERE id_produk = ?");

        $update->execute([$harga_baru, $id_produk]);



        $log = $pdo->prepare("INSERT INTO riwayat_harga (id_produk, id_komoditas, harga_lama, harga_baru, diubah_oleh) VALUES (?, ?, ?, ?, ?)");

        return $log->execute([$id_produk, $produk['id_komoditas'], $produk['harga_sekarang'], $harga_baru, $id_pengubah]);

    }

    return false;

}



// DELETE: Hapus Produk

function hapusProduk($id_produk) {

    global $pdo;

    $stmt = $pdo->prepare("DELETE FROM produk WHERE id_produk = ?");

    return $stmt->execute([$id_produk]);

}



// HANDLER FORM SUBMISSION TAMBAH PRODUK

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {

    if ($_POST['aksi'] === 'tambah_produk') {

        $id_penjual   = $_SESSION['id_pengguna'];

        $id_komoditas = $_POST['id_komoditas'];

        $nama_produk  = $_POST['nama_produk'];

        $deskripsi    = $_POST['deskripsi'];

        $stok         = $_POST['stok'];

        $harga        = $_POST['harga'];

        

        $foto = time() . "_" . $_FILES['foto']['name'];

        move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/" . $foto);



        if (tambahProduk($id_penjual, $id_komoditas, $nama_produk, $deskripsi, $stok, $harga, $foto)) {

            header("Location: ../dashboard_produsen.php?pesan=sukses");

            exit;

        }

    }

}

?>
