<?php
require('fpdf/fpdf.php'); // Library FPDF
require('function.php');  // Koneksi database

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('image/gdmi.png', 10, 10, 30);
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'PT GRAND DINAMIKA MFG', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Jl. Kalimalang Hegarmukti Blok Tegal Danas, Desa Hegarmukti,', 0, 1, 'C');
        $this->Cell(0, 5, 'RT.001/RW.001, Kec. Cikarang Pusat, Kabupaten Bekasi 17530 - INDONESIA', 0, 1, 'C');
        $this->Ln(3);
        $this->Cell(0, 0, '', 'T', 1, 'C');
        $this->Ln(8);

        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Laporan Rekapitulasi Transaksi Data Stock Barang', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Ln(5);

        // Header tabel di setiap halaman
        $this->SetFont('Arial', 'B', 12);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(20, 10, 'No', 1, 0, 'C', true);
        $this->Cell(80, 10, 'Nama Barang', 1, 0, 'C', true);
        $this->Cell(100, 10, 'Deskripsi', 1, 0, 'C', true);
        $this->Cell(30, 10, 'Stock', 1, 0, 'C', true);
        $this->Cell(45, 10, 'Satuan', 1, 1, 'C', true);
    }

    function Footer()
    {
        $this->SetY(-10); 
        $this->SetFont('Arial', 'I', 8); 
        $this->Cell(0, 0, '', 'T', 1, 'C'); 
        $this->Cell(0, 5, 'Warheouse Division', 0, 0, 'L'); 
        $this->Cell(0, 5, 'Halaman ' . $this->PageNo(), 0, 0, 'R'); 
    }

    function AddFooterSignature()
    {
        $this->Ln(10);
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Cikarang, ' . date('d-m-Y'), 0, 1, 'R');
        $this->Cell(0, 5, 'Leader Warehouse', 0, 1, 'R');
        $this->Ln(15);
        $this->Cell(0, 5, '(                            )', 0, 1, 'R');
    }
}

// Buat PDF dengan orientasi landscape
$pdf = new PDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// Query ambil data
$query = "SELECT idbarang, namabarang, deskripsi, stock, satuan FROM stock";
$result = mysqli_query($con, $query);

if (!$result) {
    $pdf->SetFont('Arial', 'I', 12);
    $pdf->Cell(0, 10, 'Tidak dapat mengambil data dari database.', 1, 1, 'C');
} else {
    $counter = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->Cell(20, 10, $counter++, 1, 0, 'C');
        $pdf->Cell(80, 10, $row['namabarang'], 1, 0, 'C');
        $pdf->Cell(100, 10, $row['deskripsi'], 1, 0, 'C');
        $pdf->Cell(30, 10, $row['stock'], 1, 0, 'C');
        $pdf->Cell(45, 10, $row['satuan'], 1, 1, 'C');
    }
}

$pdf->AddFooterSignature();
$pdf->Output('I', 'Laporan_Stock.pdf');
?>
