<?php
require('fpdf/fpdf.php');
require('function.php');

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('image/gdmi.png', 10, 6, 30);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'PT GRAND DINAMIKA MFG', 0, 1, 'C');
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 5, 'Jl. Kalimalang Hegarmukti Blok Tegal Danas, Desa Hegarmukti,', 0, 1, 'C');
        $this->Cell(0, 5, 'RT.001/RW.001, Kec. Cikarang Pusat, Kabupaten Bekasi 17530 - INDONESIA', 0, 1, 'C');
        $this->Ln(3);
        $this->Cell(0, 0, '', 'T', 1, 'C');
        $this->Ln(8);

        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Laporan Rekapitulasi  Data Permintaan Barang', 0, 1, 'C');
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

// Header tabel
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(35, 7, 'Tanggal', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'ID Request', 1, 0, 'C', true);
$pdf->Cell(35, 7, 'Perequest', 1, 0, 'C', true);
$pdf->Cell(35, 7, 'Divisi', 1, 0, 'C', true);
$pdf->Cell(20, 7, 'Jumlah', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Satuan', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Status', 1, 0, 'C', true);
$pdf->Cell(78, 7, 'Keterangan', 1, 1, 'C', true);

// Ambil data dari DB (dengan divisi)
$query = "SELECT rb.tanggal_request, rb.id_request, u.username, u.divisi, rb.qty, s.satuan, rb.status, rb.keterangan 
          FROM request_barang rb
          JOIN user u ON rb.iduser = u.iduser
          JOIN stock s ON rb.idbarang = s.idbarang";
$result = mysqli_query($con, $query);

$pdf->SetFont('Arial', '', 10);
if (!$result) {
    $pdf->Cell(0, 10, 'Gagal mengambil data.', 1, 1, 'C');
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $tanggal = $row['tanggal_request'] ?: '-';
        $id_request = $row['id_request'] ?: '-';
        $username = $row['username'] ?: '-';
        $divisi = $row['divisi'] ?: '-';
        $qty = $row['qty'] ?: '-';
        $satuan = $row['satuan'] ?: '-';
        $status = $row['status'] ? ucfirst($row['status']) : '-';
        $keterangan = $row['keterangan'] ?: '-';

        $pdf->Cell(35, 8, $tanggal, 1, 0, 'C');
        $pdf->Cell(25, 8, $id_request, 1, 0, 'C');
        $pdf->Cell(35, 8, $username, 1, 0, 'C');
        $pdf->Cell(35, 8, $divisi, 1, 0, 'C');
        $pdf->Cell(20, 8, $qty, 1, 0, 'C');
        $pdf->Cell(25, 8, $satuan, 1, 0, 'C');
        $pdf->Cell(25, 8, $status, 1, 0, 'C');
        $pdf->Cell(78, 8, $keterangan, 1, 1, 'C');
    }
}

$pdf->AddFooterSignature();
$pdf->Output('I', 'Laporan_Permintaan_Barang_Landscape_Divisi.pdf');
?>
