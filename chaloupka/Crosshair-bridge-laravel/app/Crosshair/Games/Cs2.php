<?php

namespace App\Crosshair\Games;

use App\Crosshair\CodeException;
use App\Crosshair\Cs2ShareCode;
use App\Crosshair\Game;
use App\Crosshair\Numbers;

/**
 * Counter-Strike 2. Reads three kinds of share codes:
 *
 * - new codes (since 30 September 2026): "CS" + 44 characters, 32 bytes, version 1, values in pixels;
 * - transitional codes from late September 2026: "CSGO-…", versions 3 and 4, pixels and screen height;
 * - old CS:GO/CS2 codes: "CSGO-…", version 1, a scale that depends on the screen height (1/480).
 *
 * Byte layout after akiver/csgo-sharecode (doc/code_layout.md), the same as cs2-code.ts.
 */
class Cs2 implements Game
{
    /**
     * Colors of the old codes' color index 0–4; 5 and up means the code's own color.
     */
    private const OLD_COLORS = [[250, 50, 50], [50, 250, 50], [250, 250, 50], [50, 50, 250], [50, 250, 250]];

    public function id(): string
    {
        return 'cs2';
    }

    public function defaults(): array
    {
        return [
            'screenHeight' => 1080,
            'color' => '#00ffff',
            'alpha' => 255,
            'thickness' => 2,
            'length' => 6,
            'gap' => 2,
            'dot' => 0,
            'tStyle' => 0,
            'outlineMode' => 1,
            'outlineWidth' => 1,
            'outlineColor' => '#000000',
            'outlineAlpha' => 255,
        ];
    }

    /**
     * The limits are those of the codes, not of the sliders: a new code stores the length in a whole byte,
     * and an old code converted to pixels can be even longer.
     */
    public function rules(): array
    {
        return [
            'screenHeight' => ['required', 'integer', 'between:1,65535'],
            'color' => ['required', 'string', 'regex:/^#[0-9a-f]{6}$/i'],
            'alpha' => ['required', 'integer', 'between:0,255'],
            'thickness' => ['required', 'integer', 'between:0,255'],
            'length' => ['required', 'integer', 'between:0,2000'],
            'gap' => ['required', 'integer', 'between:-128,255'],
            'dot' => ['required', 'integer', 'in:0,1'],
            'tStyle' => ['required', 'integer', 'in:0,1'],
            'outlineMode' => ['required', 'integer', 'in:0,1,2'],
            'outlineWidth' => ['required', 'integer', 'between:1,128'],
            'outlineColor' => ['required', 'string', 'regex:/^#[0-9a-f]{6}$/i'],
            'outlineAlpha' => ['required', 'integer', 'between:0,255'],
        ];
    }

    public function hasCode(): bool
    {
        return true;
    }

    public function parseCode(string $code): array
    {
        $code = (string) preg_replace('/\s+/', '', $code);
        $alphabet = Cs2ShareCode::ALPHABET;

        if (preg_match("/^CS[{$alphabet}]{44}$/", $code) === 1) {
            $bytes = Cs2ShareCode::decode(substr($code, 2), 32);
            $isNew = true;
        } elseif (preg_match("/^CSGO(-?[{$alphabet}]{5}){5}$/", $code) === 1) {
            $bytes = Cs2ShareCode::decode((string) preg_replace('/^CSGO|-/', '', $code), 18);
            $isNew = false;
        } else {
            throw new CodeException('This does not look like a CS2 code. A new code starts with “CS” and has 46 characters without dashes, an old one looks like CSGO-xxxxx-xxxxx-xxxxx-xxxxx-xxxxx.');
        }

        if (Cs2ShareCode::checksum($bytes) !== $bytes[0]) {
            throw new CodeException('The checksum does not match. Copy the whole code once more.');
        }

        $version = $bytes[1];

        if ($isNew) {
            if ($version !== 1) {
                throw new CodeException('This CS2 code version (:version) is not supported yet.', ['version' => $version]);
            }

            return $this->fromNewCode($bytes);
        }

        return match ($version) {
            1 => $this->fromOldCode($bytes),
            3, 4 => $this->fromTransitionalCode($bytes, $version),
            default => throw new CodeException('This code version (:version) is not supported.', ['version' => $version]),
        };
    }

