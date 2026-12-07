export type ApprovalItemStatus = 'pending' | 'approved' | 'rejected';

export interface ApprovalItem {
    key: string;
    kind: 'idea' | 'post';
    id: string;
    title: string | null;
    body: string;
    channels: string[];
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
