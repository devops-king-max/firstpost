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
    channel: string | null;
    excerpt: string | null;
    permalink: string | null;
    content_type: string | null;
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
    /** The post's Page has a brand and the post is not in a content plan yet. */
    can_refresh: boolean;
    /** The content plan holding the idea made from this post. */
    refresh_url: string | null;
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
    previous_series: PerformancePreviousPoint[];
    cadence: PerformanceCadence[];
    formats: PerformanceFormat[];
    weekdays: PerformanceWeekday[];
    top_posts: PerformanceTopPost[];
    synced_at: string | null;
};

export type PerformanceChannel = {
    id: string;
    name: string;
    avatar_url: string | null;
};

export type PerformancePreviousPoint = {
    views: number | null;
    page_visits: number | null;
    engagements: number | null;
    follows: number | null;
};

export type PerformanceCadence = {
    start: string;
    posts: number;
    views: number;
    engagements: number;
};

export type PerformanceFormat = {
    type: string;
    posts: number;
    impressions: number;
    engagements: number;
    engagement_rate: number | null;
    avg_engagements: number;
};

export type GoalKey = 'posts' | 'views' | 'engagements' | 'follows';

export type GoalProgress = {
    value: number;
    target: number | null;
    pct: number | null;
};

export type GoalStatus = 'achieved' | 'on_track' | 'behind' | null;

export type PerformanceScorecard = {
    id: string;
    name: string;
    avatar_url: string | null;
    posts: number;
    views: number;
    engagements: number;
    engagement_rate: number | null;
    follows: number;
    followers: number | null;
    last_post_at: string | null;
    has_data: boolean;
    changes: Record<GoalKey, number | null>;
    progress: Record<GoalKey, GoalProgress>;
    score: number | null;
    status: GoalStatus;
};

export type PerformanceGoals = {
    metrics: Record<GoalKey, GoalProgress>;
    score: number | null;
    status: GoalStatus;
    base_days: number;
    targets: Partial<Record<GoalKey, number>>;
    channels: number;
};

export type PerformanceInsight = {
    level: 'good' | 'warn' | 'info';
    key: string;
    params: Record<string, string | number>;
};

export type LinkSourceKey =
    | 'facebook'
    | 'messenger'
    | 'instagram'
    | 'zalo'
    | 'google'
    | 'other_site'
    | 'direct';

/** Clicks on the short links of the posts, by where the visitor came from. */
export type LinkSources = {
    enabled: boolean;
    total: number;
    sources: { source: LinkSourceKey; count: number; pct: number }[];
    links: { url: string; post: string | null; clicks: number }[];
};

export type WeeklyRecap = {
    start: string;
    end: string;
    posts: number;
    viewers: number | null;
    new_contacts: number | null;
    series: { date: string; viewers: number | null }[];
};

export type PerformanceChatChartRow = {
    label: string;
    value: number | null;
    previous?: number | null;
    change?: number | null;
};

/** A chart under a chatbot answer, with numbers and labels from the server. */
export type PerformanceChatChart = {
    type: string;
    kind: 'compare' | 'line' | 'bars';
    title: string;
    unit: string | null;
    rows: PerformanceChatChartRow[];
};

export type PerformanceChatReply = {
    reply: string;
    charts: PerformanceChatChart[];
    report_url: string | null;
    review_url: string | null;
    follow_ups: string[];
};