    /**
     * @param  list<int>  $b
     * @return array<string, int|float|string>
     */
    private function fromNewCode(array $b): array
    {
        $height = $b[2] | ($b[3] << 8);

        return [
            ...$this->defaults(),
            'screenHeight' => $height ?: 1080,
            'color' => Numbers::hex($b[5], $b[6], $b[7]),
            'alpha' => $b[8],
            'thickness' => $b[13],
            'length' => $b[16],
            'gap' => self::signed($b[15]),
            'dot' => ($b[4] >> 6) & 1,
            'tStyle' => ($b[4] >> 7) & 1,
            'outlineMode' => self::outlineMode($b[14]),
            'outlineWidth' => 1,
            'outlineColor' => Numbers::hex($b[9], $b[10], $b[11]),
            'outlineAlpha' => $b[12],
        ];
    }

    /**
     * Old codes measure in 1/480 of the screen height; this converts them to pixels at 1080p.
     *
     * @param  list<int>  $b
     * @return array<string, int|float|string>
     */
    private function fromOldCode(array $b): array
    {
        $gap = self::signed($b[2]) / 10;
        $outline = $b[3] / 2;
        $colorIndex = $b[10] & 7;
        $thickness = $b[12] / 10;
        $flags = $b[13] >> 4;
        $size = ((($b[15] & 0x1F) << 8) + $b[14]) / 10;
        $rgb = self::OLD_COLORS[$colorIndex] ?? [$b[4], $b[5], $b[6]];
        $scale = 1080 / 480;

        return [
            ...$this->defaults(),
            'screenHeight' => 1080,
            'color' => Numbers::hex(...$rgb),
            'alpha' => ($flags & 4) !== 0 ? $b[7] : 255,
            'thickness' => $thickness > 0 ? max(1, Numbers::roundHalfEven($thickness * $scale)) : 0,
            'length' => Numbers::roundHalfEven($size * $scale),
            'gap' => Numbers::roundHalfEven(4 + $gap),
            'dot' => ($flags & 1) !== 0 ? 1 : 0,
            'tStyle' => ($flags & 8) !== 0 ? 1 : 0,
            'outlineMode' => ($b[10] & 8) === 8 ? 1 : 0,
            'outlineWidth' => max(1, Numbers::round($outline)),
            'outlineColor' => '#000000',
            'outlineAlpha' => 255,
        ];
    }

    /**
     * @param  list<int>  $b
     * @return array<string, int|float|string>
     */
    private function fromTransitionalCode(array $b, int $version): array
    {
        $flags = $b[10] | ($b[11] << 8) | ($b[12] << 16) | ($b[13] << 24);
        $outlineMode = $version === 3 ? ($b[2] >> 5) & 1 : ($flags >> 28) & 3;

        return [
            ...$this->defaults(),
            'screenHeight' => ($b[14] | ($b[15] << 8)) ?: 1080,
            'color' => Numbers::hex($b[3], $b[4], $b[5]),
            'alpha' => $b[6],
            'thickness' => ($flags >> 23) & 31,
            'length' => $b[8],
            'gap' => $b[7],
            'dot' => ($b[2] >> 6) & 1,
            'tStyle' => ($b[2] >> 7) & 1,
            'outlineMode' => self::outlineMode($outlineMode),
            'outlineWidth' => 1,
            'outlineColor' => '#000000',
            'outlineAlpha' => 255,
        ];
    }

    /**
     * A byte read as a signed number (-128 to 127).
     */
    private static function signed(int $byte): int
    {
        return $byte >= 128 ? $byte - 256 : $byte;
    }

    /**
     * 0 = no outline, 1 = full outline, 2 = half (top and left, like in CS2).
     */
    private static function outlineMode(int $value): int
    {
        if ($value === 2) {
            return 2;
        }

        return $value > 0 ? 1 : 0;
    }
}
