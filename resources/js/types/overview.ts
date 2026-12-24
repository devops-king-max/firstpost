export type OverviewActionKind =
    | 'approvals'
    | 'disconnected'
    | 'failed'
    | 'missing_images';

/** One thing to act on (`App\Actions\Overview\ListThingsToActOn`). */
export interface OverviewAction {
    kind: OverviewActionKind;
    count: number;
    can_act: boolean;
    channel: { id: string; platform: string; name: string } | null;
    post_id: string | null;
    plan: { brand: string; month: string } | null;
}

/** One channel's row (`App\Actions\Overview\BuildOverviewChannels`). */
export interface OverviewChannel {
    id: string;
    platform: string;
    name: string;
    avatar_url: string | null;
    connected: boolean;
    posting_goal: number | null;
    sent_this_week: number;
    next_post_at: string | null;
    scheduled_until: string | null;
}

/** Change in engagement against the period before, by channel id. */
export type OverviewEngagement = Record<string, number | null>;
