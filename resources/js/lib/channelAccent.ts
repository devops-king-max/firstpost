import { Platform, type PlatformValue } from '@/types/platform';

/**
 * The left edge a calendar chip takes in its channel's brand colour. The
 * classes are written out in full so Tailwind generates them; a network
 * without a colour of its own keeps the strong border. The near-black
 * brands (Threads, TikTok) turn light on the dark ground to stay visible.
 */
const CHANNEL_ACCENTS: Partial<Record<PlatformValue, string>> = {
    [Platform.Facebook]: 'border-l-[#1877F2]',
    [Platform.Instagram]: 'border-l-[#D6336C]',
    [Platform.InstagramFacebook]: 'border-l-[#D6336C]',
    [Platform.Threads]: 'border-l-[#2B2540] dark:border-l-foreground/70',
    [Platform.LinkedIn]: 'border-l-[#0A66C2]',
    [Platform.LinkedInPage]: 'border-l-[#0A66C2]',
    [Platform.TikTok]: 'border-l-[#111827] dark:border-l-foreground/70',
};

const FALLBACK_ACCENT = 'border-l-border-strong';

export const channelAccentClass = (platform: string | null): string => {
    if (platform === null) {
        return FALLBACK_ACCENT;
    }

    return CHANNEL_ACCENTS[platform as PlatformValue] ?? FALLBACK_ACCENT;
};
