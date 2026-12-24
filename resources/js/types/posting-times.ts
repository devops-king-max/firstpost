export type ScheduleScoreState =
    | 'above'
    | 'below'
    | 'average'
    | 'not_enough_data'
    | 'no_channel';

/** A weekday (0 = Sunday) and a time (H:i), in the brand's time zone. */
export interface ScheduleTime {
    day: number;
    time: string;
}

export interface ScheduleScore extends ScheduleTime {
    posts: number;
    average_engagements: number | null;
    difference_percent: number | null;
    state: ScheduleScoreState;
    suggestion: ScheduleTime | null;
}
