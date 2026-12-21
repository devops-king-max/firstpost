/**
 * Reads the name the team gives a design image, like `App\Actions\ContentPlan\Module\Image\ParseImageFileName`:
 * "LX-P17_T4-03-02_19h.png" is brand prefix LX, post P17, a Wednesday (T4), 3 February, 19:00. The server matches a
 * library image to its post by this name, so the upload warns about a name that would not parse. `ImageFileNameParityTest`
 * runs one corpus through both and keeps them equal.
 *
 * Kept free of imports on purpose: the Node harness of that test loads this file as it is.
 */

export interface ImageFileNameParts {
    prefix: string | null;
    code: string;
    /** ISO: 1 Monday … 7 Sunday. */
    weekday: number;
    day: number;
    month: number;
    hour: number;
    minute: number | null;
    slide: number | null;
}

/** Why a name does not parse. */
export type ImageFileNameFailure =
    | 'format'
    | 'weekday'
    | 'date'
    | 'hour'
    | 'minute';

/** `detail` is the part of the name at fault, for the message: "T8", "31-02", "25", "75". */
export type ImageFileNameResult =
    | { parts: ImageFileNameParts; failure: null; detail: null }
    | { parts: null; failure: ImageFileNameFailure; detail: string | null };

export type ImageFileNameTranslate = (
    key: string,
    replacements?: Record<string, string>,
) => string;

/** The days each month can have; February keeps its 29th because a name carries no year. */
const DAYS_IN_MONTH = [31, 29, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

const PATTERN =
    /^\s*(?:(?<prefix>[a-z]+)[-_\s]+)?(?<code>[a-z]+\d+)[-_\s]+(?<weekday>t[2-7]|cn)[-_\s]+(?<day>\d{1,2})[-_.](?<month>\d{1,2})[-_\s]+(?<hour>\d{1,2})h(?<minute>\d{2})?(?!\d)(?:[-_\s]*(?:slide|s)[-_\s]*(?<slide>\d+))?/i;

/** The same name with any weekday word, to tell a wrong weekday from a name that is not in the format at all. */
const WEEKDAY_PATTERN =
    /^\s*(?:(?<prefix>[a-z]+)[-_\s]+)?(?<code>[a-z]+\d+)[-_\s]+(?<weekday>[a-z]+\d*)[-_\s]+\d{1,2}[-_.]\d{1,2}[-_\s]+\d{1,2}h(?<minute>\d{2})?(?!\d)/i;

const failed = (
    failure: ImageFileNameFailure,
    detail: string | null,
): ImageFileNameResult => ({ parts: null, failure, detail });

/** PHP's `Str::ascii()` for what a file name carries: accents drop, "đ" becomes "d". */
const toAscii = (text: string): string =>
    text
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .normalize('NFD')
        .replace(/\p{M}/gu, '');

/** PHP's `pathinfo(..., PATHINFO_FILENAME)`: the last path segment without its last extension. */
const baseName = (name: string): string => {
    const segments = name.replace(/\\/g, '/').split('/');
    const last = segments[segments.length - 1];
    const dot = last.lastIndexOf('.');

    if (dot === -1) {
        return last;
    }

    return last.slice(0, dot);
};

export const parseImageFileName = (name: string): ImageFileNameResult => {
    const base = toAscii(baseName(name));
    const match = PATTERN.exec(base);

    if (match === null || match.groups === undefined) {
        const loose = WEEKDAY_PATTERN.exec(base);

        if (loose !== null && loose.groups !== undefined) {
            return failed('weekday', loose.groups.weekday.toUpperCase());
        }

        return failed('format', null);
    }

    const groups = match.groups;
    const day = Number(groups.day);
    const month = Number(groups.month);
    const hour = Number(groups.hour);
    const minuteText = groups.minute ?? '';
    const minute = minuteText === '' ? null : Number(minuteText);

    if (month < 1 || month > 12 || day < 1 || day > DAYS_IN_MONTH[month - 1]) {
        return failed('date', `${groups.day}-${groups.month}`);
    }

    if (hour > 23) {
        return failed('hour', groups.hour);
    }

    if (minute !== null && minute > 59) {
        return failed('minute', minuteText);
    }

    const weekday = groups.weekday.toLowerCase();
    const prefix = groups.prefix ?? '';
    const slide = groups.slide ?? '';

    return {
        parts: {
            prefix: prefix === '' ? null : prefix.toLowerCase(),
            code: groups.code.toLowerCase(),
            weekday: weekday === 'cn' ? 7 : Number(weekday.slice(1)) - 1,
            day,
            month,
            hour,
            minute,
            slide: slide === '' ? null : Number(slide),
        },
        failure: null,
        detail: null,
    };
};

/** The reason a name does not parse, in plain words: "T8 isn't a weekday. Use T2 to T7, or CN for Sunday." */
export const imageFileNameProblem = (
    result: ImageFileNameResult,
    t: ImageFileNameTranslate,
): string => {
    if (result.failure === null) {
        return '';
    }

    return t(`content_plans.library.name_reason_${result.failure}`, {
        value: result.detail ?? '',
    });
};
