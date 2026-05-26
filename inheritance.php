<?php

// CLASS INDUK
class Kendaraan {
    
    // 1. PUBLIC: Bisa dipanggil dari mana saja
    public function klakson() {
        return "Tiiin! Tiiin!";
    }

    // 2. PROTECTED: Hanya untuk internal dan keturunannya
    protected function cekMesin() {
        return "Mesin aman dan siap jalan.";
    }

    // 3. PRIVATE: Rahasia, khusus untuk class Kendaraan saja
    private function nomorRangkaPabrik() {
        return "XYZ-123456789";
    }

    // Fungsi public di dalam class induk yang memanggil fungsi private
    public function lihatNomorRangka() {
        return $this->nomorRangkaPabrik(); // Ini BERHASIL karena dipanggil di rumah sendiri
    }
}

// CLASS ANAK
class MobilSport extends Kendaraan {
    
    public function mulaiJalan() {
        // BERHASIL memanggil fungsi protected dari induk
        $statusMesin = $this->cekMesin(); 
        return $statusMesin . " Mobil sport meluncur cepat!";
    }

    public function cobaRetasNomorRangka() {
        // ERROR! Class anak tidak berhak mengakses fungsi private milik induknya
        return $this->nomorRangkaPabrik(); 
    }
}

// --- CARA PENGGUNAAN ---
$ferrari = new MobilSport();

// 1. Tes Public (Berhasil)
echo $ferrari->klakson(); // Output: Tiiin! Tiiin!

// 2. Tes Protected lewat fungsi anak (Berhasil)
echo $ferrari->mulaiJalan(); // Output: Mesin aman dan siap jalan. Mobil sport meluncur cepat!

// 3. Tes Private langsung dari anak (AKAN ERROR / FATAL ERROR)
// echo $ferrari->cobaRetasNomorRangka(); 

// 4. Tes Protected/Private dari luar (AKAN ERROR / FATAL ERROR)
// echo $ferrari->cekMesin(); 
?>