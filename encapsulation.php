<?php
class RekeningBank {
    // Properti private: rahasia dan terlindungi
    private $saldo; 

    public function __construct($saldoAwal) {
        $this->saldo = $saldoAwal;
    }

    // Tombol resmi untuk melihat saldo
    public function cekSaldo() {
        return "Saldo Anda: Rp" . $this->saldo;
    }

    // Tombol resmi untuk menambah uang
    public function setorUang($jumlah) {
        if ($jumlah > 0) {
            $this->saldo += $jumlah;
            echo "Berhasil menyetor Rp{$jumlah}\n";
        }
    }
}

// --- CARA PENGGUNAAN ---
$rekeningBudi = new RekeningBank(100000);

echo $rekeningBudi->cekSaldo() . "\n";
$rekeningBudi->setorUang(50000);       // Output: Berhasil menyetor Rp50000

// $rekeningBudi->saldo = 0; <-- INI AKAN FATAL ERROR! Data tidak bisa ditembus dari luar.
?>