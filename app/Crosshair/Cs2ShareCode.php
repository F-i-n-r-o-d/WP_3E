<?php

namespace App\Crosshair;

/**
 * The text form of CS2 share codes: a big number written in base 57 with the lowest digit first.
 * The number is the crosshair's bytes, the first byte being a checksum of the others.
 *
 * PHP integers are only 64 bits, so the number is kept as an array of bytes and multiplied or
 * divided one byte at a time.
 */
class Cs2ShareCode
{
    public const ALPHABET = 'ABCDEFGHJKLMNOPQRSTUVWXYZabcdefhijkmnopqrstuvwxyz23456789';

    /**
     * Turns the code text (without the "CS" or "CSGO-" prefix and dashes) into bytes.
     *
     * @return list<int>
     *
     * @throws CodeException
     */
    public static function decode(string $body, int $byteCount): array
    {
        $bytes = array_fill(0, $byteCount, 0);

        foreach (array_reverse(str_split($body)) as $char) {
            $digit = strpos(self::ALPHABET, $char);
            if ($digit === false) {
                throw new CodeException('The code contains a character CS2 codes never have: “:char”.', ['char' => $char]);
            }

            $carry = $digit;
            for ($i = $byteCount - 1; $i >= 0; $i--) {
                $value = $bytes[$i] * 57 + $carry;
                $bytes[$i] = $value & 0xFF;
                $carry = $value >> 8;
            }
            if ($carry > 0) {
                throw new CodeException('The code is too long.');
            }
        }

        return array_values($bytes);
    }

    /**
     * The opposite of {@see decode()}: writes bytes as code text of the given length.
     *
     * @param  list<int>  $bytes
     */
    public static function encode(array $bytes, int $length): string
    {
        $text = '';
        for ($n = 0; $n < $length; $n++) {
            $remainder = 0;
            foreach ($bytes as $i => $byte) {
                $value = ($remainder << 8) | $byte;
                $bytes[$i] = intdiv($value, 57);
                $remainder = $value % 57;
            }
            $text .= self::ALPHABET[$remainder];
        }

        return $text;
    }

    /**
     * The sum of all bytes but the first, which is where the code stores it.
     *
     * @param  list<int>  $bytes
     */
    public static function checksum(array $bytes): int
    {
        return array_sum(array_slice($bytes, 1)) % 256;
    }
}
