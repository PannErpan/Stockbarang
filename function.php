<?php
session_start();

//membuat koneksi database 
$con = mysqli_connect("localhost","root","","stockbarang");

    //menambah barang baru
if (isset($_POST['addnewbarang'])) {
    $namabarang = $_POST['namabarang'];
    $deskripsi = $_POST['deskripsi'];
    $satuan = $_POST['satuan'];
    $stock = 0; // stok awal default 0

    $addtotable = mysqli_query($con, "INSERT INTO stock (namabarang, deskripsi, stock, satuan) VALUES('$namabarang', '$deskripsi', '$stock', '$satuan')");
    
    if ($addtotable) {
        header('location:index.php');
    } else {
        echo 'Gagal tambah barang: ' . mysqli_error($con);
    }
}


   // Menambah barang masuk
   
        if (isset($_POST['barangmasuk'])) {
            $barangnya = $_POST['barangnya'];
            $penerima = $_POST['penerima'];
            $qty = $_POST['qty'];
            $satuan = $_POST['satuan'];
            $suplier = $_POST['suplier'];

            $cekstocksekarang = mysqli_query($con, "SELECT * FROM stock WHERE idbarang='$barangnya'");
            $ambildatanya = mysqli_fetch_array($cekstocksekarang);

            $stocksekarang = $ambildatanya['stock'];
            $tambahkansisastock = $stocksekarang + $qty;

            $addtomasuk = mysqli_query($con, "INSERT INTO masuk (idbarang, keterangan, qty, suplier) VALUES ('$barangnya', '$penerima', '$qty', '$suplier')");
            $updatestockmasuk = mysqli_query($con, "UPDATE stock SET stock='$tambahkansisastock' WHERE idbarang='$barangnya'");

            if ($addtomasuk && $updatestockmasuk) {
                header('location:masuk.php');
            } else {
                echo 'Gagal';
                header('location:masuk.php');
            }
        }

        // Menambah barang keluar
   
        if (isset($_POST['addbarangkeluar'])) {
            $barangnya = $_POST['barangnya'];
            $penerima = $_POST['penerima'];
            $qty = $_POST['qty'];

            $cekstocksekarang = mysqli_query($con, "SELECT * FROM stock WHERE idbarang='$barangnya'");
            $ambildatanya = mysqli_fetch_array($cekstocksekarang);

            $stocksekarang = $ambildatanya['stock'];
            $tambahkansisastock = $stocksekarang - $qty;

            $addtokeluar = mysqli_query($con, "INSERT INTO keluar (idbarang, penerima, qty) VALUES ('$barangnya', '$penerima', '$qty')");
            $updatestockmasuk = mysqli_query($con, "UPDATE stock SET stock='$tambahkansisastock' WHERE idbarang='$barangnya'");

            if ($addtokeluar && $updatestockmasuk) {
                header('location:keluar.php');
            } else {
                echo 'Gagal';
                header('location:keluar.php');
            }
        }

?>