<?php

require '../config/koneksi.php';



// CREATE: Beli Produk (Konsumen)

function beliProduk($id_pembeli, $id_produk, $jumlah) {

    global $pdo;

    

    $stmt = $pdo->prepare("SELECT harga_sekarang, stok FROM produk WHERE id_produk = ?");

    $stmt->execute([$id_produk]);

    $produk = $stmt->fetch();



    if ($produk && $produk['stok'] >= $jumlah) {

        $total_harga = $produk['harga_sekarang'] * $jumlah;



        $insert = $pdo->prepare("INSERT INTO pembelian (id_pembeli, id_produk, jumlah, total_harga) VALUES (?, ?, ?, ?)");

        $insert->execute([$id_pembeli, $id_produk, $jumlah, $total_harga]);



        $updateStok = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id_produk = ?");

        return $updateStok->execute([$jumlah, $id_produk]);

    }

    return false;

}



// UPDATE & CREATE: Konfirmasi ke Petani & Set Lokasi Pengambilan (Produsen)

function konfirmasiPesanan($id_pembelian, $alamat_pengambilan, $lat, $lng, $catatan) {

    global $pdo;

    

    $update = $pdo->prepare("UPDATE pembelian SET status_pembelian = 'Dikonfirmasi' WHERE id_pembelian = ?");

    $update->execute([$id_pembelian]);



    $insert = $pdo->prepare("INSERT INTO pengambilan_barang (id_pembelian, alamat_pengambilan, latitude_pengambilan, longitude_pengambilan, catatan_pengambilan) 

                             VALUES (?, ?, ?, ?, ?)");

    return $insert->execute([$id_pembelian, $alamat_pengambilan, $lat, $lng, $catatan]);

}

?>

