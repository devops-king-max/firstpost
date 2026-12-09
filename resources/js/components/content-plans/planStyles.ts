export const STATUS_STYLE: Record<string, string> = {
    ai_draft:
        'bg-violet-100 text-violet-800 dark:bg-violet-500/20 dark:text-violet-200',
    planned:
        'bg-slate-100 text-slate-700 dark:bg-slate-500/20 dark:text-slate-200',
    pending_review:
        'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-200',
    needs_changes:
        'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-200',
    approved:
        'bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-200',
    written: 'bg-teal-100 text-teal-800 dark:bg-teal-500/20 dark:text-teal-200',
    has_media:
        'bg-cyan-100 text-cyan-800 dark:bg-cyan-500/20 dark:text-cyan-200',
    scheduled: 'bg-sky-100 text-sky-800 dark:bg-sky-500/20 dark:text-sky-200',
    published: 'bg-green-600 text-white',
    failed: 'bg-red-600 text-white',
};

/** A darker shade of a pastel pillar colour, for borders and text. */
export const strongColor = (hex: string): string => {
    const value = hex.replace('#', '');
    const channel = (offset: number): number =>
        Math.round(parseInt(value.slice(offset, offset + 2), 16) * 0.55);

    return `rgb(${channel(0)}, ${channel(2)}, ${channel(4)})`;
};
