export type ApplicationStatus = 'New' | 'Shortlisted' | 'Declined';

export type DecisionStatus = 'Shortlisted' | 'Declined';

export type StatusFilterValue = 'All' | ApplicationStatus;

export interface Role {
    id: number;
    name: string;
}

export interface ApplicationItem {
    id: number;
    role_id: number;
    applicant_name: string;
    status: ApplicationStatus;
    role?: Role;
    created_at: string | null;
    updated_at: string | null;
}
