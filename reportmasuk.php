<?php
require('fpdf/fpdf.php');
require('function.php');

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
        $this->Cell(0, 10, 'Laporan Rekapitulasi Transaksi Data Barang Masuk', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Ln(5);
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

// Buat instance PDF
$pdf = new PDF('L', 'mm', 'A4'); // Landscape mode
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 11);

// Header tabel
$pdf->SetFillColor(200, 220, 255);
$pdf->SetX(10);
$pdf->Cell(35, 10, 'Tanggal', 1, 0, 'C', true);
$pdf->Cell(45, 10, 'Penerima', 1, 0, 'C', true);
$pdf->Cell(80, 10, 'Nama Barang', 1, 0, 'C', true);
$pdf->Cell(60, 10, 'Supplier', 1, 0, 'C', true);
$pdf->Cell(25, 10, 'Jumlah', 1, 0, 'C', true);
$pdf->Cell(31, 10, 'Satuan', 1, 1, 'C', true);

// Ambil data dari database
$query = "
    SELECT m.tanggal, s.namabarang, m.qty, s.satuan, m.keterangan AS penerima, m.suplier AS supplier
    FROM masuk m
    JOIN stock s ON m.idbarang = s.idbarang
";

$result = mysqli_query($con, $query);

$pdf->SetFont('Arial', '', 10);

if (!$result) {
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 10, 'Tidak dapat mengambil data dari database.', 1, 1, 'C');
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->SetX(10);
        $pdf->Cell(35, 10, date('d-m-Y', strtotime($row['tanggal'])), 1, 0, 'C');
        $pdf->Cell(45, 10, $row['penerima'], 1, 0, 'C');
        $pdf->Cell(80, 10, $row['namabarang'], 1, 0, 'C');
        $pdf->Cell(60, 10, $row['supplier'], 1, 0, 'C');
        $pdf->Cell(25, 10, $row['qty'], 1, 0, 'C');
        $pdf->Cell(31, 10, $row['satuan'], 1, 1, 'C');
    }
}

$pdf->AddFooterSignature();
$pdf->Output('I', 'Laporan_Barang_Masuk.pdf');
?>
