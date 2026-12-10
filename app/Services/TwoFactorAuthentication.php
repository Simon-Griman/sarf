<?php

namespace App\Services;

class TwoFactorAuthentication
{
    public function generateSecret(int $bytes = 20): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $random = random_bytes($bytes);
        $secret = '';

        $buffer = 0;
        $bitsLeft = 0;

        foreach (str_split($random) as $byte) {
            $buffer = ($buffer << 8) | ord($byte);
            $bitsLeft += 8;

            while ($bitsLeft >= 5) {
                $bitsLeft -= 5;
                $secret .= $alphabet[($buffer >> $bitsLeft) & 31];
            }
        }

        if ($bitsLeft > 0) {
            $secret .= $alphabet[($buffer << (5 - $bitsLeft)) & 31];
        }

        return $secret;
    }

    public function verify(string $secret, string $code, int $window = 1): bool
    {
        $code = preg_replace('/[^0-9]/', '', $code);

        if (strlen($code) !== 6) {
            return false;
        }

        $timestamp = (int) floor(time() / 30);

        for ($offset = -$window; $offset <= $window; $offset++) {
            if (hash_equals($this->generateCode($secret, $timestamp + $offset), $code)) {
                return true;
            }
        }

        return false;
    }

    public function generateCode(string $secret, ?int $timestamp = null): string
    {
        $timestamp ??= (int) floor(time() / 30);
        $binarySecret = $this->base32Decode($secret);
        $time = pack('N2', 0, $timestamp);
        $hash = hash_hmac('sha1', $time, $binarySecret, true);
        $offset = ord($hash[19]) & 15;
        $value = (
            ((ord($hash[$offset]) & 127) << 24)
            | ((ord($hash[$offset + 1]) & 255) << 16)
            | ((ord($hash[$offset + 2]) & 255) << 8)
            | (ord($hash[$offset + 3]) & 255)
        ) % 1000000;

        return str_pad((string) $value, 6, '0', STR_PAD_LEFT);
    }

    public function otpUri(string $secret, string $email, string $issuer = 'SARF'): string
    {
        return 'otpauth://totp/'.rawurlencode($issuer).':'.rawurlencode($email)
            .'?secret='.rawurlencode($secret)
            .'&issuer='.rawurlencode($issuer)
            .'&digits=6&period=30';
    }

    private function base32Decode(string $secret): string
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = strtoupper(preg_replace('/[^A-Z2-7]/', '', $secret));
        $buffer = 0;
        $bitsLeft = 0;
        $decoded = '';

        foreach (str_split($secret) as $character) {
            $position = strpos($alphabet, $character);
            if ($position === false) {
                continue;
            }

            $buffer = ($buffer << 5) | $position;
            $bitsLeft += 5;

            if ($bitsLeft >= 8) {
                $bitsLeft -= 8;
                $decoded .= chr(($buffer >> $bitsLeft) & 255);
            }
        }

        return $decoded;
    }
}
