/**
 * Design images: which files count as images, the files and folders picked or dropped,
 * and the upload in small batches (the server takes up to 10 files per request).
 */

import {
    store as imagesStore,
    upload as imagesUpload,
} from '@/routes/app/content-plans/images';

export const IMAGE_MAX_MB = 10;

const imagesStoreUrl = (planId: string): string => imagesStore(planId).url;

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
    /** Files left out because an image of the workspace already has their name. */
    duplicates: string[];
    errors: string[];
}

export const isImage = (file: File): boolean =>
    !file.name.startsWith('.') &&
    (IMAGE_TYPES.includes(file.type) || IMAGE_EXTENSIONS.test(file.name)) &&
    file.size <= IMAGE_MAX_MB * 1024 * 1024;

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
 * Sends the images a few at a time to the url and hands every answer to onBody; returns what went wrong.
 * Paths are sent so the server can read where each file sat in its folder.
 */
const postBatches = async <T>(
    url: string,
    images: ImageFile[],
    options: {
        itemId?: string;
        onBody: (body: T) => void;
        onProgress?: (done: number) => void;
    },
): Promise<string[]> => {
    const errors: string[] = [];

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
            const response = await fetch(url, {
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
                errors.push(await firstError(response));
            } else {
                options.onBody((await response.json()) as T);
            }
        } catch (error) {
            errors.push(String(error));
        }

        options.onProgress?.(Math.min(start + BATCH, images.length));
    }

    return errors;
};

/** Uploads the images of one plan; itemId attaches every file to that post. */
export const uploadImages = async (
    planId: string,
    images: ImageFile[],
    options: { itemId?: string; onProgress?: (done: number) => void } = {},
): Promise<UploadResult> => {
    const result: UploadResult = {
        attached: {},
        loose: [],
        full: [],
        duplicates: [],
        errors: [],
    };

    result.errors = await postBatches<Omit<UploadResult, 'errors'>>(
        imagesStoreUrl(planId),
        images,
        {
            itemId: options.itemId,
            onProgress: options.onProgress,
            onBody: (body) => {
                Object.entries(body.attached).forEach(([code, count]) => {
                    result.attached[code] =
                        (result.attached[code] ?? 0) + count;
                });
                result.loose.push(...body.loose);
                result.full.push(...body.full);
                result.duplicates.push(...body.duplicates);
            },
        },
    );

    return result;
};

/** A post the library matched images to. */
export interface LibraryAttached {
    item_id: string;
    brand: string;
    code: string;
    month: string;
    /** The post's local date and time, "2027-02-03 19:00". */
    at: string;
    count: number;
}

export interface LibraryUploadResult {
    attached: LibraryAttached[];
    loose: string[];
    full: string[];
    /** Files left out because an image of the workspace already has their name. */
    duplicates: string[];
    errors: string[];
}

/** Uploads into the library: no plan is chosen, the server matches each file by its name. */
export const uploadLibraryImages = async (
    images: ImageFile[],
    options: { onProgress?: (done: number) => void } = {},
): Promise<LibraryUploadResult> => {
    const result: LibraryUploadResult = {
        attached: [],
        loose: [],
        full: [],
        duplicates: [],
        errors: [],
    };

    result.errors = await postBatches<Omit<LibraryUploadResult, 'errors'>>(
        imagesUpload().url,
        images,
        {
            onProgress: options.onProgress,
            onBody: (body) => {
                body.attached.forEach((row) => {
                    const known = result.attached.find(
                        (item) => item.item_id === row.item_id,
                    );

                    if (known) {
                        known.count += row.count;

                        return;
                    }

                    result.attached.push({ ...row });
                });
                result.loose.push(...body.loose);
                result.full.push(...body.full);
                result.duplicates.push(...body.duplicates);
            },
        },
    );

    return result;
};
