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
        // FirstPost: white ground, teal brand, ink text (owner pick 2026-11-18).
        ->toContain('--background: #ffffff;')
        ->toContain('--foreground: #2b2540;')
        ->toContain('--card: #ffffff;')
        ->toContain('--muted: #f8fcfc;')
        ->toContain('--muted-foreground: #5f5a75;')
        ->toContain('--primary: #e3f6f6;')
        ->toContain('--primary-foreground: #2b2540;')
        ->toContain('--primary-hover: #cdeeee;')
        // The filled button is the deep teal: white on #17a3a8 is only 3.07:1.
        ->toContain('--primary-strong: #0e7c80;')
        ->toContain('--primary-strong-foreground: #ffffff;')
        ->toContain('--primary-subtle: #f1fafa;')
        ->toContain('--primary-text: #0b6f73;')
        ->toContain('--ring: #139a9f;')
        ->toContain('--sidebar: #f7fbfb;')
        ->toContain('--sidebar-primary: #e3f6f6;')
        ->toContain('--success: #2f8a5b;')
        ->toContain('--success-subtle: #dcf5e6;')
        ->toContain('--success-text: #1f6b44;')
        ->toContain('--color-primary-strong: var(--primary-strong);')
        ->toContain('--border: #e2eeee;')
        ->toContain('--border-strong: #cbe0e0;')
        ->toContain('--color-success: var(--success);')
        ->toContain('--destructive-text: #a32615;')
        ->toContain('--color-destructive-text: var(--destructive-text);')
        ->toContain('--critical: #fcc5c9;')
        ->toContain('--critical-hover: #f9a9af;')
        ->toContain('--color-critical: var(--critical);')
        ->toContain("'Be Vietnam Pro', 'Inter', ui-sans-serif")
        ->toContain('--font-heading: var(--font-heading);')
        ->toContain('--radius: 0.375rem;')
        ->toContain('rgb(30 58 58 / 0.06)')
        ->toContain('--text-sm: 14px;')
        ->toContain('--rating: #a85808;')
        ->toContain('--rating: #facc15;')
        ->toContain('--color-rating: var(--rating);')
        // The teal dark ground and its raised surfaces.
        ->toContain('--background: #0f1a1b;')
        ->toContain('--raised: #172526;')
        ->toContain('--card: #142123;')
        ->toContain('--popover: #1a2a2c;')
        ->toContain('--foreground: #e8f3f3;');

    // Nothing of the warm B palette or the old orange survives.
    expect($styles)
        ->not->toContain('#b24d27')
        ->not->toContain('#f7f3ee')
        ->not->toContain('#1a1612')
        ->not->toContain('rgb(60 40 20');

    expect($styles)->not->toContain('#fa5d19');

    expect(file_get_contents(resource_path('views/app.blade.php')))
        ->toContain('family=Be+Vietnam+Pro:wght@400;500;600;700;800')
        ->toContain('background-color: #ffffff;')
        ->toContain('background-color: #0f1a1b;')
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
        ['subtle-foreground', 'background'],
        ['subtle-foreground', 'card'],
        ['subtle-foreground', 'sidebar'],
        ['primary-strong-foreground', 'primary-text-hover'],
        ['primary-text', 'sidebar'],
        ['sidebar-accent-foreground', 'sidebar-accent'],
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

test('the focus ring and the input edge stay visible on every surface', function (string $selector) {
    $tokens = designTokens($selector);

    $pairs = [
        ['ring', 'background'],
        ['ring', 'card'],
        ['sidebar-ring', 'sidebar'],
        ['input', 'background'],
        ['input', 'card'],
        ['input', 'muted'],
    ];

    $belowMinimum = [];

    foreach ($pairs as [$foreground, $background]) {
        $ratio = designTokenContrast($tokens, $foreground, $background);

        // WCAG 1.4.11: a control edge or focus indicator needs 3:1, not 4.5:1.
        if ($ratio < 3.0) {
            $belowMinimum[] = "--{$foreground} on --{$background} is ".round($ratio, 2).':1';
        }
    }

    expect($belowMinimum)->toBe([]);
})->with(['[data-light-theme]', '.dark']);

test('the light primary is a soft tint of the brand', function () {
    $light = designTokens('[data-light-theme]');

    // A soft fill: far lighter than the filled button it sits beside.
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
