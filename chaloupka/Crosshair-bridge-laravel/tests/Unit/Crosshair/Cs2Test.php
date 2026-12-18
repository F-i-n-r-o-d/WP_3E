<?php

namespace Tests\Unit\Crosshair;

use App\Crosshair\CodeException;
use App\Crosshair\Cs2ShareCode;
use App\Crosshair\Games\Cs2;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The first five tests use the same codes and expected values as codes.test.ts,
 * which shows the PHP parser reads codes exactly like the TypeScript one.
 */
class Cs2Test extends TestCase
{
    /** The example code from the akiver/csgo-sharecode documentation. */
    private const DOC_EXAMPLE = 'CSvbPubOq37zTGqtsPTP5QTrp5CB4xFXiKRLfzJsm49ZRe';

    /** The sample code of the crosshair page. */
    private const SAMPLE = 'CSBOp9bHebsSeuEGZdkmAoMSfAAScoDsNveuHmxqXvbUJe';

    public function test_it_reads_the_documentation_example()
    {
        $values = (new Cs2)->parseCode(self::DOC_EXAMPLE);

        $this->assertSame(768, $values['screenHeight']);
        $this->assertSame('#ff0000', $values['color']);
        $this->assertSame(255, $values['alpha']);
        $this->assertSame(1, $values['thickness']);
        $this->assertSame(5, $values['length']);
        $this->assertSame(0, $values['gap']);
        $this->assertSame(1, $values['dot']);
        $this->assertSame(0, $values['outlineMode']);
    }

    public function test_it_reads_the_sample_code_of_the_app()
    {
        $values = (new Cs2)->parseCode(self::SAMPLE);

        $this->assertSame(1080, $values['screenHeight']);
        $this->assertSame('#00ffff', $values['color']);
        $this->assertSame(2, $values['thickness']);
        $this->assertSame(6, $values['length']);
        $this->assertSame(2, $values['gap']);
        $this->assertSame(1, $values['outlineMode']);
    }

    public function test_a_damaged_code_fails_the_checksum()
    {
        $broken = substr(self::SAMPLE, 0, -1).(str_ends_with(self::SAMPLE, 'f') ? 'e' : 'f');

        $this->expectExceptionObject(new CodeException('The checksum does not match. Copy the whole code once more.'));

        (new Cs2)->parseCode($broken);
    }

    public function test_it_rejects_text_that_is_not_a_code()
    {
        $this->expectException(CodeException::class);
        $this->expectExceptionMessage('This does not look like a CS2 code.');

        (new Cs2)->parseCode('ahoj');
    }

    public function test_it_converts_an_old_code_to_pixels_at_1080p()
    {
        $bytes = array_fill(0, 18, 0);
        $bytes[1] = 1;
        $bytes[2] = 256 - 30;
        $bytes[3] = 2;
        $bytes[5] = 255;
        $bytes[7] = 200;
        $bytes[10] = 1 | 8;
        $bytes[12] = 10;
        $bytes[13] = ((1 | 4) << 4) | (4 << 1);
        $bytes[14] = 20;

        $values = (new Cs2)->parseCode($this->oldCode($bytes));

        $this->assertSame('#32fa32', $values['color']);
        $this->assertSame(200, $values['alpha']);
        $this->assertSame(2, $values['thickness']);
        $this->assertSame(4, $values['length']);
        $this->assertSame(1, $values['gap']);
        $this->assertSame(1, $values['dot']);
        $this->assertSame(1, $values['outlineMode']);
    }

    public function test_an_old_code_can_have_its_own_color_and_no_lines()
    {
        $bytes = array_fill(0, 18, 0);
        $bytes[1] = 1;
        $bytes[4] = 10;
        $bytes[5] = 20;
        $bytes[6] = 30;
        $bytes[7] = 99;
        $bytes[10] = 5;
        $bytes[13] = 8 << 4;

        $values = (new Cs2)->parseCode($this->oldCode($bytes));

        $this->assertSame('#0a141e', $values['color']);
        $this->assertSame(255, $values['alpha'], 'without the alpha flag the code is fully opaque');
        $this->assertSame(0, $values['thickness']);
        $this->assertSame(0, $values['dot']);
        $this->assertSame(1, $values['tStyle']);
        $this->assertSame(0, $values['outlineMode']);
    }

    /**
     * @return array<string, array{int, int, int}>
     */
    public static function transitionalVersions(): array
    {
        return [
            'version 3 reads the outline from the style byte' => [3, 1 << 5, 1],
            'version 4 reads the outline from the flags' => [4, 0, 2],
        ];
    }

