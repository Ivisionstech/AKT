<?php

namespace App\Support;

// Pakistani mobile number ki ek hi jagah checking. Customers aur Vendors dono yahi use karte hain.
class Phone
{
    // Spaces, dash aur +92 hata kar 03XXXXXXXXX bana deta hai. Number galat ho to jaisa tha waisa wapas.
    public static function clean($phone): string
    {
        $raw = (string) $phone;
        $digits = preg_replace('/\D/', '', $raw);

        if (strpos($digits, '92') === 0 && strlen($digits) === 12) {
            $digits = '0' . substr($digits, 2);
        }

        return preg_match('/^03\d{9}$/', $digits) ? $digits : $raw;
    }

    // 03001234567 -> 0300-1234567
    public static function pretty($phone): ?string
    {
        $phone = (string) $phone;

        return preg_match('/^03\d{9}$/', $phone) ? substr($phone, 0, 4) . '-' . substr($phone, 4) : ($phone === '' ? null : $phone);
    }
}