<?php

declare(strict_types=1);

class Produk
{
    private static int $jumlahObject = 0;

    public function __construct(
        public string $nama,
        public int $harga,
        public int $stok
    ) {
        self::$jumlahObject++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlahObject;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        $hargaFormatted = number_format($this->harga, 0, ',', '.');
        $totalFormatted = number_format($this->totalNilai(), 0, ',', '.');

        return "{$this->nama} | Harga: Rp{$hargaFormatted} | Stok: {$this->stok} | Total Nilai: Rp{$totalFormatted}";
    }
}
