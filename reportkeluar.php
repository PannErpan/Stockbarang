<?php
require('fpdf/fpdf.php');
require('function.php');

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
        $this->Cell(0, 10, 'Laporan Rekapitulasi Data Barang Keluar', 0, 1, 'C');
        $this->SetFont('Arial', '', 8);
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

$pdf = new PDF('L', 'mm', 'A4'); // Landscape
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 9);

// Header kolom
$pdf->SetFillColor(200, 220, 255);
$pdf->SetX(10);
$pdf->Cell(30, 7, 'Tanggal', 1, 0, 'C', true);
$pdf->Cell(40, 7, 'Penerima', 1, 0, 'C', true);
$pdf->Cell(60, 7, 'Nama Barang', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Jumlah', 1, 0, 'C', true);
$pdf->Cell(40, 7, 'Satuan', 1, 0, 'C', true);
$pdf->Cell(40, 7, 'Divisi', 1, 0, 'C', true);
$pdf->Cell(43, 7, 'Approve By', 1, 1, 'C', true);

$query = "
    SELECT 
        k.tanggal_keluar, 
        s.namabarang, 
        s.satuan, 
        k.qty, 
        k.penerima, 
        k.pekerja,
        l.divisi
    FROM keluar k
    JOIN stock s ON k.idbarang = s.idbarang
    JOIN request_barang rb ON k.id_request = rb.id_request
    JOIN user l ON rb.iduser = l.iduser
";
$result = mysqli_query($con, $query);

$pdf->SetFont('Arial', '', 10);
if (!$result) {
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 10, 'Tidak dapat mengambil data dari database.', 1, 1, 'C');
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->SetX(10);
        $pdf->Cell(30, 7, date('d-m-Y', strtotime($row['tanggal_keluar'])), 1, 0, 'C');
        $pdf->Cell(40, 7, $row['penerima'], 1, 0, 'C');
        $pdf->Cell(60, 7, $row['namabarang'], 1, 0, 'C');
        $pdf->Cell(25, 7, $row['qty'], 1, 0, 'C');
        $pdf->Cell(40, 7, $row['satuan'], 1, 0, 'C');
        $pdf->Cell(40, 7, $row['divisi'], 1, 0, 'C');

        $approveBy = !empty($row['pekerja']) ? $row['pekerja'] : '-';
        $pdf->Cell(43, 7, $approveBy, 1, 1, 'C');
    }
}

$pdf->AddFooterSignature();
$pdf->Output('I', 'Laporan_Barang_Keluar.pdf');
?>
