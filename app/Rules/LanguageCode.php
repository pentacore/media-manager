<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;
use Locale;

/**
 * A subtitle language Bazarr can act on: a two or three-letter code, with an
 * optional region ("pt-br"). Bazarr's write endpoints take two-letter codes,
 * so a three-letter one passes only when it has a two-letter equivalent;
 * forBazarr() gives the code to send.
 */
final readonly class LanguageCode implements ValidationRule
{
    /**
     * Three-letter codes ICU does not shorten: Bazarr's own custom languages
     * and the bibliographic ISO 639-2 variants.
     *
     * @var array<string, string>
     */
    private const array ALPHA2_CODES = [
        'pob' => 'pb',
        'zht' => 'zt',
        'spl' => 'ea',
        'alb' => 'sq',
        'arm' => 'hy',
        'baq' => 'eu',
        'bur' => 'my',
        'chi' => 'zh',
        'cze' => 'cs',
        'dut' => 'nl',
        'fre' => 'fr',
        'geo' => 'ka',
        'ger' => 'de',
        'gre' => 'el',
        'ice' => 'is',
        'mac' => 'mk',
        'may' => 'ms',
        'per' => 'fa',
        'rum' => 'ro',
        'slo' => 'sk',
        'wel' => 'cy',
    ];

    /**
     * @param  bool  $ignoreCase  for input the caller lowercases itself
     */
    public function __construct(private bool $ignoreCase = false) {}

    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)
            || $value !== trim($value)
            || (! $this->ignoreCase && $value !== strtolower($value))
            || self::forBazarr($value) === null) {
            $fail('The :attribute must be a language code Bazarr supports, such as "sv" or "swe".');
        }
    }

    /**
     * The code Bazarr's write endpoints take, or null when there is none.
     * They look a language up by its first two characters, so a three-letter
     * code sent as is picks another language: "swe" is read as "sw", Swahili.
     */
    public static function forBazarr(string $language): ?string
    {
        $language = strtolower(trim($language));

        if (preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})?$/D', $language) !== 1) {
            return null;
        }

        $code = explode('-', $language)[0];

        if (strlen($code) === 2) {
            return $language;
        }

        $alpha2 = self::ALPHA2_CODES[$code] ?? Locale::getPrimaryLanguage($code);

        return is_string($alpha2) && strlen($alpha2) === 2 ? $alpha2 : null;
    }
}
