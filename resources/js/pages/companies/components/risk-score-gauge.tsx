import { cn } from '@/lib/utils';
import { Shield, ShieldAlert, ShieldCheck } from 'lucide-react';

interface RiskScoreGaugeProps {
    score: number;
    size?: 'sm' | 'default' | 'lg';
    showLabel?: boolean;
}

export function RiskScoreGauge({ score, size = 'default', showLabel = true }: RiskScoreGaugeProps) {
    const getRiskLevel = (riskScore: number) => {
        if (riskScore === 0) return 'none';
        if (riskScore < 30) return 'low';
        if (riskScore < 50) return 'medium';
        if (riskScore < 75) return 'high';
        return 'critical';
    };

    const getRiskColor = (level: string) => {
        switch (level) {
            case 'none':
                return 'text-green-600 dark:text-green-500';
            case 'low':
                return 'text-blue-600 dark:text-blue-500';
            case 'medium':
                return 'text-yellow-600 dark:text-yellow-500';
            case 'high':
                return 'text-orange-600 dark:text-orange-500';
            case 'critical':
                return 'text-red-600 dark:text-red-500';
            default:
                return 'text-muted-foreground';
        }
    };

    const getRiskIcon = (level: string) => {
        switch (level) {
            case 'none':
                return ShieldCheck;
            case 'low':
                return ShieldCheck;
            case 'medium':
                return Shield;
            case 'high':
                return ShieldAlert;
            case 'critical':
                return ShieldAlert;
            default:
                return Shield;
        }
    };

    const level = getRiskLevel(score);
    const color = getRiskColor(level);
    const Icon = getRiskIcon(level);

    const sizeClasses = {
        sm: 'size-4',
        default: 'size-5',
        lg: 'size-6',
    };

    const textSizeClasses = {
        sm: 'text-xs',
        default: 'text-sm',
        lg: 'text-base',
    };

    return (
        <div className="flex items-center gap-2">
            <Icon className={cn(sizeClasses[size], color)} />
            {showLabel && (
                <div className="flex flex-col">
                    <span className={cn('font-semibold', textSizeClasses[size], color)}>
                        {score}
                    </span>
                    <span className="text-muted-foreground text-[10px] leading-none">
                        Risk Score
                    </span>
                </div>
            )}
        </div>
    );
}
