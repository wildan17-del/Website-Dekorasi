<?php

if (! function_exists('rp')) {
    /**
     * Format nominal rupiah, contoh: 1500000 -> "Rp 1.500.000".
     */
    function rp(int|float|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}

if (! function_exists('status_badge')) {
    /**
     * Kelas warna Tailwind untuk badge status pesanan.
     */
    function status_badge(string $status): string
    {
        return match ($status) {
            'menunggu' => 'bg-amber-100 text-amber-800',
            'dikonfirmasi' => 'bg-sky-100 text-sky-800',
            'dp_dibayar' => 'bg-indigo-100 text-indigo-800',
            'lunas' => 'bg-emerald-100 text-emerald-800',
            'selesai' => 'bg-stone-200 text-stone-700',
            'batal' => 'bg-rose-100 text-rose-700',
            default => 'bg-stone-100 text-stone-600',
        };
    }
}

if (! function_exists('status_label')) {
    /**
     * Label manusiawi untuk status pesanan.
     */
    function status_label(string $status): string
    {
        return match ($status) {
            'menunggu' => 'Menunggu Konfirmasi',
            'dikonfirmasi' => 'Dikonfirmasi',
            'dp_dibayar' => 'DP Dibayar',
            'lunas' => 'Lunas',
            'selesai' => 'Selesai',
            'batal' => 'Dibatalkan',
            default => ucfirst($status),
        };
    }
}

if (! function_exists('payment_label')) {
    function payment_label(string $status): string
    {
        return match ($status) {
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            default => ucfirst($status),
        };
    }
}
