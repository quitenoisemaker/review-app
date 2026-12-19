import type { Role } from '@/types/application';

interface RoleSelectorProps {
    roles: Role[];
    selectedRoleId: number | null;
    disabled?: boolean;
    onSelectRole: (roleId: number) => void;
}

export function RoleSelector({
    roles,
    selectedRoleId,
    disabled = false,
    onSelectRole,
}: RoleSelectorProps) {
    return (
        <div className="flex flex-col gap-1.5">
            <label
                htmlFor="role-selector"
                className="text-sm font-medium text-foreground"
            >
                Role
            </label>
            <select
                id="role-selector"
                value={selectedRoleId ?? ''}
                disabled={disabled || roles.length === 0}
                onChange={(event) => onSelectRole(Number(event.target.value))}
                className="h-9 min-w-[240px] rounded-md border border-input bg-background px-3 py-1 text-sm text-foreground shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50"
            >
                {roles.length === 0 ? (
                    <option value="">No roles available</option>
                ) : (
                    roles.map((role) => (
                        <option key={role.id} value={role.id}>
                            {role.name}
                        </option>
                    ))
                )}
            </select>
        </div>
    );
}
