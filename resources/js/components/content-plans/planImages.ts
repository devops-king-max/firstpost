/**
 * Design images of a monthly plan: which files count as images, where a folder's files belong,
 * and the upload in small batches (the server takes up to 10 files per request).
 */

export const IMAGE_MAX_MB = 10;

const BATCH = 4;
const IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
const IMAGE_EXTENSIONS = /\.(jpe?g|png|webp|gif)$/i;

export interface ImageFile {
    file: File;
    /** Where the file sat in the folder that was picked or dropped, e.g. "Tháng 12/P01/1.png". */
    path: string | null;
}

export interface UploadResult {
    attached: Record<string, number>;
    loose: string[];
    full: string[];
    errors: string[];
}

export const isImage = (file: File): boolean =>
    !file.name.startsWith('.') &&
    (IMAGE_TYPES.includes(file.type) || IMAGE_EXTENSIONS.test(file.name)) &&
    file.size <= IMAGE_MAX_MB * 1024 * 1024;

const fold = (text: string): string =>
    text.normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/đ/gi, 'd');

/** "P01 - Noel" → "p1", like the server does; null when the text does not start with letters then a number. */
export const codeKey = (text: string): string | null => {
    const match = /^\s*([a-z]+)[\s_-]*0*(\d+)(?!\d)/i.exec(fold(text));

    return match ? `${match[1].toLowerCase()}${Number(match[2])}` : null;
};

/** The post code a file's folder (closest first) or file name names, among the given codes. */
export const matchCode = (path: string, codes: string[]): string | null => {
    const byKey = new Map<string, string>();
    codes.forEach((code) => {
        const key = codeKey(code);

        if (key) {
            byKey.set(key, code);
        }
    });

    const parts = path.split(/[/\\]+/).filter(Boolean);
    const file = parts.pop() ?? '';

    for (const folder of parts.reverse()) {
        const key = codeKey(folder);

        if (key && byKey.has(key)) {
            return byKey.get(key) ?? null;
        }
    }

    const key = codeKey(file.replace(/\.[^.]+$/, ''));

    return key ? (byKey.get(key) ?? null) : null;
};

/** "First Post", "first-post" and "FirstPost_T12" all fold to text that contains "firstpost". */
const brandKey = (text: string): string =>
    fold(text)
        .toLowerCase()
        .replace(/[^a-z0-9]/g, '');

/**
 * The brand a file's folders (closest first) or file name name, among the given brand names;
 * null when none is named. The longest name wins when one folder fits several.
 */
export const matchBrand = (path: string, brands: string[]): string | null => {
    const parts = path.split(/[/\\]+/).filter(Boolean);
    const file = parts.pop() ?? '';
    const keyed = brands
        .map((brand) => ({ brand, key: brandKey(brand) }))
        .filter(({ key }) => key.length >= 3)
        .sort((a, b) => b.key.length - a.key.length);

    for (const part of [...parts.reverse(), file]) {
        const folded = brandKey(part);
        const found = keyed.find(({ key }) => folded.includes(key));

        if (found) {
            return found.brand;
        }
    }

    return null;
};

/** Files from an <input type="file" webkitdirectory>, with their folder path. */
export const fromInput = (files: FileList | null): ImageFile[] =>
    Array.from(files ?? []).map((file) => ({
        file,
        path: file.webkitRelativePath || null,
    }));

const readEntries = (
    reader: FileSystemDirectoryReader,
): Promise<FileSystemEntry[]> =>
    new Promise((resolve, reject) => reader.readEntries(resolve, reject));

const walk = async (
    entry: FileSystemEntry,
    into: ImageFile[],
): Promise<void> => {
    if (entry.isFile) {
        const file = await new Promise<File>((resolve, reject) =>
            (entry as FileSystemFileEntry).file(resolve, reject),
        );
        into.push({ file, path: entry.fullPath.replace(/^\//, '') });

        return;
    }

    const reader = (entry as FileSystemDirectoryEntry).createReader();
    let batch = await readEntries(reader);

    // a directory reader hands out its entries in chunks until it returns none
    while (batch.length > 0) {
        for (const child of batch) {
            await walk(child, into);
        }

        batch = await readEntries(reader);
    }
};

/** Every file of what was dropped, folders included, with their path. */
export const fromDrop = async (
    data: DataTransfer | null,
): Promise<ImageFile[]> => {
    const entries = Array.from(data?.items ?? [])
        .map((item) => item.webkitGetAsEntry?.())
        .filter((entry): entry is FileSystemEntry => !!entry);

    if (entries.length === 0) {
        return Array.from(data?.files ?? []).map((file) => ({
            file,
            path: null,
        }));
    }

    const files: ImageFile[] = [];

    for (const entry of entries) {
        await walk(entry, files);
    }

    return files;
};

const xsrf = (): string => {
    const cookie = document.cookie
        .split('; ')
        .find((part) => part.startsWith('XSRF-TOKEN='));

    return cookie ? decodeURIComponent(cookie.slice('XSRF-TOKEN='.length)) : '';
};

const firstError = async (response: Response): Promise<string> => {
    try {
        const body = (await response.json()) as {
            message?: string;
            errors?: Record<string, string[]>;
        };

        return (
            Object.values(body.errors ?? {})[0]?.[0] ??
            body.message ??
            `HTTP ${response.status}`
        );
    } catch {
        return `HTTP ${response.status}`;
    }
};

/**
 * Uploads the images a few at a time and adds up what the server did with them.
 * Paths are sent so the server can match each file to its post; itemId attaches every file to that post.
 */
export const uploadImages = async (
    planId: string,
    images: ImageFile[],
    options: { itemId?: string; onProgress?: (done: number) => void } = {},
): Promise<UploadResult> => {
    const result: UploadResult = {
        attached: {},
        loose: [],
        full: [],
        errors: [],
    };

    for (let start = 0; start < images.length; start += BATCH) {
        const batch = images.slice(start, start + BATCH);
        const form = new FormData();

        batch.forEach(({ file, path }, index) => {
            form.append(`files[${index}]`, file, file.name);
            form.append(`paths[${index}]`, path ?? '');
        });

        if (options.itemId) {
            form.append('item_id', options.itemId);
        }

        try {
            const response = await fetch(`/content-plans/${planId}/images`, {
                method: 'POST',
                body: form,
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': xsrf(),
                },
            });

            if (!response.ok) {
                result.errors.push(await firstError(response));
            } else {
                const body = (await response.json()) as Omit<
                    UploadResult,
                    'errors'
                >;
                Object.entries(body.attached).forEach(([code, count]) => {
                    result.attached[code] =
                        (result.attached[code] ?? 0) + count;
                });
                result.loose.push(...body.loose);
                result.full.push(...body.full);
            }
        } catch (error) {
            result.errors.push(String(error));
        }

        options.onProgress?.(Math.min(start + BATCH, images.length));
    }

    return result;
};
