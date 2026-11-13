<?php

declare(strict_types=1);

/**
 * Reads one custom-property block out of resources/css/app.css.
 *
 * @return array<string, string>
 */
function designTokens(string $selector): array
{
    $styles = (string) file_get_contents(resource_path('css/app.css'));

    if (preg_match('/'.preg_quote($selector, '/').'\s*\{(.*?)\n\}/s', $styles, $block) !== 1) {
        throw new InvalidArgumentException("resources/css/app.css has no {$selector} block.");
    }

    preg_match_all('/--([a-z0-9-]+):\s*(.+?);/s', $block[1], $declarations, PREG_SET_ORDER);

    $tokens = [];

    foreach ($declarations as [, $name, $value]) {
        $tokens[$name] = trim((string) preg_replace('/\s+/', ' ', $value));
    }

    return $tokens;
}

/**
 * Resolves a token to opaque RGB, following `var()` and compositing an alpha
 * colour over the block's own background.
 *
 * @param  array<string, string>  $tokens
 * @return array{0: float, 1: float, 2: float}
 */
function designTokenRgb(array $tokens, string $name): array
{
    $value = $tokens[$name] ?? throw new InvalidArgumentException("Token --{$name} is not declared.");

    if (preg_match('/^var\(--([a-z0-9-]+)\)$/', $value, $reference) === 1) {
        return designTokenRgb($tokens, $reference[1]);
    }

    if (preg_match('/^#([0-9a-f]{6})([0-9a-f]{2})?$/i', $value, $hex) !== 1) {
        throw new InvalidArgumentException("Token --{$name} is not a hex colour: {$value}");
    }

    $rgb = [
        (float) hexdec(substr($hex[1], 0, 2)),
        (float) hexdec(substr($hex[1], 2, 2)),
        (float) hexdec(substr($hex[1], 4, 2)),
    ];

    $alpha = isset($hex[2]) ? hexdec($hex[2]) / 255 : 1.0;

    if ($alpha === 1.0 || $name === 'background') {
        return $rgb;
    }

    $under = designTokenRgb($tokens, 'background');

    return [
        $rgb[0] * $alpha + $under[0] * (1 - $alpha),
        $rgb[1] * $alpha + $under[1] * (1 - $alpha),
        $rgb[2] * $alpha + $under[2] * (1 - $alpha),
    ];
}

/**
 * WCAG 2.1 relative luminance of an sRGB colour.
 *
 * @param  array{0: float, 1: float, 2: float}  $rgb
 */
