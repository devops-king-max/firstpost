<?php

declare(strict_types=1);

namespace App\Enums\User;

enum Locale: string
{
    case English = 'en';
    case Chinese = 'zh';
    case Hindi = 'hi';
    case Ukrainian = 'uk';
    case PortugueseBrazil = 'pt-BR';
    case Spanish = 'es';
    case French = 'fr';
    case German = 'de';
    case Italian = 'it';
    case Dutch = 'nl';
    case Polish = 'pl';
    case Greek = 'el';
    case Japanese = 'ja';
    case Korean = 'ko';
    case Russian = 'ru';
    case Turkish = 'tr';
    case Arabic = 'ar';
    case Indonesian = 'id';
    case Vietnamese = 'vi';

    public const DEFAULT = self::English;

    public function label(): string
    {
        return match ($this) {
            self::English => 'American',
            self::Chinese => '中文',
            self::Hindi => 'हिन्दी',
            self::Ukrainian => 'Українська',
            self::PortugueseBrazil => 'Português',
            self::Spanish => 'Español',
            self::French => 'Français',
            self::German => 'Deutsch',
            self::Italian => 'Italiano',
            self::Dutch => 'Nederlands',
            self::Polish => 'Polski',
            self::Greek => 'Ελληνικά',
            self::Japanese => '日本語',
            self::Korean => '한국어',
            self::Russian => 'Русский',
            self::Turkish => 'Türkçe',
            self::Arabic => 'العربية',
            self::Indonesian => 'Indonesia',
            self::Vietnamese => 'Tiếng Việt',
        };
    }

    public function flag(): string
    {
        return match ($this) {
            self::English => 'US',
            self::Chinese => 'CN',
            self::Hindi => 'IN',
            self::Ukrainian => 'UA',
            self::PortugueseBrazil => 'BR',
            self::Spanish => 'ES',
            self::French => 'FR',
            self::German => 'DE',
            self::Italian => 'IT',
            self::Dutch => 'NL',
            self::Polish => 'PL',
            self::Greek => 'GR',
            self::Japanese => 'JP',
            self::Korean => 'KR',
            self::Russian => 'RU',
            self::Turkish => 'TR',
            self::Arabic => 'SA',
            self::Indonesian => 'ID',
            self::Vietnamese => 'VN',
        };
    }

    public function englishName(): string
    {
        return match ($this) {
            self::English => 'English',
            self::Chinese => 'Chinese',
            self::Hindi => 'Hindi',
            self::Ukrainian => 'Ukrainian',
            self::PortugueseBrazil => 'Brazilian Portuguese',
            self::Spanish => 'Spanish',
            self::French => 'French',
            self::German => 'German',
            self::Italian => 'Italian',
            self::Dutch => 'Dutch',
            self::Polish => 'Polish',
            self::Greek => 'Greek',
            self::Japanese => 'Japanese',
            self::Korean => 'Korean',
            self::Russian => 'Russian',
            self::Turkish => 'Turkish',
            self::Arabic => 'Arabic',
            self::Indonesian => 'Indonesian',
            self::Vietnamese => 'Vietnamese',
        };
    }

    /**
     * BCP 47 tag for outbound APIs that want a regional form. Only the codes
     * Google treats as underspecified are widened.
     */
    public function bcp47(): string
    {
        return match ($this) {
            self::Chinese => 'zh-CN',
            default => $this->value,
        };
    }

    public function promptLanguage(): string
    {
        return "{$this->englishName()} ({$this->value})";
    }

    public function direction(): string
    {
        return $this === self::Arabic ? 'rtl' : 'ltr';
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(fn (self $locale) => $locale->value, self::cases());
    }

    /**
     * @return array<int, array{code: string, name: string, dir: string, flag: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $locale) => [
                'code' => $locale->value,
                'name' => $locale->label(),
                'dir' => $locale->direction(),
                'flag' => asset("images/flags/{$locale->flag()}.svg"),
            ],
            self::cases(),
        );
    }
}
