<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include 'db.php';
$data = $conn->query("SELECT * FROM hewan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Hewan - MYZOO</title>
    <style>
        body { font-family: Arial; background: #fff; color: #000; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background: #ddd; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <h2>🦁 Laporan Data Hewan - MYZOO</h2>
    <table>
        <tr>
            <th>Kode</th><th>Nama</th><th>Spesies</th><th>Jenis</th><th>Umur</th><th>Kandang</th>
        </tr>
        <?php while ($row = $data->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['kode_hewan'] ?></td>
            <td><?= $row['nama_hewan'] ?></td>
            <td><?= $row['spesies'] ?></td>
            <td><?= $row['jenis_hewan'] ?></td>
            <td><?= $row['umur'] ?> th</td>
            <td><?= $row['no_kandang'] ?></td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <div class="no-print" style="text-align:center;">
        <button onclick="window.print()">🖨️ Cetak</button>
        <a href="hewan.php">⬅️ Kembali</a>
    </div>
</body>
</html>