function designTokenLuminance(array $rgb): float
{
    $channels = array_map(static function (float $channel): float {
        $value = $channel / 255;

        return $value <= 0.04045
            ? $value / 12.92
            : (($value + 0.055) / 1.055) ** 2.4;
    }, $rgb);

    return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * WCAG contrast ratio between two tokens of the same block.
 *
 * @param  array<string, string>  $tokens
 */
function designTokenContrast(array $tokens, string $foreground, string $background): float
{
    $luminances = [
        designTokenLuminance(designTokenRgb($tokens, $foreground)),
        designTokenLuminance(designTokenRgb($tokens, $background)),
    ];

    return (max($luminances) + 0.05) / (min($luminances) + 0.05);
}

test('the shared tokens match the design system', function () {
    $styles = file_get_contents(resource_path('css/app.css'));
    $buttons = file_get_contents(resource_path('js/components/ui/button/index.ts'));

    expect($styles)
        ->toContain('--background: #f7f3ee;')
        ->toContain('--foreground: #2b2018;')
        ->toContain('--card: #ffffff;')
        ->toContain('--muted: #fbf8f4;')
        ->toContain('--muted-foreground: #6f5a49;')
        ->toContain('--primary: #f7e6da;')
        ->toContain('--primary-foreground: #2b2018;')
        ->toContain('--primary-hover: #f1d5c4;')
        ->toContain('--primary-strong: #c2562f;')
        ->toContain('--primary-strong-foreground: #ffffff;')
        ->toContain('--primary-subtle: #fbefe6;')
        ->toContain('--primary-text: #a04420;')
        ->toContain('--ring: #c2562f;')
        ->toContain('--sidebar: #fbf8f4;')
        ->toContain('--sidebar-primary: #f7e6da;')
        ->toContain('--success: #4b8f58;')
        ->toContain('--success-subtle: #e4f0dd;')
        ->toContain('--success-text: #2f6b3d;')
        ->toContain('--color-primary-strong: var(--primary-strong);')
        ->toContain('--border: #ebe3d9;')
        ->toContain('--border-strong: #e3d8cb;')
        ->toContain('--color-success: var(--success);')
        ->toContain('--destructive-text: #8a2412;')
        ->toContain('--color-destructive-text: var(--destructive-text);')
        ->toContain('--critical: #f7b3a4;')
        ->toContain('--critical-hover: #ee8f7b;')
        ->toContain('--color-critical: var(--critical);')
        ->toContain("'Be Vietnam Pro', 'Inter', ui-sans-serif")
        ->toContain('--font-heading: var(--font-heading);')
        ->toContain('--radius: 0.875rem;')
        ->toContain('rgb(60 40 20 / 0.07)')
        ->toContain('--text-sm: 14px;')
        ->toContain('--rating: #a85808;')
        ->toContain('--rating: #facc15;')
        ->toContain('--color-rating: var(--rating);')
        // The warm B ground and its raised dark surfaces.
        ->toContain('--background: #1a1612;')
        ->toContain('--raised: #26201a;')
        ->toContain('--card: #241e19;')
        ->toContain('--popover: #2b241e;')
        ->toContain('--foreground: #f7f3ee;');

    expect($styles)->not->toContain('#fa5d19');

    expect(file_get_contents(resource_path('views/app.blade.php')))
        ->toContain('family=Be+Vietnam+Pro:wght@400;500;600;700')
        ->toContain('family=Inter:wght@400..700&family=Outfit:wght@400;500;600;700');

    expect(file_get_contents(resource_path('js/components/ui/badge/index.ts')))
        ->toContain('bg-success-subtle text-success-text');

    expect(file_get_contents(resource_path('js/components/ui/switch/Switch.vue')))
        ->toContain('data-[state=checked]:bg-primary-strong')
        ->not->toContain('bg-success');

    expect(file_get_contents(resource_path('js/components/command-palette/CommandPaletteItem.vue')))
        ->toContain('bg-primary-subtle')
        ->not->toContain('success');

    expect($buttons)
        ->toContain('bg-primary-strong text-primary-strong-foreground hover:bg-primary-text-hover')
        ->toContain('dark:bg-primary dark:text-primary-foreground dark:hover:bg-primary-hover')
        ->toContain('bg-critical text-foreground hover:bg-critical-hover')
        ->toContain('"default": "h-8 px-3"')
        ->toContain('"lg": "h-10 gap-2 px-4"');
});

test('the dark block overrides no token the light block lacks', function () {
    $light = designTokens('[data-light-theme]');
    $dark = designTokens('.dark');

    // --spacing and --tracking-normal are globals declared once on :root; they
    // are not surfaces and inherit into `.dark` unchanged.
    expect(array_keys($dark))
        ->toEqualCanonicalizing(array_diff(array_keys($light), ['spacing', 'tracking-normal']))
        ->and($dark)->toHaveKey('raised');
});

test('every text pair of the tokens keeps a 4.5:1 contrast in light and dark', function (string $selector) {
    $tokens = designTokens($selector);

    $pairs = [
        ['foreground', 'background'],
        ['foreground', 'card'],
        ['foreground', 'muted'],
        ['muted-foreground', 'background'],
        ['muted-foreground', 'card'],
        ['primary-strong-foreground', 'primary-strong'],
        ['primary-foreground', 'primary'],
        ['primary-text', 'background'],
        ['primary-text', 'card'],
        ['primary-text', 'primary-subtle'],
        ['destructive-text', 'critical-subtle'],
        ['success-text', 'success-subtle'],
        ['info-text', 'info-subtle'],
        ['destructive-foreground', 'destructive'],
        ['accent-foreground', 'accent'],
        ['secondary-foreground', 'secondary'],
        ['sidebar-foreground', 'sidebar'],
        ['tooltip-foreground', 'tooltip'],
    ];

    $belowMinimum = [];

    foreach ($pairs as [$foreground, $background]) {
        $ratio = designTokenContrast($tokens, $foreground, $background);

        if ($ratio < 4.5) {
            $belowMinimum[] = "--{$foreground} on --{$background} is ".round($ratio, 2).':1';
        }
    }

    // The failing pairs are the expectation value, so the diff names each one.
    expect($belowMinimum)->toBe([]);
})->with(['[data-light-theme]', '.dark']);

test('the accent is the ring and the light primary is its tint', function () {
    $light = designTokens('[data-light-theme]');
    $dark = designTokens('.dark');

    expect(designTokenRgb($dark, 'ring'))->toBe(designTokenRgb($dark, 'primary-strong'))
        ->and(designTokenRgb($light, 'ring'))->toBe(designTokenRgb($light, 'primary-strong'));

    // A soft fill: far lighter than the accent it is mixed from.
    expect(designTokenLuminance(designTokenRgb($light, 'primary')))
        ->toBeGreaterThan(designTokenLuminance(designTokenRgb($light, 'primary-strong')) + 0.5);
});

test('post pages use the full-width design while retaining the composer', function () {
    $posts = file_get_contents(resource_path('js/pages/publish/Index.vue'));
    $tabs = file_get_contents(resource_path('js/components/publish/PublishTabs.vue'));
    $layout = file_get_contents(resource_path('js/layouts/app/AppSidebarLayout.vue'));

    expect($posts)
        ->toContain('<AppLayout full-width>')
        ->toContain('data-testid="posts-scroll"')
        ->toContain('<PublishTabs')
        ->toContain('<PostComposerDialog');

    expect($tabs)->toContain('data-testid="posts-tabs"');

    expect($layout)
        ->toContain('<SidebarProvider v-model:open="sidebarOpen"')
        ->toContain('<GlobalPostComposer />');
});
