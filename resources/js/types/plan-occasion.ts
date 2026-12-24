export interface PlanOccasion {
    id: string;
    name: string;
    date: string;
    repeats_yearly: boolean;
    note: string | null;
    brand_profile_id: string | null;
}

export interface MonthOccasion {
    name: string;
    date: string;
    note: string | null;
}
