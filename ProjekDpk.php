<?php

class User {
    protected $nama;
    protected $noHp;

    public function __construct($nama, $noHp){
        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    public function getNama(){
        return $this->nama;
    }

    public function getStatus(){
        return "Member";
    }

    public function getNoHp(){
        return $this->noHp;
    }
}

class Pelanggan extends User {
    private $point = 0;

    public function tambahPoin($total){
        $this->point += floor($total / 10000);
    }

    public function getPoin(){
        return $this->point;
    }

    public function getStatus(){
        return "Member";
    }
}

class Layanan {
    private $tarif;
    private $jenisLayanan;

    public function __construct($jenisLayanan){
        $this->jenisLayanan = $jenisLayanan;
        
        if ($jenisLayanan == "GoRide Reguler") {
            $this->tarif = 2500;
        } elseif ($jenisLayanan == "GoRide Prioritas") {
            $this->tarif = 3000;
        } elseif ($jenisLayanan == "GoCar") {
            $this->tarif = 4500;
        } elseif ($jenisLayanan == "GoCarXL") {
            $this->tarif = 6000;
        } elseif ($jenisLayanan == "GoFood") {
            $this->tarif = 2000;
        }
    }

    public function getTarif(){
        return $this->tarif;
    }

    public function getJenisLayanan(){
        return $this->jenisLayanan;
    }
}

class Voucher {
    private $kodeVoucher;
    private $diskonPersen = 0;

    public function __construct($kodeVoucher){
        $this->kodeVoucher = $kodeVoucher;

        if ($kodeVoucher == "HEMAT10") {
            $this->diskonPersen = 10;
        } elseif ($kodeVoucher == "HEMAT20") {
            $this->diskonPersen = 20;
        } elseif ($kodeVoucher == "HEMAT30") {
            $this->diskonPersen = 30;
        }
    }

    public function hitungDiskon($subtotal){
        return ($subtotal * $this->diskonPersen) / 100;
    }

    public function getKode(){
        return $this->kodeVoucher;
    }
}

class Pembayaran {
    protected $model;
    protected $biayaAdmin;

    public function __construct($model){
        $this->model = $model;
        
        if ($model == "E-Wallet") {
            $this->biayaAdmin = 1000;
        } elseif ($model == "TransferBank") {
            $this->biayaAdmin = 2500;
        } else {
            $this->biayaAdmin = 0;
        }
    }

    public function getModel(){
        return $this->model;
    }

    public function getBiayaAdmin(){
        return $this->biayaAdmin;
    }
}

class Ewallet extends Pembayaran{
    #[Override]
    public function getModel(){
        return "Ewallet";
    }

    #[Override]
    public function getBiayaAdmin(){
        return  1000;
    }
}

class TransferBank extends Pembayaran{
    #[Override]
    public function getModel(){
        return "TransferBank";
    }

    #[Override]
    public function getBiayaAdmin(){
        return 2500;
    }
}

class Cash extends Pembayaran{
    #[Override]
    public function getModel(){
        return "Cash";
    }

    public function getBiayaAdmin(){
        return 0;
    }
}

class Transaksi {
    private $pelanggan;
    private $layanan;
    private $pembayaran;
    private $voucher;
    private $jarak;

    public static $totalTransaksi = 0;

    public function __construct($pelanggan, $layanan, $voucher, $pembayaran, $jarak){
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->voucher = $voucher;
        $this->pembayaran = $pembayaran;
        $this->jarak = $jarak;
        self::$totalTransaksi++;
    }

    public function hitungSubtotal(){
        return $this->jarak * $this->layanan->getTarif();
    }

    public function hitungDiskonMember(){
        $subtotal = $this->hitungSubtotal();
        if ($subtotal > 50000) {
            return $subtotal * 0.05;
        }
        return 0;
    }

    public function hitungTotal(){
        $subtotal = $this->hitungSubtotal();
        $diskonMember = $this->hitungDiskonMember();
        $diskonVoucher = $this->voucher->hitungDiskon($subtotal);
        $admin = $this->pembayaran->getBiayaAdmin();

        $total = $subtotal - $diskonMember - $diskonVoucher + $admin;

        if ($this->pelanggan->getPoin() == 0) {
            $this->pelanggan->tambahPoin($total);
        }

        return $total;
    }

