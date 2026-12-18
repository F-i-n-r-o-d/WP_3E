<?php

namespace Tests\Unit\Crosshair;

use App\Crosshair\CodeException;
use App\Crosshair\Cs2ShareCode;
use App\Crosshair\Game;
use App\Crosshair\Games;
use App\Crosshair\Games\Custom;
use App\Crosshair\Games\Overwatch;
use App\Crosshair\Numbers;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GamesTest extends TestCase
{
    public function test_it_lists_the_games_in_the_order_of_the_crosshair_page()
    {
        $this->assertSame(['cs2', 'val', 'ow', 'custom'], Games::ids());
        $this->assertInstanceOf(Overwatch::class, Games::find('ow'));
        $this->assertNull(Games::find('apex'));
    }

    /**
     * @return array<string, array{Game}>
     */
    public static function gamesWithoutCode(): array
    {
        return ['Overwatch 2' => [new Overwatch], 'custom editor' => [new Custom]];
    }

    #[DataProvider('gamesWithoutCode')]
    public function test_games_without_a_share_code_refuse_to_read_one(Game $game)
    {
        $this->assertFalse($game->hasCode());
        $this->assertSame(array_keys($game->defaults()), array_keys($game->rules()));

        $this->expectExceptionObject(new CodeException('This game has no share code.'));

        $game->parseCode('0;P;c;5');
    }

    public function test_share_code_text_turns_back_into_the_same_bytes()
    {
        $bytes = [7, 1, 0, 255, 128, 64, 32, 16, 8, 4, 2, 1, 0, 200, 100, 50, 25, 12];

        $this->assertSame($bytes, Cs2ShareCode::decode(Cs2ShareCode::encode($bytes, 25), 18));
    }

    public function test_share_code_text_with_a_foreign_character_is_rejected()
    {
        $this->expectExceptionObject(new CodeException('The code contains a character CS2 codes never have: “:char”.', ['char' => '0']));

        Cs2ShareCode::decode('AB0', 18);
    }

    public function test_rounding_matches_javascript()
    {
        $this->assertSame(-2, Numbers::round(-2.5));
        $this->assertSame(3, Numbers::round(2.5));
        $this->assertSame(2, Numbers::roundHalfEven(2.5));
        $this->assertSame(4, Numbers::roundHalfEven(3.5));
        $this->assertSame(-4, Numbers::roundHalfEven(-3.5));
        $this->assertSame(3, Numbers::roundHalfEven(2.7));
    }

    public function test_leading_numbers_are_read_like_parse_float()
    {
        $this->assertSame(4.0, Numbers::leadingNumber('4px'));
        $this->assertSame(-0.5, Numbers::leadingNumber('-.5'));
        $this->assertNull(Numbers::leadingNumber('px4'));
    }
}
