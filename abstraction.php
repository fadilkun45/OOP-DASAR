<?php
class MesinKopi {
    
    // Proses internal yang disembunyikan (private)
    private function gilingBijiKopi() {
        echo "Menggiling biji kopi...\n";
    }
    
    private function panaskanAir() {
        echo "Memanaskan air hingga 90°C...\n";
    }

    // Fitur publik yang tinggal pakai
    public function buatKopi() {
        echo "Mulai membuat kopi:\n";
        $this->gilingBijiKopi();
        $this->panaskanAir();
        echo "Kopi Anda siap dinikmati!\n\n";
    }
}

// --- CARA PENGGUNAAN ---
$mesin = new MesinKopi();
// Pengguna cukup memanggil satu fungsi sederhana:
$mesin->buatKopi(); 
?>