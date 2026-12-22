export type ApprovalItemStatus = 'pending' | 'approved' | 'rejected';

export type ApprovalKind = 'idea' | 'post' | 'plan';

export interface ApprovalChannel {
    id: string;
    name: string;
}

export interface ApprovalItem {
    key: string;
    kind: ApprovalKind;
    id: string;
    title: string | null;
    body: string;
    channels: ApprovalChannel[];
    can_decide: boolean;
    feedback_max: number;
    requester: string | null;
    requested_at: string | null;
    status: ApprovalItemStatus;
    feedback: string | null;
    edited: boolean;
    scheduled_at?: string | null;
    images: string[];
    planned_publish_at?: string | null;
    planned_time_passed?: boolean;
}