    public function cetakStruk(){
        return "<h3>STRUK TRANSAKSI GOJEK</h3>" .
               "<ul>" .
               "<li><b>Nama Pelanggan:</b> " . $this->pelanggan->getNama() . "</li>" . 
               "<li><b>Status:</b> " . $this->pelanggan->getStatus() . "</li>" .
               "<li><b>No hp:</b> " . $this->pelanggan->getnoHp() . "</li>" .
               "<li><b>Layanan:</b> " . $this->layanan->getJenisLayanan() . "</li>" .
               "<li><b>Tarif PerKm:</b> " . $this->layanan->getTarif() . "</li>" .
               "<li><b>Jarak:</b> " . $this->jarak . " Km</li>" .
               "<li><b>Metode Bayar:</b> " . $this->pembayaran->getModel() . "</li>" .
               "<li><b>Voucher:</b> " . $this->voucher->getKode() . "</li>" .
               "<li><b>Subtotal:</b> Rp " . $this->hitungSubtotal() . "</li>" .
               "<li><b>Diskon Member:</b> Rp " . $this->hitungDiskonMember() . "</li>" .
               "<li><b>Total Bayar:</b> Rp " . $this->hitungTotal() . "</li>" .
               "<li><b>Poin:</b> " . $this->pelanggan->getPoin() . "</li>" .
               "<li><b>Total Transaksi Ke:</b> " . self::$totalTransaksi . "</li>" .
               "</ul>";
    }
}

$statusTransaksi = "";
$hasilOutput = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama']);
    $noHp = trim($_POST['noHp']);
    $jarak = trim ($_POST['jarakTempuh']);
    $vouch = trim( $_POST['voucher']);

    if (empty($nama)) {
        $statusTransaksi = "error";
        $hasilOutput = "<b>Error:</b> Nama tidak boleh kosong!";
    } elseif (strlen($noHp) < 10) {
        $statusTransaksi = "error";
        $hasilOutput = "<b>Error:</b> Nomor HP tidak ada / harus minimal 10 digit!";
    } elseif ($jarak <= 0) {
        $statusTransaksi = "error";
        $hasilOutput = "<b>Error:</b> Jarak harus lebih dari 0 km!";
    } else {
        $pelanggan = new Pelanggan($nama, $noHp);
        $layanan = new Layanan($_POST['layanan']);
        $voucher = new Voucher($vouch);
        $pembayaran = new Pembayaran($_POST['metodePembayaran']);

        $transaksi = new Transaksi($pelanggan, $layanan, $voucher, $pembayaran, $jarak);
        
        $statusTransaksi = "sukses";
        $hasilOutput = $transaksi->cetakStruk();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Gojek</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #383a40bb; margin: 0; padding: 30px; }
        
        .container { max-width: 400px; margin: 0 auto; background: #1076eb; padding: 25px; border-radius: 8px; box-shadow: 0px 0px 10px rgb(204, 204, 204); }
        
        h2 { text-align: center; }
        label { display: block; text-align: center; font-weight: bold; margin-bottom: 5px; }
        
        input, select { width: 100%; padding: 8px; margin-bottom: 15px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        
        input[type="submit"] { background-color: #a91616; color: white; border: none; cursor: pointer; font-size: 16px; margin-top: 10px; }
        input[type="submit"]:hover { background-color: #218838; }

        .box-hasil { margin-top: 20px; padding: 15px; border-radius: 5px; box-sizing: border-box; }
        .sukses { background-color: #e2f0d9; border: 1px solid #70ad47; color: #385723; }
        .error { background-color: #fce4d6; border: 1px solid #c65911; color: #c65911; text-align: center; }
        ul { padding-left: 20px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Pemesanan Layanan</h2>
    <form method="post" action="">
        <label>Nama:</label>
        <input type="text" name="nama" id="nama">

        <label>No HP:</label>
        <input type="number" name="noHp" id="noHp">

        <label>Jarak Tempuh (KM):</label>
        <input type="number" name="jarakTempuh" id="jarak" >

        <label>Jenis Layanan:</label>
        <select name="layanan">
            <option value="GoRide Reguler">GoRide Reguler</option>
            <option value="GoRide Prioritas">GoRide Prioritas</option>
            <option value="GoCar">GoCar</option>
            <option value="GoCarXL">GoCarXL</option>
            <option value="GoFood">GoFood</option>
        </select>

        <label>Voucher:</label>
        <!-- <input type="text" name="voucher" placeholder="Contoh: HEMAT10"> -->
        <select name="voucher">
            <option value ="HEMAT10">HEMAT10</option>
            <option value ="HEMAT20">HEMAT20</option>
            <option value ="HEMAT30">HEMAT30</option>
        </select>
        

        <label>Metode Pembayaran:</label>
        <select name="metodePembayaran">
            <option value="E-Wallet">E-Wallet</option>
            <option value="TransferBank">TransferBank</option>
            <option value="Cash">Cash</option>
        </select>

        <input type="submit" value="Submit Transaksi">
    </form>

    <?php if ($statusTransaksi == "sukses"): ?>
        <div class="box-hasil sukses">
            <?php echo $hasilOutput; ?>
        </div>
    <?php elseif ($statusTransaksi == "error"): ?>
        <div class="box-hasil error">
            <?php echo $hasilOutput; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>