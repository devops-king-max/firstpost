export type AiImageStatus = 'generating' | 'ready' | 'failed';

export interface AiImage {
    id: string;
    prompt: string;
    status: AiImageStatus;
    width: number;
    height: number;
    url: string | null;
    can_delete: boolean;
    created_at: string;
}

export interface AiImageSize {
    value: string;
    width: number;
    height: number;
}

export interface ScrollAiImages {
    data: AiImage[];
}
