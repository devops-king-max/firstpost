import type { PlanItem, PlanStatus } from '@/types/content-plan';

/** Statuses only the boss review can give; nobody filling the table picks them. */
const BOSS_STATUSES = ['pending_review', 'approved', 'needs_changes'];

/** Statuses a post has once the boss approved it. */
const APPROVED_STATUSES = [
    'approved',
    'written',
    'has_media',
    'scheduled',
    'published',
    'failed',
];

export const statusLocked = (
    item: PlanItem | null,
    status: PlanStatus['value'],
): boolean => {
    if (!item || item.status === status) {
        return false;
    }

    if (BOSS_STATUSES.includes(status)) {
        return true;
    }

    if (APPROVED_STATUSES.includes(item.status)) {
        return false;
    }

    return APPROVED_STATUSES.includes(status);
};
