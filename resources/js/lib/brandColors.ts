/**
 * First Post Marketing & Media brand palette, taken from the logo and the
 * brand banner: turquoise "FIRST", banana-green "POST", deep teal
 * "marketing & media", and the hot-pink stripe used as an accent.
 */
export const BRAND = {
    tealDark: '#0E8C8C',
    tealDeep: '#0B6F72',
    turquoise: '#05C9C2',
    emerald: '#01A36C',
    green: '#7AC211',
    banana: '#92C209',
    lime: '#B9D61F',
    pink: '#DF0689',
    pinkSoft: '#F7A8D2',
    blue: '#1E9BDB',
    gold: '#E2B33A',
    mint: '#7EDDD3',
    tealSoft: '#E8F7F6',
    bananaSoft: '#F3F9DD',
    pinkTint: '#FDEAF4',
} as const;

/** The banner's sweep from turquoise through emerald to banana green. */
export const BRAND_GRADIENT = `linear-gradient(90deg, ${BRAND.turquoise}, ${BRAND.emerald} 50%, ${BRAND.banana})`;

/** The same sweep ending in the pink accent, for headers that should pop. */
export const BRAND_GRADIENT_PINK = `linear-gradient(90deg, ${BRAND.tealDark}, ${BRAND.turquoise} 45%, ${BRAND.banana} 80%, ${BRAND.pink})`;

/** A two-stop SVG gradient for unovis charts (`svgDefs`), referenced as `url(#id)`. */
export const svgGradient = (
    id: string,
    from: string,
    to: string,
    vertical = true,
    fromOpacity = 1,
    toOpacity = 1,
): string =>
    `<linearGradient id="${id}" x1="0" y1="0" x2="${vertical ? 0 : 1}" y2="${vertical ? 1 : 0}">` +
    `<stop offset="0%" stop-color="${from}" stop-opacity="${fromOpacity}"/>` +
    `<stop offset="100%" stop-color="${to}" stop-opacity="${toOpacity}"/>` +
    '</linearGradient>';

/** Dark text on light swatches, white on dark ones. */
export const readableOn = (hex: string): string => {
    const value = hex.replace('#', '');
    const [r, g, b] = [0, 2, 4].map((offset) =>
        parseInt(value.slice(offset, offset + 2), 16),
    );
    const luminance = (0.299 * r + 0.587 * g + 0.114 * b) / 255;

    return luminance > 0.62 ? '#0f2e2e' : '#ffffff';
};
