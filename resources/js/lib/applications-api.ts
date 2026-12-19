import type {
    ApplicationItem,
    ApplicationStatus,
    DecisionStatus,
    Role,
} from '@/types/application';

interface ApiCollectionResponse<T> {
    data: T[];
}

interface ApiResourceResponse<T> {
    data: T;
}

interface ApiErrorPayload {
    message?: string;
    errors?: Record<string, string[] | undefined>;
}

export class ApplicationApiError extends Error {
    public readonly status: number;

    constructor(message: string, status: number) {
        super(message);
        this.name = 'ApplicationApiError';
        this.status = status;
    }
}

async function parseErrorMessage(
    response: Response,
    fallback: string,
): Promise<string> {
    try {
        const payload = (await response.json()) as ApiErrorPayload;

        if (payload.errors) {
            const firstFieldErrors = Object.values(payload.errors).find(
                (messages) => Array.isArray(messages) && messages.length > 0,
            );

            if (firstFieldErrors && firstFieldErrors[0]) {
                return firstFieldErrors[0];
            }
        }

        if (
            typeof payload.message === 'string' &&
            payload.message.trim() !== ''
        ) {
            return payload.message;
        }
    } catch {
        // Response body was not JSON; fall back to default message.
    }

    return fallback;
}

export async function fetchRoles(signal?: AbortSignal): Promise<Role[]> {
    const response = await fetch('/api/roles', {
        method: 'GET',
        headers: {
            Accept: 'application/json',
        },
        signal,
    });

    if (!response.ok) {
        const message = await parseErrorMessage(
            response,
            'Unable to load roles. Please try refreshing the page.',
        );
        throw new ApplicationApiError(message, response.status);
    }

    const payload = (await response.json()) as ApiCollectionResponse<Role>;

    return payload.data;
}

export async function fetchApplications(
    roleId?: number | null,
    status?: ApplicationStatus,
    signal?: AbortSignal,
): Promise<ApplicationItem[]> {
    const params = new URLSearchParams();

    if (roleId !== null && roleId !== undefined) {
        params.set('role_id', String(roleId));
    }

    if (status) {
        params.set('status', status);
    }

    const queryString = params.toString();
    const url = queryString
        ? `/api/applications?${queryString}`
        : '/api/applications';

    const response = await fetch(url, {
        method: 'GET',
        headers: {
            Accept: 'application/json',
        },
        signal,
    });

    if (!response.ok) {
        const message = await parseErrorMessage(
            response,
            'Unable to load applications for the selected role.',
        );
        throw new ApplicationApiError(message, response.status);
    }

    const payload =
        (await response.json()) as ApiCollectionResponse<ApplicationItem>;

    return payload.data;
}

export async function submitApplicationDecision(
    applicationId: number,
    status: DecisionStatus,
): Promise<ApplicationItem> {
    const response = await fetch(
        `/api/applications/${applicationId}/decision`,
        {
            method: 'PATCH',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ status }),
        },
    );

    if (!response.ok) {
        const message = await parseErrorMessage(
            response,
            'Unable to save your decision. Please try again.',
        );
        throw new ApplicationApiError(message, response.status);
    }

    const payload =
        (await response.json()) as ApiResourceResponse<ApplicationItem>;

    return payload.data;
}
