<?php

declare(strict_types=1);

require_once __DIR__ . '/Semester.php';
require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

echo "Batas SKS: " . Mahasiswa::BATAS_SKS . "\n";

$m1 = new Mahasiswa('24.24.032834', 'Ruli Sihab', 'Pendidikan Teknologi Informasi', 3.80, Semester::from('ganjil'));
$m2 = new Mahasiswa('24.24.032101', 'Aulia Pratama', 'Pendidikan Teknologi Informasi', 3.20, Semester::Genap);
$m3 = new Mahasiswa('24.24.032102', 'Nadia Rahmah', 'Pendidikan Teknologi Informasi', 2.90, Semester::Ganjil);

echo $m1->info() . "\n";
echo $m2->info() . "\n";
echo $m3->info() . "\n";
echo "Total object Mahasiswa: " . Mahasiswa::getJumlah() . "\n\n";

$p1 = new Produk('Keyboard Mechanical', 350000, 10);
$p2 = new Produk('Mouse Wireless', 125000, 15);
echo $p1->info() . "\n";
echo $p2->info() . "\n";
echo "Total object Produk: " . Produk::getJumlah() . "\n";

/*
 * Bukti error jika properti readonly ($nim) diubah setelah diinisialisasi:
 * $m1->nim = '24.24.000000';
 * -> Fatal error: Uncaught Error: Cannot modify readonly property Mahasiswa::$nim
 */

/*
 * Catatan perbandingan jumlah baris sebelum/sesudah refactor (Pertemuan 2 -> Pertemuan 4):
 * - Sebelumnya di Pertemuan 2, properti class dideklarasikan terpisah sebelum __construct(),
 *   sehingga setiap class membutuhkan lebih banyak baris boilerplate untuk properti & assignment.
 * - Setelah refactor ke PHP 8 (constructor promotion, readonly, match, dan enum), deklarasi
 *   properti langsung di parameter constructor mengurangi baris berulang sekaligus membuat
 *   tipe data, status readonly, dan label enum lebih ringkas serta aman.
 */