    #[DataProvider('transitionalVersions')]
    public function test_it_reads_transitional_codes(int $version, int $styleOutlineBit, int $expectedOutline)
    {
        $flags = (3 << 23) | (2 << 28);
        $bytes = array_fill(0, 18, 0);
        $bytes[1] = $version;
        $bytes[2] = (1 << 6) | (1 << 7) | $styleOutlineBit;
        [$bytes[3], $bytes[4], $bytes[5]] = [255, 128, 0];
        $bytes[6] = 180;
        $bytes[7] = 3;
        $bytes[8] = 7;
        [$bytes[10], $bytes[11], $bytes[12], $bytes[13]] = [$flags & 0xFF, ($flags >> 8) & 0xFF, ($flags >> 16) & 0xFF, ($flags >> 24) & 0xFF];
        [$bytes[14], $bytes[15]] = [1440 & 0xFF, 1440 >> 8];

        $values = (new Cs2)->parseCode($this->oldCode($bytes));

        $this->assertSame(1440, $values['screenHeight']);
        $this->assertSame('#ff8000', $values['color']);
        $this->assertSame(180, $values['alpha']);
        $this->assertSame(3, $values['thickness']);
        $this->assertSame(7, $values['length']);
        $this->assertSame(3, $values['gap']);
        $this->assertSame(1, $values['dot']);
        $this->assertSame(1, $values['tStyle']);
        $this->assertSame($expectedOutline, $values['outlineMode']);
    }

    public function test_a_transitional_code_without_a_screen_height_is_for_1080p()
    {
        $bytes = array_fill(0, 18, 0);
        $bytes[1] = 3;

        $values = (new Cs2)->parseCode($this->oldCode($bytes));

        $this->assertSame(1080, $values['screenHeight']);
        $this->assertSame(0, $values['outlineMode']);
    }

    public function test_a_new_code_without_a_screen_height_is_for_1080p_and_can_have_a_half_outline()
    {
        $bytes = array_fill(0, 32, 0);
        $bytes[1] = 1;
        $bytes[14] = 2;
        $bytes[15] = 256 - 5;

        $values = (new Cs2)->parseCode($this->newCode($bytes));

        $this->assertSame(1080, $values['screenHeight']);
        $this->assertSame(2, $values['outlineMode']);
        $this->assertSame(-5, $values['gap']);
    }

    public function test_it_rejects_an_unknown_version_of_a_new_code()
    {
        $bytes = array_fill(0, 32, 0);
        $bytes[1] = 2;

        $this->expectExceptionObject(new CodeException('This CS2 code version (:version) is not supported yet.', ['version' => 2]));

        (new Cs2)->parseCode($this->newCode($bytes));
    }

    public function test_it_rejects_an_unknown_version_of_an_old_code()
    {
        $bytes = array_fill(0, 18, 0);
        $bytes[1] = 2;

        try {
            (new Cs2)->parseCode($this->oldCode($bytes));
            $this->fail('The code should have been rejected.');
        } catch (CodeException $e) {
            $this->assertSame('This code version (:version) is not supported.', $e->getMessage());
            $this->assertSame(['version' => 2], $e->replace);
        }
    }

    public function test_it_rejects_a_code_whose_number_is_too_big()
    {
        $this->expectExceptionObject(new CodeException('The code is too long.'));

        (new Cs2)->parseCode('CS'.str_repeat('9', 44));
    }

    public function test_it_ignores_spaces_and_line_breaks_in_the_code()
    {
        $values = (new Cs2)->parseCode(" CSBOp9bHebsSeuEGZdkm\nAoMSfAAScoDsNveuHmxqXvbUJe ");

        $this->assertSame('#00ffff', $values['color']);
    }

    public function test_every_value_of_a_code_has_a_validation_rule()
    {
        $game = new Cs2;

        $this->assertSame(array_keys($game->defaults()), array_keys($game->rules()));
        $this->assertSame(array_keys($game->defaults()), array_keys($game->parseCode(self::SAMPLE)));
        $this->assertTrue($game->hasCode());
        $this->assertSame('cs2', $game->id());
    }

    /**
     * A new code ("CS" + 44 characters) with a correct checksum.
     *
     * @param  list<int>  $bytes  32 bytes, the first one is replaced by the checksum
     */
    private function newCode(array $bytes): string
    {
        $bytes[0] = Cs2ShareCode::checksum($bytes);

        return 'CS'.Cs2ShareCode::encode($bytes, 44);
    }

    /**
     * An old or transitional code (CSGO-xxxxx-…) with a correct checksum.
     *
     * @param  list<int>  $bytes  18 bytes, the first one is replaced by the checksum
     */
    private function oldCode(array $bytes): string
    {
        $bytes[0] = Cs2ShareCode::checksum($bytes);

        return 'CSGO-'.implode('-', str_split(Cs2ShareCode::encode($bytes, 25), 5));
    }
}
