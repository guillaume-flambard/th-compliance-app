import { Badge } from '@/components/ui/badge';
import { AlertCircle, AlertTriangle, CheckCircle } from 'lucide-react';

interface ComplianceStatusBadgeProps {
    status: 'compliant' | 'needs_attention' | 'critical';
    size?: 'sm' | 'default' | 'lg';
}

export function ComplianceStatusBadge({ status, size = 'default' }: ComplianceStatusBadgeProps) {
    const statusConfig = {
        compliant: {
            label: 'Compliant',
            variant: 'default' as const,
            className: 'bg-green-600 text-white border-transparent',
            icon: CheckCircle,
        },
        needs_attention: {
            label: 'Needs Attention',
            variant: 'secondary' as const,
            className: 'bg-yellow-500 text-white border-transparent',
            icon: AlertTriangle,
        },
        critical: {
            label: 'Critical',
            variant: 'destructive' as const,
            className: '',
            icon: AlertCircle,
        },
    };

    const config = statusConfig[status];
    const Icon = config.icon;

    const sizeClasses = {
        sm: 'text-xs px-1.5 py-0.5',
        default: 'text-xs px-2 py-0.5',
        lg: 'text-sm px-2.5 py-1',
    };

    return (
        <Badge variant={config.variant} className={`${config.className} ${sizeClasses[size]}`}>
            <Icon className="mr-1 size-3" />
            {config.label}
        </Badge>
    );
}
