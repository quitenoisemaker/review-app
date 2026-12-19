import { Head } from '@inertiajs/react';
import { AlertCircle, CheckCircle2 } from 'lucide-react';
import { useEffect, useState } from 'react';
import { ApplicationList } from '@/components/applications/application-list';
import { RoleSelector } from '@/components/applications/role-selector';
import { StatusFilter } from '@/components/applications/status-filter';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    ApplicationApiError,
    fetchApplications,
    fetchRoles,
    submitApplicationDecision,
} from '@/lib/applications-api';
import type {
    ApplicationItem,
    DecisionStatus,
    Role,
    StatusFilterValue,
} from '@/types/application';

interface FeedbackState {
    type: 'success' | 'error';
    message: string;
}

export default function ApplicationsIndex() {
    const [roles, setRoles] = useState<Role[]>([]);
    const [selectedRoleId, setSelectedRoleId] = useState<number | null>(null);
    const [statusFilter, setStatusFilter] = useState<StatusFilterValue>('All');
    const [applications, setApplications] = useState<ApplicationItem[]>([]);
    const [loadingRoles, setLoadingRoles] = useState<boolean>(true);
    const [loadingApplications, setLoadingApplications] =
        useState<boolean>(false);
    const [pendingDecisions, setPendingDecisions] = useState<
        Record<number, DecisionStatus | undefined>
    >({});
    const [feedback, setFeedback] = useState<FeedbackState | null>(null);

    useEffect(() => {
        const controller = new AbortController();

        async function loadRoles() {
            setLoadingRoles(true);
            setFeedback(null);

            try {
                const loadedRoles = await fetchRoles(controller.signal);
                setRoles(loadedRoles);

                if (loadedRoles.length > 0) {
                    setSelectedRoleId(loadedRoles[0].id);
                }
            } catch (error) {
                if (
                    error instanceof DOMException &&
                    error.name === 'AbortError'
                ) {
                    return;
                }

                const message =
                    error instanceof ApplicationApiError
                        ? error.message
                        : 'Unable to load roles. Please refresh the page and try again.';

                setFeedback({ type: 'error', message });
            } finally {
                setLoadingRoles(false);
            }
        }

        void loadRoles();

        return () => {
            controller.abort();
        };
    }, []);

    useEffect(() => {
        if (selectedRoleId === null) {
            setApplications([]);
            return;
        }

        const roleId = selectedRoleId;
        const controller = new AbortController();

        async function loadApplications() {
            setLoadingApplications(true);

            try {
                const statusParam =
                    statusFilter === 'All' ? undefined : statusFilter;
                const loadedApplications = await fetchApplications(
                    roleId,
                    statusParam,
                    controller.signal,
                );
                setApplications(loadedApplications);
            } catch (error) {
                if (
                    error instanceof DOMException &&
                    error.name === 'AbortError'
                ) {
                    return;
                }

                const message =
                    error instanceof ApplicationApiError
                        ? error.message
                        : 'Unable to load applications. Please try again.';

                setFeedback({ type: 'error', message });
            } finally {
                setLoadingApplications(false);
            }
        }

        void loadApplications();

        return () => {
            controller.abort();
        };
    }, [selectedRoleId, statusFilter]);

    const selectedRole =
        roles.find((role) => role.id === selectedRoleId) ?? null;

    function handleSelectRole(roleId: number) {
        setSelectedRoleId(roleId);
        setFeedback(null);
    }

    function handleStatusFilterChange(nextFilter: StatusFilterValue) {
        setStatusFilter(nextFilter);
        setFeedback(null);
    }

    async function handleDecide(
        application: ApplicationItem,
        targetStatus: DecisionStatus,
    ) {
        if (pendingDecisions[application.id] !== undefined) {
            return;
        }

        setPendingDecisions((current) => ({
            ...current,
            [application.id]: targetStatus,
        }));
        setFeedback(null);

        try {
            const confirmedApplication = await submitApplicationDecision(
                application.id,
                targetStatus,
            );

            setApplications((current) => {
                if (
                    statusFilter !== 'All' &&
                    confirmedApplication.status !== statusFilter
                ) {
                    return current.filter(
                        (item) => item.id !== confirmedApplication.id,
                    );
                }

                return current.map((item) =>
                    item.id === confirmedApplication.id
                        ? confirmedApplication
                        : item,
                );
            });

            setFeedback({
                type: 'success',
                message: `${confirmedApplication.applicant_name} was marked as ${confirmedApplication.status}.`,
            });
        } catch (error) {
            const message =
                error instanceof ApplicationApiError
                    ? error.message
                    : 'Failed to save your decision. The last saved status has been preserved.';

            setFeedback({
                type: 'error',
                message,
            });
        } finally {
            setPendingDecisions((current) => {
                const next = { ...current };
                delete next[application.id];
                return next;
            });
        }
    }

    const isLoading = loadingRoles || loadingApplications;

    return (
        <>
            <Head title="Applicant Review Queue" />
            <div className="min-h-screen bg-muted/30 px-4 py-8 sm:px-6 lg:px-8">
                <main className="mx-auto flex w-full max-w-4xl flex-col gap-6">
                    <header className="flex flex-col gap-1">
                        <h1 className="text-2xl font-semibold tracking-tight text-foreground">
                            Applicant Review Queue
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            Select a role, filter applicants by status, and
                            record review decisions for new applications.
                        </p>
                    </header>

                    <Card>
                        <CardHeader className="border-b border-border pb-6">
                            <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                                <RoleSelector
                                    roles={roles}
                                    selectedRoleId={selectedRoleId}
                                    disabled={loadingRoles}
                                    onSelectRole={handleSelectRole}
                                />
                                <StatusFilter
                                    value={statusFilter}
                                    disabled={
                                        loadingRoles || selectedRoleId === null
                                    }
                                    onChange={handleStatusFilterChange}
                                />
                            </div>
                        </CardHeader>

                        <CardContent className="flex flex-col gap-4 pt-6">
                            {feedback && (
                                <Alert
                                    variant={
                                        feedback.type === 'error'
                                            ? 'destructive'
                                            : 'default'
                                    }
                                    className={
                                        feedback.type === 'success'
                                            ? 'border-emerald-200 bg-emerald-50 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200'
                                            : 'border-destructive/40 bg-destructive/10 text-destructive'
                                    }
                                >
                                    {feedback.type === 'error' ? (
                                        <AlertCircle />
                                    ) : (
                                        <CheckCircle2 />
                                    )}
                                    <AlertTitle>
                                        {feedback.type === 'error'
                                            ? 'Could not complete request'
                                            : 'Decision saved'}
                                    </AlertTitle>
                                    <AlertDescription
                                        className={
                                            feedback.type === 'error'
                                                ? 'text-destructive'
                                                : 'text-emerald-800 dark:text-emerald-300'
                                        }
                                    >
                                        {feedback.message}
                                    </AlertDescription>
                                </Alert>
                            )}

                            <div className="flex items-center justify-between">
                                <div>
                                    <CardTitle className="text-base">
                                        {selectedRole
                                            ? selectedRole.name
                                            : 'Applications'}
                                    </CardTitle>
                                    <CardDescription>
                                        {isLoading
                                            ? 'Fetching applicants...'
                                            : `${applications.length} ${applications.length === 1 ? 'applicant' : 'applicants'} shown`}
                                    </CardDescription>
                                </div>
                            </div>

                            <div className="overflow-hidden rounded-lg border border-border bg-background">
                                <ApplicationList
                                    applications={applications}
                                    selectedRoleName={selectedRole?.name ?? ''}
                                    statusFilter={statusFilter}
                                    loading={isLoading}
                                    pendingDecisions={pendingDecisions}
                                    onDecide={handleDecide}
                                />
                            </div>
                        </CardContent>
                    </Card>
                </main>
            </div>
        </>
    );
}
