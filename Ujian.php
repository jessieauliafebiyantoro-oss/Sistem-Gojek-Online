<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sistem Ojek Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Sistem Ojek Online</h2>

<form method="post">

    <label>Nama Pelanggan</label><br>
    <input type="text" name="nama" required>
    <br><br>

    <label>No HP</label><br>
    <input type="number" name="noHp" required>
    <br><br>

    <label>Jarak Tempuh (km)</label><br>
    <input type="number" name="jarak" required>
    <br><br>

    <label>Jenis Layanan</label><br>
    <select name="layanan" required>
        <option value="">Pilih Layanan</option>
        <option value="GoRide">GoRide</option>
        <option value="GoCar">GoCar</option>
        <option value="GoCar XL">GoCar XL</option>
        <option value="GoFood">GoFood</option>
        <option value="GoSend">GoSend</option>
    </select>
    <br><br>

    <label>Kode Voucher</label><br>
    <input type="text" name="voucher" placeholder="Masukkan kode voucher">
    <br><br>

    <label>Metode Pembayaran</label><br>
    <select name="pembayaran" required>
        <option value="">Pilih Metode Pembayaran</option>
        <option value="EWallet">EWallet</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="Cash">Cash</option>
    </select>
    <br><br>

    <button type="submit">Hitung Biaya</button>

</form>

<hr>

<?php

class User {
    public $nama;
    private $noHp;

    public function __construct($nama, $noHp) {
        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    public function getNoHp() {
        return $this->noHp;
    }
}

class Pelanggan extends User {
    public $status;
    public $point;

    public function __construct($nama, $noHp, $status, $point = 0) {
        parent::__construct($nama, $noHp);
        $this->status = $status;
        $this->point = $point;
    }

    public function tambahPoint($jumlah) {
        $this->point += $jumlah;
    }
}

class Voucher {
    private $kodeVoucher;
    private $diskonPersen;

    public function __construct($kodeVoucher = "") {
        $this->kodeVoucher = strtoupper($kodeVoucher);

        switch ($this->kodeVoucher) {
            case "HEMAT10":
                $this->diskonPersen = 10;
                break;
            case "HEMAT20":
                $this->diskonPersen = 20;
                break;
            case "HEMAT30":
                $this->diskonPersen = 30;
                break;
            default:
                $this->diskonPersen = 0;
        }
    }

    public function hitungDiskon($subtotal) {
        return ($subtotal * $this->diskonPersen) / 100;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"]);
    $noHp = trim($_POST["noHp"]);
    $jarak = (int) $_POST["jarak"];
    $layanan = $_POST["layanan"];
    $kodeVoucher = $_POST["voucher"];
    $pembayaran = $_POST["pembayaran"];

   
    $error = "";

    if (empty($nama)) {
        $error = "Nama harus diisi!";
    }

    if (!is_numeric($noHp) || strlen($noHp) < 10) {
        $error = "Nomor HP minimal 10 digit!";
    }

    if ($jarak <= 0) {
        $error = "Jarak tidak boleh 0 atau kurang!";
    }

    if (!empty($error)) {
        echo "<p style='color:black; font-weight:bold;'>$error</p>";
    } else {

      
        switch ($layanan) {
            case "GoRide":
                $tarifKm = 2000;                                                                                  
                break;
            case "GoCar":
                $tarifKm = 3000;
                break;
            case "GoCar XL":
                $tarifKm = 4500;
                break;
            case "GoFood":
                $tarifKm = 2500;
                break;
            case "GoSend":
                $tarifKm = 1500;
                break;
            default:
                $tarifKm = 0;
        }

        $subtotal = $jarak * $tarifKm;

      
        if ($subtotal >= 50000) {
            $status = "Member";
            $diskonMember = $subtotal * 0.05;
        } else {
            $status = "Reguler";
            $diskonMember = 0;
        }

       
        $diskonVoucher = 0;
        if (!empty($kodeVoucher)) {
            $voucher = new Voucher($kodeVoucher);
            $diskonVoucher = $voucher->hitungDiskon($subtotal);
        }

       
        switch ($pembayaran) {
            case "EWallet":
                $admin = 1000;
                break;
            case "Transfer Bank":
                $admin = 2500;
                break;
            case "Cash":
                $admin = 0;
                break;
            default:
                $admin = 0;
        }

       
        $pelanggan = new Pelanggan($nama, $noHp, $status);

        $poinTambah = floor($subtotal / 10000);
        $pelanggan->tambahPoint($poinTambah);

        $totalBayar = $subtotal - $diskonMember - $diskonVoucher + $admin;

       
        echo "<h2>STRUK PEMBAYARAN</h2>";

        echo "Nama Pelanggan : " . $pelanggan->nama . "<br>";
        echo "No HP : " . $pelanggan->getNoHp() . "<br>";
        echo "Status : " . $pelanggan->status . "<br>";

        echo "<hr>";

        echo "Layanan : " . $layanan . "<br>";
        echo "Jarak : " . $jarak . " km<br>";
        echo "Tarif/Km : Rp " . number_format($tarifKm, 0, ',', '.') . "<br>";

        echo "<hr>";

        echo "Metode Pembayaran : " . $pembayaran . "<br>";
        echo "Biaya Admin : Rp " . number_format($admin, 0, ',', '.') . "<br>";

        echo "<hr>";

        echo "Subtotal : Rp " . number_format($subtotal, 0, ',', '.') . "<br>";
        echo "Diskon Member 5% : Rp " . number_format($diskonMember, 0, ',', '.') . "<br>";

        if (!empty($kodeVoucher)) {
            echo "Voucher : " . strtoupper($kodeVoucher) . "<br>";
        }

        echo "Diskon Voucher : Rp " . number_format($diskonVoucher, 0, ',', '.') . "<br>";
        echo "Poin Didapat : " . $pelanggan->point . " poin<br>";

        echo "<hr>";

        echo "<strong>Total Bayar : Rp " . number_format($totalBayar, 0, ',', '.') . "</strong><br>";
    }
}
?>

</body>
</html>