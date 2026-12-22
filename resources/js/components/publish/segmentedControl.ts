/**
 * The look of a segmented control (the Publish view switch, the calendar's
 * period picker): one group frame and one selected style.
 * Each control adds its own display, width and item height.
 */
export const segmentedGroupClass =
    'items-center gap-1 rounded-md border border-border-strong bg-card p-[3px]';

const SEGMENTED_ITEM_CLASS =
    'inline-flex items-center justify-center gap-1 rounded-sm border border-transparent px-2 text-sm font-medium transition-control';

/** An item's classes, by whether it is the selected one; the height class is the control's own (h-6 on desktop, h-9 for touch). */
export const segmentedItemClass = (
    selected: boolean,
    heightClass: string,
): string => {
    if (selected) {
        return `${SEGMENTED_ITEM_CLASS} ${heightClass} bg-primary text-primary-text dark:bg-primary-selected`;
    }

    return `${SEGMENTED_ITEM_CLASS} ${heightClass} text-muted-foreground hover:bg-accent`;
};
