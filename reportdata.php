<?php
require('fpdf/fpdf.php'); // Masukin library FPDF
require('function.php');  // Masukin koneksi database

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('image/gdmi.png', 10, 10, 30);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'PT GRAND DINAMIKA MFG', 0, 1, 'C');
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 5, 'Jl. Kalimalang Hegarmukti Blok Tegal Danas, Desa Hegarmukti,', 0, 1, 'C');
        $this->Cell(0, 5, 'RT.001/RW.001, Kec. Cikarang Pusat, Kabupaten Bekasi 17530 - INDONESIA', 0, 1, 'C');
        $this->Ln(3);
        $this->Cell(0, 0, '', 'T', 1, 'C');
        $this->Ln(8);

        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Laporan Rekapitulasi Data Pengguna', 0, 1, 'C');
        $this->SetFont('Arial', '', 8);
        $this->Ln(5);
    }

    function Footer()
    {
        $this->SetY(-10);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 0, '', 'T', 1, 'C');
        $this->Cell(0, 5, 'Warehouse Division', 0, 0, 'L');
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

$pdf = new PDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 9);

$tabelWidth = 240; // Lebar tabel setelah menghapus kolom 'Role'
$posX = ($pdf->GetPageWidth() - $tabelWidth) / 2; // Mengatur posisi X untuk menengah

// Header tabel tanpa kolom "Role"
$pdf->SetFillColor(200, 220, 255);
$pdf->SetX($posX);
$pdf->Cell(30, 7, 'ID', 1, 0, 'C', true);
$pdf->Cell(60, 7, 'Username', 1, 0, 'C', true);
$pdf->Cell(60, 7, 'Divisi', 1, 0, 'C', true);
$pdf->Cell(90, 7, 'Email', 1, 1, 'C', true);

// Ambil data user dari database
$query = "SELECT iduser, username, email, divisi FROM user"; // Menghapus kolom role dari query
$result = mysqli_query($con, $query);

$pdf->SetFont('Arial', '', 10);
if (!$result) {
    $pdf->SetX($posX);
    $pdf->Cell(0, 10, 'Tidak dapat mengambil data dari database.', 1, 1, 'C');
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->SetX($posX);
        $pdf->Cell(30, 10, $row['iduser'], 1, 0, 'C'); // ID user di tengah
        $pdf->Cell(60, 10, $row['username'], 1, 0, 'C'); // Username di tengah
        $pdf->Cell(60, 10, $row['divisi'], 1, 0, 'C');  // Divisi di tengah
        $pdf->Cell(90, 10, $row['email'], 1, 1, 'C');   // Email di tengah
    }
}

$pdf->AddFooterSignature();
$pdf->Output('I', 'Laporan_Data_Pengguna_Landscape.pdf');
?>
