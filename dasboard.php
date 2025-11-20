<?php
session_start();

// Cek login
if (!isset($_SESSION['mandaheyhey-prog'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Penjualan</title>
    <style>
        body {
            margin: 0;
            background: #eef2f7;
            font-family: Arial;
        }

        .navbar {
            background: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #1a4fb5;
        }

        .role {
            font-size: 12px;
            margin-top: -3px;
            color: gray;
        }

        .logout-btn {
            background: white;
            border: 1px solid #ccc;
            padding: 8px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        .container {
            width: 70%;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        h2 {
            margin-top: 0;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 15px;
        }

        th, td {
            border: 1px solid #cfd7e3;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #f3f6fb;
        }

        .right {
            text-align: right;
            padding-right: 20px !important;
        }

        .total-row {
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="navbar">
    <div>
        <div class="brand">--POLGAN MART--</div>
        <div class="role">Sistem Penjualan Sederhana</div>
    </div>

    <div style="text-align:right;">
        Selamat datang, <b><?php echo $_SESSION['mandaheyhey-prog']; ?></b>!<br>
        <a href="logout.php"><button class="logout-btn">Logout</button></a>
    </div>
</div>


<!-- DASHBOARD -->
<div class="container">
    <h2>Daftar Pembelian</h2>
    <p style="text-align:center; color:gray; margin-top:-10px;">Daftar pembelian dibuat secara acak tiap kali halaman dimuat</p>

<?php
// Commit 5 – Data Barang
$kode_barang  = ["K001","K002","K003","K004","K005"];
$nama_barang  = ["Teh Pucuk","Sukro","Sprite","Chitose","Cimory"];
$harga_barang = [5000, 1000, 4000, 3000, 6000];

// Commit 6 – Generate Random Pembelian
$beli = [];
$jumlah = [];
$total = [];
$grandtotal = 0;

for ($i=0; $i < 4; $i++) {
    $index = rand(0,4);
    $beli[$i] = $index;
    $jumlah[$i] = rand(1,5);
}

// Tampilkan Tabel
echo "<table>
<tr>
    <th>Kode</th>
    <th>Nama Barang</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Total</th>
</tr>";

foreach ($beli as $i => $idx) {
    $sub = $harga_barang[$idx] * $jumlah[$i];
    $grandtotal += $sub;

    echo "<tr>
        <td>{$kode_barang[$idx]}</td>
        <td>{$nama_barang[$idx]}</td>
        <td>Rp ".number_format($harga_barang[$idx],0,',','.')."</td>
        <td>{$jumlah[$i]}</td>
        <td class='right'>Rp ".number_format($sub,0,',','.')."</td>
    </tr>";
}

echo "</table><br>";

// Commit 8 – Total Belanja
echo "<p class='right total-row'>Total Belanja : Rp ".number_format($grandtotal,0,',','.')."</p>";

// Commit 9 – Diskon
if ($grandtotal < 50000) {
    $diskon = 0.05;
} elseif ($grandtotal <= 100000) {
    $diskon = 0.10;
} else {
    $diskon = 0.15;
}

$potongan = $grandtotal * $diskon;
$totalbayar = $grandtotal - $potongan;

echo "<p class='right total-row'>Diskon : Rp ".number_format($potongan,0,',','.')." (".($diskon*100)."%)</p>";
echo "<p class='right total-row'>Total Bayar : Rp ".number_format($totalbayar,0,',','.')."</p>";
?>
</div>

</body>
</html>