Inti dari **OOP (Object-Oriented Programming)** adalah **memodelkan program komputer seperti benda di dunia nyata**.

Alih-alih menulis kode sebagai daftar instruksi panjang yang urut dari atas ke bawah (pemrograman prosedural), OOP memecah program menjadi **"Objek"** kecil yang punya identitas, sifat, dan perilaku sendiri, lalu membiarkan mereka saling berinteraksi.

Untuk memahaminya dengan mudah, mari kita bedah konsep dasarnya:

### 1. Konsep Dasar: *Class* dan *Object*

* **Class (Cetak Biru/Blueprint):** Ini adalah rancangannya. Contoh: *Class* `Mobil`. Dalam rancangan ini, mobil didefinisikan punya sifat (warna, merk) dan perilaku (maju, rem).
* **Object (Wujud Nyata):** Ini adalah hasil cetakannya. Dari satu *Class* `Mobil`, kamu bisa membuat banyak objek: Mobil Avanza Hitam, Mobil Civic Merah, dsb. Semuanya adalah objek yang berbeda tapi dibuat dari cetak biru yang sama.

---

### 2. Empat Pilar Utama OOP

Kalau kamu ditanya saat *interview* kerja tentang inti OOP, jawabannya pasti berpusat pada 4 pilar ini:

* **Encapsulation (Pengkapsulan)**
Menyatukan data (sifat) dan fungsi (perilaku) ke dalam satu wadah (objek), sekaligus melindunginya agar tidak bisa diubah sembarangan dari luar.
> *Analogi:* Kamu tidak perlu tahu bagaimana kabel dan mesin bekerja di dalam sebuah AC. Kamu cukup pakai remote (tombol suhu) untuk mengontrolnya.


* **Abstraction (Abstraksi)**
Menyembunyikan kerumitan di balik layar dan hanya menampilkan fitur yang penting saja kepada pengguna.
> *Analogi:* Saat kamu menyetir mobil, kamu hanya perlu tahu cara menginjak pedal gas untuk jalan. Kamu tidak perlu tahu bagaimana proses pembakaran bensin di dalam mesin terjadi.


* **Inheritance (Pewarisan)**
Sebuah *class* bisa mewariskan sifat dan perilakunya ke *class* lain (anaknya). Ini sangat menghemat waktu karena kamu tidak perlu menulis ulang kode dari nol.
> *Analogi:* Kamu punya *class* `Hewan` yang bisa `makan()` dan `tidur()`. Kamu bisa membuat *class* `Kucing` turunan dari `Hewan`. Otomatis `Kucing` bisa makan dan tidur, plus kamu bisa tambahkan fitur khusus seperti `mengeong()`.


* **Polymorphism (Polimorfisme)**
Berasal dari kata "banyak bentuk". Artinya, satu perintah yang sama bisa menghasilkan tindakan yang berbeda tergantung siapa yang menerimanya.
> *Analogi:* Kamu memberi perintah `Bersuara()` pada sekumpulan hewan. Objek Anjing akan merespons "Guk!", Kucing merespons "Meong!", dan Bebek merespons "Kwek!". Perintahnya sama, tapi cara eksekusinya berbeda.



---

Keuntungan utama memakai OOP adalah kode menjadi lebih rapi, mudah diperbaiki kalau ada *bug*, dan sangat mudah digunakan ulang (*reusable*) untuk proyek skala besar.

Bahasa pemrograman apa yang sedang kamu pelajari sekarang? Mau saya buatkan contoh kode sederhana penerapan OOP di bahasa tersebut agar lebih kebayang?