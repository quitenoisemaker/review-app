import { Button } from '@/components/ui/button';
import type { StatusFilterValue } from '@/types/application';

interface StatusFilterProps {
    value: StatusFilterValue;
    disabled?: boolean;
    onChange: (status: StatusFilterValue) => void;
}

const STATUS_OPTIONS: StatusFilterValue[] = [
    'All',
    'New',
    'Shortlisted',
    'Declined',
];

export function StatusFilter({
    value,
    disabled = false,
    onChange,
}: StatusFilterProps) {
    return (
        <div className="flex flex-col gap-1.5">
            <span className="text-sm font-medium text-foreground">Status</span>
            <div
                className="flex flex-wrap items-center gap-2"
                role="group"
                aria-label="Filter applications by status"
            >
                {STATUS_OPTIONS.map((option) => {
                    const isActive = value === option;

                    return (
                        <Button
                            key={option}
                            type="button"
                            size="sm"
                            variant={isActive ? 'default' : 'outline'}
                            disabled={disabled}
                            aria-pressed={isActive}
                            onClick={() => onChange(option)}
                        >
                            {option}
                        </Button>
                    );
                })}
            </div>
        </div>
    );
}
