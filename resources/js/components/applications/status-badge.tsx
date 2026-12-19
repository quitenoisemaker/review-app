import { Badge } from '@/components/ui/badge';
import { cn } from '@/lib/utils';
import type { ApplicationStatus } from '@/types/application';

interface StatusBadgeProps {
    status: ApplicationStatus;
}

const statusStyles: Record<ApplicationStatus, string> = {
    New: 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-800 dark:bg-blue-950/60 dark:text-blue-300',
    Shortlisted:
        'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300',
    Declined:
        'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-800 dark:bg-rose-950/60 dark:text-rose-300',
};

export function StatusBadge({ status }: StatusBadgeProps) {
    return (
        <Badge variant="outline" className={cn(statusStyles[status])}>
            {status}
        </Badge>
    );
}
