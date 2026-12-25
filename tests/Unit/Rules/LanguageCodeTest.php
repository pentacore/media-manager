<?php

declare(strict_types=1);

use App\Rules\LanguageCode;

function languageCodePasses(mixed $value, LanguageCode $languageCode = new LanguageCode): bool
{
    $passes = true;
    $languageCode->validate('language', $value, function () use (&$passes): void {
        $passes = false;
    });

    return $passes;
}

test('accepts a language Bazarr can act on', function (string $value): void {
    expect(languageCodePasses($value))->toBeTrue();
})->with(['sv', 'swe', 'ger', 'pob', 'zt', 'pt-br']);

test('refuses anything else', function (mixed $value): void {
    expect(languageCodePasses($value))->toBeFalse();
})->with([
    'no two-letter equivalent' => ['und'],
    'a name' => ['swedish'],
    'uppercase' => ['SWE'],
    'path characters' => ['../'],
    'trailing newline' => ["sv\n"],
    'not a string' => [12],
]);

test('ignores case when the caller lowercases the value itself', function (): void {
    expect(languageCodePasses('SWE', new LanguageCode(ignoreCase: true)))->toBeTrue();
});
