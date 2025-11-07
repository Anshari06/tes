<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HitungController extends Controller
{
    /**
     * Run the protected hitung helper from the base Controller.
     * Captures its output and redirects back with the formatted result.
     */
    public function hitung(Request $request)
    {
        $data = $request->validate([
            'value' => 'required|numeric',
        ]);

        $value = $data['value'];

        // assume NumberToRupiah helper exists and returns a formatted string
        $result = NumberToRupiah($value);

        return redirect()->back()->with('result', $result);
    }

    /**
     * Convert a Rupiah-formatted string to an integer number.
     * Expects input name 'rupiah' (e.g. "Rp 1.234.567")
     */
    public function rupiahToNumber(Request $request)
    {
        $data = $request->validate([
            'rupiah' => 'required|string',
        ]);

        $rupiah = $data['rupiah'];

        // uses helper RupiahToNumber which strips formatting and returns int
        $number = RupiahToNumber($rupiah);

        return redirect()->back()->with('converted', $number);
    }

    /**
     * Generate a random string using helper generateRandomString
     * Input: optional 'length' (int)
     */
    public function generateRandom(Request $request)
    {
        $data = $request->validate([
            'length' => 'nullable|integer|min:1|max:256',
        ]);

        $len = $data['length'] ?? 10;
        $random = generateRandomString($len);

        return redirect()->back()->with('random', $random);
    }

    /**
     * Return a randomly generated token using Get_Token helper
     */
    public function getToken()
    {
        $token = Get_Token();
        return redirect()->back()->with('token', $token);
    }

    /**
     * Send a message to Telegram using helper send_msg_telegram
     * Expects 'message' and 'chat_id' inputs.
     */
    public function sendTelegram(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string',
            'chat_id' => 'required|string',
        ]);

        $ok = send_msg_telegram($data['message'], $data['chat_id']);

        return redirect()->back()->with('telegram', $ok ? 'sent' : 'failed');
    }
}
