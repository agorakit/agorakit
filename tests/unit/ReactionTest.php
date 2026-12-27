<?php

namespace Tests\Unit;

use App\Reaction;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ReactionTest extends TestCase
{
    #[DataProvider('texts')]
    public function testOnlyASingleEmojiIsAccepted(?string $text, bool $accepted)
    {
        $this->assertSame($accepted, Reaction::isEmoji($text));
    }

    public static function texts(): array
    {
        return [
            'simple' => ['👍', true],
            'heart' => ['❤️', true],
            'skin tone' => ['👍🏽', true],
            'joined' => ['👩🏽‍💻', true],
            'family' => ['👨‍👩‍👧‍👦', true],
            'flag' => ['🇧🇪', true],
            'flag with tags' => ['🏴󠁧󠁢󠁥󠁮󠁧󠁿', true],
            'keycap' => ['1️⃣', true],
            'two emoji' => ['👍👍', false],
            'emoji and text' => ['👍 yes', false],
            'text' => ['plusone', false],
            'digit' => ['1', false],
            'html' => ['<b>', false],
            'stacked marks' => ["👍\u{0301}\u{0301}", false],
            'invalid utf-8' => ["\xF0\x9F", false],
            'empty' => ['', false],
            'null' => [null, false],
        ];
    }

    public function testOldNamesAreStoredAsEmoji()
    {
        $this->assertSame('👍', (new Reaction(['type' => 'plusone']))->type);
        $this->assertSame('🦄', (new Reaction(['type' => '🦄']))->type);
    }
}
