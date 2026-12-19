import { Check, Loader2, X } from 'lucide-react';
import { StatusBadge } from '@/components/applications/status-badge';
import { Button } from '@/components/ui/button';
import type { ApplicationItem, DecisionStatus } from '@/types/application';

interface ApplicationRowProps {
    application: ApplicationItem;
    fallbackRoleName: string;
    pendingDecision: DecisionStatus | undefined;
    onDecide: (application: ApplicationItem, status: DecisionStatus) => void;
}

export function ApplicationRow({
    application,
    fallbackRoleName,
    pendingDecision,
    onDecide,
}: ApplicationRowProps) {
    const isSubmitting = pendingDecision !== undefined;
    const canDecide = application.status === 'New';
    const roleName = application.role?.name ?? fallbackRoleName;

    return (
        <li className="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div className="flex flex-col gap-1">
                <div className="flex flex-wrap items-center gap-2.5">
                    <span className="font-medium text-foreground">
                        {application.applicant_name}
                    </span>
                    <StatusBadge status={application.status} />
                </div>
                <span className="text-sm text-muted-foreground">
                    {roleName}
                </span>
            </div>

            <div className="flex items-center gap-2">
                {canDecide ? (
                    <>
                        <Button
                            type="button"
                            size="sm"
                            disabled={isSubmitting}
                            onClick={() => onDecide(application, 'Shortlisted')}
                        >
                            {pendingDecision === 'Shortlisted' ? (
                                <>
                                    <Loader2 className="animate-spin" />
                                    Saving...
                                </>
                            ) : (
                                <>
                                    <Check />
                                    Shortlist
                                </>
                            )}
                        </Button>
                        <Button
                            type="button"
                            size="sm"
                            variant="destructive"
                            disabled={isSubmitting}
                            onClick={() => onDecide(application, 'Declined')}
                        >
                            {pendingDecision === 'Declined' ? (
                                <>
                                    <Loader2 className="animate-spin" />
                                    Saving...
                                </>
                            ) : (
                                <>
                                    <X />
                                    Decline
                                </>
                            )}
                        </Button>
                    </>
                ) : (
                    <span className="text-xs text-muted-foreground">
                        Decision recorded
                    </span>
                )}
            </div>
        </li>
    );
}
