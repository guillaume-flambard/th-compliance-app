import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { type Company } from '@/types/company';
import { Link, router } from '@inertiajs/react';
import {
    Building2,
    Edit,
    MoreVertical,
    Trash2,
    TrendingDown,
    TrendingUp,
    Users,
} from 'lucide-react';
import { ComplianceStatusBadge } from './compliance-status-badge';
import { RiskScoreGauge } from './risk-score-gauge';

interface CompanyCardProps {
    company: Company;
}

export function CompanyCard({ company }: CompanyCardProps) {
    const handleDelete = () => {
        if (
            confirm(
                `Are you sure you want to delete ${company.name}? This action cannot be undone.`
            )
        ) {
            router.delete(`/companies/${company.id}`);
        }
    };

    const structureTypeLabels = {
        thai_limited: 'Thai Limited',
        boi_promoted: 'BOI Promoted',
        fbl: 'Foreign Business License',
        treaty_of_amity: 'Treaty of Amity',
    };

    const totalEmployees = company.thai_employees + company.foreign_employees;
    const capitalInMillions = company.registered_capital / 1_000_000;

    return (
        <Card className="hover:border-primary/50 group relative transition-colors">
            <CardHeader>
                <div className="flex items-start justify-between">
                    <div className="flex-1 space-y-1">
                        <CardTitle className="flex items-center gap-2">
                            <Building2 className="text-muted-foreground size-5" />
                            <Link
                                href={`/companies/${company.id}`}
                                className="hover:text-primary transition-colors"
                            >
                                {company.name}
                            </Link>
                        </CardTitle>
                        <CardDescription>
                            {structureTypeLabels[company.structure_type]}
                        </CardDescription>
                    </div>

                    <DropdownMenu>
                        <DropdownMenuTrigger asChild>
                            <Button variant="ghost" size="icon" className="size-8">
                                <MoreVertical className="size-4" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem asChild>
                                <Link href={`/companies/${company.id}`}>View Details</Link>
                            </DropdownMenuItem>
                            <DropdownMenuItem asChild>
                                <Link href={`/companies/${company.id}/edit`}>
                                    <Edit className="size-4" />
                                    Edit
                                </Link>
                            </DropdownMenuItem>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem onClick={handleDelete} className="text-destructive">
                                <Trash2 className="size-4" />
                                Delete
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                </div>

                {company.tax_id && (
                    <div className="text-muted-foreground text-xs">Tax ID: {company.tax_id}</div>
                )}
            </CardHeader>

            <CardContent className="space-y-4">
                {/* Compliance Status */}
                {company.compliance_status && (
                    <div className="flex items-center justify-between">
                        <ComplianceStatusBadge status={company.compliance_status.status} />
                        <RiskScoreGauge score={company.compliance_status.risk_score} />
                    </div>
                )}

                {/* Stats Grid */}
                <div className="grid grid-cols-2 gap-4 pt-2">
                    {/* Capital */}
                    <div className="space-y-1">
                        <div className="text-muted-foreground text-xs">Registered Capital</div>
                        <div className="text-sm font-semibold">
                            {capitalInMillions >= 1
                                ? `${capitalInMillions.toFixed(1)}M THB`
                                : `${company.registered_capital.toLocaleString()} THB`}
                        </div>
                    </div>

                    {/* Employees */}
                    <div className="space-y-1">
                        <div className="text-muted-foreground flex items-center gap-1 text-xs">
                            <Users className="size-3" />
                            Employees
                        </div>
                        <div className="text-sm font-semibold">{totalEmployees} total</div>
                    </div>

                    {/* Thai Employees */}
                    <div className="space-y-1">
                        <div className="text-muted-foreground text-xs">Thai</div>
                        <div className="flex items-center gap-1 text-sm">
                            <TrendingUp className="text-green-600 dark:text-green-500 size-3" />
                            <span className="font-medium">{company.thai_employees}</span>
                        </div>
                    </div>

                    {/* Foreign Employees */}
                    <div className="space-y-1">
                        <div className="text-muted-foreground text-xs">Foreign</div>
                        <div className="flex items-center gap-1 text-sm">
                            <TrendingDown className="text-blue-600 dark:text-blue-500 size-3" />
                            <span className="font-medium">{company.foreign_employees}</span>
                        </div>
                    </div>
                </div>

                {/* Ratio Compliance */}
                <div className="border-sidebar-border/70 dark:border-sidebar-border rounded-lg border p-3">
                    <div className="flex items-center justify-between">
                        <span className="text-muted-foreground text-xs">4:1 Ratio Status</span>
                        {company.ratio_compliant ? (
                            <Badge variant="default" className="bg-green-600 text-xs">
                                Compliant
                            </Badge>
                        ) : (
                            <Badge variant="destructive" className="text-xs">
                                Non-Compliant
                            </Badge>
                        )}
                    </div>
                </div>
            </CardContent>

            <CardFooter className="gap-2">
                <Button asChild variant="outline" size="sm" className="flex-1">
                    <Link href={`/companies/${company.id}`}>View Details</Link>
                </Button>
                <Button asChild variant="ghost" size="sm" className="flex-1">
                    <Link href={`/companies/${company.id}/edit`}>
                        <Edit className="size-3" />
                        Edit
                    </Link>
                </Button>
            </CardFooter>
        </Card>
    );
}
