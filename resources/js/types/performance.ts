export type PerformanceMetric = {
    value: number | null;
    previous: number | null;
    change: number | null;
};

export type PerformanceKpis = {
    has_data: boolean;
    views: PerformanceMetric;
    views_from_followers_pct: number | null;
    views_from_non_followers_pct: number | null;
    viewers: PerformanceMetric;
    viewers_estimated: boolean;
    page_visits: PerformanceMetric;
    follows: PerformanceMetric;
    unfollows: PerformanceMetric;
    net_follows: PerformanceMetric;
    followers: number | null;
    engagements: PerformanceMetric;
    reactions: PerformanceMetric;
    engagement_rate: PerformanceMetric;
    video_views: PerformanceMetric;
    video_watch_seconds: PerformanceMetric;
    new_conversations: PerformanceMetric;
};

export type PerformancePoint = {
    date: string;
    views: number | null;
    views_from_followers: number | null;
    views_from_non_followers: number | null;
    viewers: number | null;
    page_visits: number | null;
    follows: number | null;
    unfollows: number | null;
    engagements: number | null;
    posts: number;
};

export type PerformanceWeekday = {
    weekday: number;
    views: number;
    engagements: number;
    days: number;
};

export type PerformancePostLabel = {
    name: string;
    color: string | null;
    code: string | null;
};

export type PerformanceTopPost = {
    id: string;
    excerpt: string | null;
    permalink: string | null;
    thumbnail: string | null;
    published_at: string | null;
    impressions: number | null;
    reach: number | null;
    reactions: number | null;
    comments: number | null;
    shares: number | null;
    clicks: number | null;
    engagements: number | null;
    engagement_rate: number | null;
    labels: PerformancePostLabel[];
};

export type PerformanceDashboard = {
    range: {
        days: number;
        start: string;
        end: string;
        previous_start: string;
        previous_end: string;
    };
    kpis: PerformanceKpis | null;
    series: PerformancePoint[];
    weekdays: PerformanceWeekday[];
    top_posts: PerformanceTopPost[];
    synced_at: string | null;
};

export type PerformanceChannel = {
    id: string;
    name: string;
    avatar_url: string | null;
};
