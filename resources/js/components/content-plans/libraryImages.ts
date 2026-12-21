/**
 * The image library: the shapes the page receives and the short texts built from them.
 */
import type { LibraryAttached } from '@/components/content-plans/planImages';

export type Translate = (
    key: string,
    replacements?: Record<string, string>,
) => string;

/** The post an image is attached to; `at` is its local date and time, "03/02 19:00". */
export interface LibraryImageItem {
    id: string;
    code: string;
    at: string | null;
}

/** The brand and month an image is listed under; `unsorted` holds images that sit in no plan. */
export interface LibraryImageGroup {
    key: string;
    brand: string;
    month: string | null;
}

export interface LibraryImage {
    id: string;
    url: string;
    name: string;
    path: string | null;
    width: number | null;
    height: number | null;
    size: number;
    /** The post is published: its images can no longer change. */
    locked: boolean;
    item: LibraryImageItem | null;
    group: LibraryImageGroup;
}

/** The images the page has loaded so far (Inertia's scroll prop). */
export interface LibraryImagePage {
    data: LibraryImage[];
    meta: { hasNextPage: boolean };
}

export interface LibraryFilters {
    q: string;
    brand: string;
    month: string;
    status: string;
}

export interface LibraryBrand {
    id: string;
    name: string;
}

/** The images of one brand's plan for one month; a group with no month holds images that sit in no plan. */
export interface LibraryGroup {
    key: string;
    brand: string;
    month: string | null;
    images: LibraryImage[];
}

/** A post that can still take images. */
export interface LibraryPost {
    id: string;
    brand: string;
    month: string;
    code: string;
    at: string | null;
}

export const BRAND_NONE = 'none';

export const STATUS_ATTACHED = 'attached';

export const STATUS_WAITING = 'waiting';

export interface LibraryCounts {
    total: number;
    waiting: number;
}

/** "2027-02" → "02/2027". */
export const monthLabel = (month: string): string =>
    `${month.slice(5, 7)}/${month.slice(0, 4)}`;

export const postLabel = (post: LibraryPost): string => {
    const parts = [post.brand, monthLabel(post.month), post.code];

    if (post.at) {
        parts.push(post.at);
    }

    return parts.join(' · ');
};

export const groupTitle = (group: LibraryGroup, $t: Translate): string => {
    if (group.month === null) {
        return $t('content_plans.library.unsorted');
    }

    return `${group.brand} · ${monthLabel(group.month)}`;
};

/** "Luxe Hotel · P17 · 03/02 19:00: 2 images" for a post the upload filled. */
export const attachedLine = (row: LibraryAttached, $t: Translate): string =>
    $t('content_plans.library.result_post', {
        brand: row.brand,
        code: row.code,
        time:
            row.at.slice(8, 10) +
            '/' +
            row.at.slice(5, 7) +
            ' ' +
            row.at.slice(11),
        count: String(row.count),
    });

export const attachedTo = (item: LibraryImageItem, $t: Translate): string =>
    $t('content_plans.library.attached_to', {
        code: item.code,
        time: item.at ?? '',
    });

/** The loaded images in their order, split into the group headers (brand · month) they sit under. */
export const groupImages = (images: LibraryImage[]): LibraryGroup[] => {
    const groups: LibraryGroup[] = [];

    images.forEach((image) => {
        const last = groups[groups.length - 1];

        if (last !== undefined && last.key === image.group.key) {
            last.images.push(image);

            return;
        }

        groups.push({ ...image.group, images: [image] });
    });

    return groups;
};
