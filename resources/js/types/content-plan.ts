export interface PlanPillar {
    code: string;
    name: string;
    color: string;
    share?: number | null;
}

export interface PlanItem {
    id: string;
    code: string;
    publish_cell: string;
    publish_local: string | null;
    pillar: string | null;
    status: string;
    angle: string | null;
    hook: string | null;
    image_text: string | null;
    caption_points: string | null;
    cta: string | null;
    why_now: string | null;
    notes: string | null;
    post_url: string | null;
    boss_approved: boolean;
    boss_feedback: string | null;
    caption: string | null;
    hashtags: string | null;
    writable: boolean;
    captions: PlanCaptionVersion[];
    images: PlanImage[];
    can_attach: boolean;
    publish: PlanItemPublish;
}

export interface PlanItemPublish {
    problems: string[];
    attempts: number;
    max_attempts: number;
    error: string | null;
    next_attempt: string | null;
    published_at: string | null;
}

export interface PlanImage {
    id: string;
    url: string;
    name: string;
    path: string | null;
    width: number | null;
    height: number | null;
    size: number;
}

export interface PlanCaptionVersion {
    id: string;
    version: number;
    source: 'ai' | 'manual';
    caption: string;
    hashtags: string | null;
    guidance: string | null;
    created_at: string | null;
}

export interface PlanGroup {
    week: { id: string; label: string } | null;
    items: PlanItem[];
}

export interface PlanProps {
    id: string;
    title: string;
    progress: {
        total: number;
        approved: number;
        written: number;
        with_images: number;
        scheduled: number;
        published: number;
    };
    loose_images: PlanImage[];
    publish: {
        ready: number;
        dry_run: boolean;
        page: string | null;
        timezone: string;
    };
    ai: { generating: boolean; error: string | null; drafts: number };
    review: PlanReview;
    writing: { running: boolean; error: string | null; missing: number };
    proposals: PlanProposal[];
    groups: PlanGroup[];
}

/** An idea the AI proposed that the team has not picked yet. */
export interface PlanProposal {
    id: string;
    publish_cell: string;
    publish_local: string | null;
    pillar: string | null;
    hook: string | null;
    angle: string | null;
    caption_points: string | null;
}

export interface PlanBrand {
    id: string;
    name: string;
    pillars: PlanPillar[];
    has_sheet: boolean;
    timezone: string;
}

export interface PlanStatus {
    value: string;
    label: string;
}

export interface PlanReviewRound {
    id: string;
    round: number;
    state: 'waiting' | 'answered' | 'expired' | 'replaced';
    approver: string;
    sent_at: string;
    expires_at: string;
    submitted_at: string | null;
    url: string | null;
    items: {
        code: string;
        hook: string | null;
        approved: boolean | null;
        feedback: string | null;
    }[];
}

export interface PlanReview {
    sendable: number;
    /** Posts not approved yet, finished or not; the ones without caption or images cannot be sent. */
    waiting: number;
    approver: string | null;
    rounds: PlanReviewRound[];
}

/** The same month's plan of another brand: where a folder that names that brand sends its images. */
export interface OtherBrandPlan {
    id: string;
    brand: string;
    items: { code: string; hook: string | null; can_attach: boolean }[];
}
