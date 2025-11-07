<?php

use Illuminate\Support\Facades\Http;

if (!function_exists('NumberToRupiah')) {

    function NumberToRupiah($number)
    {
        return "Rp " . number_format($number, 0, ',', '.');
    }
}

if (!function_exists('RupiahToNumber')) {

    function RupiahToNumber($rupiah)
    {
        $number = str_replace(['Rp', '.', ' '], '', $rupiah);
        return (int)$number;
    }
}

if (!function_exists('generateRandomString')) {

    function generateRandomString($length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }
}

if (!function_exists('Get_Token')) {

    function Get_Token()
    {
        // generate and return a random token
        return bin2hex(random_bytes(16));
    }
}

if (!function_exists('send_msg_telegram')){

    function send_msg_telegram ($message, $chat_id)
    {
        // prefer TELEGRAM_BOT_TOKEN as env key (check your .env)
        $token = env('TELEGRAM_BOT_TOKEN', env('Telegram_BOT_TOKEN'));

        // Use lowercase scheme and correct Http facade
        $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id' => $chat_id,
            'text' => $message,
        ]);

        return $response->successful();
    }
}


