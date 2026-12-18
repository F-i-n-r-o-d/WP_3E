<?php

namespace Tests\Unit\Crosshair;

use App\Crosshair\CodeException;
use App\Crosshair\Games\Valorant;
use PHPUnit\Framework\TestCase;

/**
 * The first two tests use the same codes and expected values as codes.test.ts.
 */
class ValorantTest extends TestCase
{
    private const SAMPLE = '0;P;c;5;h;0;0l;4;0o;2;0a;1;0f;0;1b;0';

    public function test_it_reads_the_sample_code()
    {
        $values = (new Valorant)->parseCode(self::SAMPLE);

        $this->assertSame(5, $values['c']);
        $this->assertSame(0, $values['h']);
        $this->assertSame(4, $values['0l']);
        $this->assertSame(2, $values['0o']);
        $this->assertSame(1.0, $values['0a']);
        $this->assertSame(0, $values['1b']);
    }

    public function test_it_reads_an_own_color_and_a_separate_vertical_length_from_section_p_only()
    {
        $values = (new Valorant)->parseCode('0;s;1;P;c;8;u;FF00AAFF;d;1;z;3;0g;1;0v;8;1b;0;S;c;1');

        $this->assertSame(8, $values['c']);
        $this->assertSame('#ff00aa', $values['u']);
        $this->assertSame(1, $values['d']);
        $this->assertSame(3, $values['z']);
        $this->assertSame(1, $values['0g']);
        $this->assertSame(8, $values['0v']);
    }

    public function test_without_a_separate_vertical_length_the_vertical_lines_are_as_long_as_the_horizontal_ones()
    {
        $values = (new Valorant)->parseCode('0;P;0l;7;1l;5');

        $this->assertSame(7, $values['0v']);
        $this->assertSame(5, $values['1v']);
    }

    public function test_missing_or_unreadable_values_keep_the_defaults()
    {
        $game = new Valorant;

        $values = $game->parseCode('0;;P;;0t;abc;0l;3.6;u;xyz;A;c;3;c');

        $this->assertSame($game->defaults()['0t'], $values['0t']);
        $this->assertSame(4, $values['0l'], 'whole-number values are rounded');
        $this->assertSame('#ffffff', $values['u']);
        $this->assertSame(0, $values['c'], 'a key without a value is ignored, and section A does not count');
    }

    public function test_the_color_index_is_limited_to_the_game_colors()
    {
        $this->assertSame(8, (new Valorant)->parseCode('0;P;c;12')['c']);
        $this->assertSame(0, (new Valorant)->parseCode('0;P;c;-3')['c']);
    }

    public function test_it_rejects_text_that_is_not_a_code()
    {
        $this->expectException(CodeException::class);
        $this->expectExceptionMessage('This does not look like a Valorant code.');

        (new Valorant)->parseCode('P;c;5');
    }

    public function test_every_value_of_a_code_has_a_validation_rule()
    {
        $game = new Valorant;

        $this->assertEqualsCanonicalizing(array_keys($game->defaults()), array_keys($game->rules()));
        $this->assertSame(array_keys($game->defaults()), array_keys($game->parseCode(self::SAMPLE)));
        $this->assertTrue($game->hasCode());
        $this->assertSame('val', $game->id());
    }
}
