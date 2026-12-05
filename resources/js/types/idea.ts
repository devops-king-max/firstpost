import type { InjectionKey } from 'vue';

import type { MediaItem } from '@/types/media';

export type CreateTab = 'ideas' | 'templates' | 'feeds';

export interface IdeaStage {
    id: string;
    name: string;
    ideas_count?: number;
}

export interface Idea {
    id: string;
    idea_stage_id: string | null;
    title: string | null;
    body: string | null;
    media: MediaItem[];
    label_ids: string[];
    approval_status: IdeaApprovalStatus | null;
    approval_feedback: string | null;
    approval_edited: boolean;
}

export interface IdeaLinkedPost {
    id: string;
    status: string;
    scheduled_at: string | null;
    platform: string | null;
    channel: string | null;
}

export interface IdeaCard {
    id: string;
    idea_stage_id: string | null;
    title: string | null;
    excerpt: string;
    cover: MediaItem | null;
    label_ids: string[];
    approval_status: IdeaApprovalStatus | null;
    approval_feedback: string | null;
    approval_edited: boolean;
    posts: IdeaLinkedPost[];
}

export type IdeaApprovalStatus = 'pending' | 'approved' | 'rejected';

export interface IdeaApprovalChannel {
    id: string;
    name: string;
    platform: string;
    platform_label: string;
    avatar_url: string | null;
    has_schedule: boolean;
}

export interface IdeaApprovalContext {
    approver_email: string | null;
    in_progress_stage_id: string | null;
    done_stage_id: string | null;
    channels: IdeaApprovalChannel[];
}

export type IdeasView = 'board' | 'gallery';

export type IdeaEditorState =
    | { mode: 'create'; idea_stage_id: string | null }
    | { mode: 'edit'; idea: Idea };

export interface IdeaDraft {
    title: string;
    body: string;
}

export interface IdeaLabel {
    id: string;
    name: string;
    color: string;
}

export interface IdeaFilters {
    stages: string[];
    labels: string[];
    untagged: boolean;
    unassigned: boolean;
}

export interface IdeaCardPage {
    data: IdeaCard[];
}

export const UNASSIGNED = 'unassigned';

export const columnKey = (stageId: string | null): string =>
    stageId ?? UNASSIGNED;

export interface IdeaCardActions {
    open: (card: IdeaCard) => void;
    toggle: (card: IdeaCard) => void;
    select: (card: IdeaCard) => void;
    move: (card: IdeaCard, stageId: string | null) => void;
    duplicate: (card: IdeaCard) => void;
    remove: (card: IdeaCard) => void;
    requestApproval: (card: IdeaCard) => void;
}

export const ideaApprovalKey: InjectionKey<IdeaApprovalContext> =
    Symbol('ideaApproval');

export const ideaCardActionsKey: InjectionKey<IdeaCardActions> =
    Symbol('ideaCardActions');
