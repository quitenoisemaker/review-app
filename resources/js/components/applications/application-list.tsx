import { Loader2 } from 'lucide-react';
import { ApplicationRow } from '@/components/applications/application-row';
import type {
    ApplicationItem,
    DecisionStatus,
    StatusFilterValue,
} from '@/types/application';

interface ApplicationListProps {
    applications: ApplicationItem[];
    selectedRoleName: string;
    statusFilter: StatusFilterValue;
    loading: boolean;
    pendingDecisions: Record<number, DecisionStatus | undefined>;
    onDecide: (application: ApplicationItem, status: DecisionStatus) => void;
}

export function ApplicationList({
    applications,
    selectedRoleName,
    statusFilter,
    loading,
    pendingDecisions,
    onDecide,
}: ApplicationListProps) {
    if (loading) {
        return (
            <div
                className="flex items-center justify-center gap-2 py-12 text-sm text-muted-foreground"
                role="status"
                aria-live="polite"
            >
                <Loader2 className="size-4 animate-spin" />
                <span>Loading applications...</span>
            </div>
        );
    }

    if (applications.length === 0) {
        const emptyMessage =
            statusFilter === 'All'
                ? `No applications found for ${selectedRoleName || 'this role'}.`
                : `No ${statusFilter} applications found for ${selectedRoleName || 'this role'}.`;

        return (
            <div className="py-12 text-center text-sm text-muted-foreground">
                {emptyMessage}
            </div>
        );
    }

    return (
        <ul className="divide-y divide-border">
            {applications.map((application) => (
                <ApplicationRow
                    key={application.id}
                    application={application}
                    fallbackRoleName={selectedRoleName}
                    pendingDecision={pendingDecisions[application.id]}
                    onDecide={onDecide}
                />
            ))}
        </ul>
    );
}
