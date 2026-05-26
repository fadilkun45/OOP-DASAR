<?php
// Kontrak agar setiap hewan wajib punya suara
interface SuaraHewan {
    public function bersuara();
}

// Masing-masing class mengeksekusi suara dengan cara berbeda
class Anjing implements SuaraHewan {
    public function bersuara() {
        return "Guk guk!";
    }
}

class KucingPolimorfisme implements SuaraHewan {
    public function bersuara() {
        return "Meong!";
    }
}

class Bebek implements SuaraHewan {
    public function bersuara() {
        return "Kwek kwek!";
    }
}

// --- CARA PENGGUNAAN ---
// Mengumpulkan berbagai objek ke dalam satu array
$daftarHewan = [
    new Anjing(), 
    new KucingPolimorfisme(), 
    new Bebek()
];

// Memberikan PERINTAH YANG SAMA (bersuara) ke semuanya
foreach ($daftarHewan as $hewan) {
    echo $hewan->bersuara() . "\n";
}

// Output:
// Guk guk!
// Meong!
// Kwek kwek!
?>