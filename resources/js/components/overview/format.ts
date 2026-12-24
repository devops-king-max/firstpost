import date from '@/date';
import dayjs from '@/dayjs';
import { activeLocale } from '@/language';
import { filled } from '@/lib/helpers';

export type Translate = (
    key: string,
    replacements?: Record<string, string>,
) => string;

export const NO_VALUE = '—';

const NEAR_DAYS = 7;

const inViewerZone = (value: string) =>
    dayjs
        .utc(value)
        .tz(date.getUserTimezone())
        .locale(activeLocale.value.toLowerCase());

/** "Today 19:00", "Thursday 20:00" within a week, else the day and time. */
export const nextPostLabel = (value: string | null, t: Translate): string => {
    if (!filled(value)) {
        return NO_VALUE;
    }

    const instant = inViewerZone(value);
    const time = instant.format(date.timeToken());
    const today = dayjs().tz(date.getUserTimezone()).startOf('day');
    const days = instant.startOf('day').diff(today, 'day');

    if (days === 0) {
        return t('overview.pages.today', { time });
    }

    if (days < NEAR_DAYS) {
        return `${instant.format('dddd')} ${time}`;
    }

    return `${instant.format('D MMM')} ${time}`;
};

/** A calendar day already in the viewer's zone, so it is never shifted. */
export const dayLabel = (value: string | null): string => {
    if (!filled(value)) {
        return NO_VALUE;
    }

    if (dayjs(value).year() === date.userNow().year()) {
        return date.formatMonthDay(value);
    }

    return date.formatDayMonthYear(value);
};

export const engagementLabel = (change: number | null): string => {
    if (!filled(change)) {
        return NO_VALUE;
    }

    const percent = Math.round(change);

    if (percent > 0) {
        return `▲ +${percent}%`;
    }

    if (percent < 0) {
        return `▼ −${Math.abs(percent)}%`;
    }

    return `${percent}%`;
};

export const engagementClass = (change: number | null): string => {
    if (!filled(change)) {
        return 'text-muted-foreground';
    }

    if (Math.round(change) > 0) {
        return 'text-success-text';
    }

    if (Math.round(change) < 0) {
        return 'text-destructive';
    }

    return 'text-foreground';
};
