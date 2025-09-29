<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Program Diskon Toko Pakaian</title>
</head>
<body>
  <h2>Program Diskon Ulang Tahun Toko Pakaian</h2>

  <!-- Form Input -->
  <form method="post">
    Masukkan Total Belanjaan (Rp): 
    <input type="number" name="total_belanja" required>
    <input type="submit" name="hitung" value="Hitung">
  </form>
  <hr>

<?php
// Jika tombol Hitung ditekan
if (isset($_POST['hitung'])) {
    $total_belanja = $_POST['total_belanja'];

    // Tentukan diskon dan voucher
    if ($total_belanja > 300000) {
        $diskon_persen = 20;
        $diskon = $total_belanja * 0.20;
        $voucher = 50000;
    } else {
        $diskon_persen = 15;
        $diskon = $total_belanja * 0.15;
        $voucher = 0;
    }

    // Hitung total pembayaran
    $total_pembayaran = $total_belanja - $diskon;

    // Tampilkan hasil
    echo "<h3>Hasil Perhitungan</h3>";
    echo "Total Belanjaan : Rp " . number_format($total_belanja,0,",",".") . "<br>";
    echo "Diskon ($diskon_persen%) : Rp " . number_format($diskon,0,",",".") . "<br>";
    echo "<strong>Total Pembayaran : Rp " . number_format($total_pembayaran,0,",",".") . "</strong><br>";

    if ($voucher > 0) {
        echo "Voucher Belanja Didapatkan : Rp " . number_format($voucher,0,",",".") . "<br>";
    } else {
        echo "Voucher Belanja Didapatkan : Tidak ada<br>";
    }

    // Cara perhitungan
    echo "<br><em>Cara Perhitungan:</em><br>";
    echo "Diskon = Total Belanja x $diskon_persen%<br>";
    echo "Total Pembayaran = Total Belanja - Diskon<br>";
    echo "Voucher (jika > Rp300.000) = Rp50.000 (untuk belanja berikutnya)<br>";
}
?>
</body>
</html>
