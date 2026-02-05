import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { type Company, type ComplianceStatus } from '@/types/company';
import { Head, Link, router } from '@inertiajs/react';
import {
    AlertCircle,
    ArrowLeft,
    Building2,
    Calendar,
    CheckCircle2,
    Edit,
    TrendingDown,
    TrendingUp,
    Users,
    Wallet,
    FileText,
    Clock,
} from 'lucide-react';
import { ComplianceStatusBadge } from './components/compliance-status-badge';
import { RiskScoreGauge } from './components/risk-score-gauge';

interface ShowCompanyProps extends SharedData {
    company: Company;
    complianceStatus: ComplianceStatus;
    recommendations: Array<{
        type: string;
        message: string;
        priority: string;
    }>;
    requiredCapital: number;
    requiredThaiEmployees: number;
    licenses: Array<{
        id: number;
        type: string;
        type_name: string;
        license_number: string | null;
        issued_at: string;
        expires_at: string;
        days_until_expiry: number;
        status: string;
        renewal_priority: string;
    }>;
    employees: Array<{
        id: number;
        name: string;
        nationality: string;
        is_thai_national: boolean;
        position_level: string;
        monthly_salary: number;
        work_permit_status: string;
        social_security_enrolled: boolean;
    }>;
    upcomingDeadlines: Array<{
        id: number;
        type: string;
        deadline_date: string;
        days_until: number;
        priority: string;
    }>;
}

export default function ShowCompany({
    company,
    complianceStatus,
    recommendations,
    requiredCapital,
    requiredThaiEmployees,
    licenses,
    employees,
    upcomingDeadlines,
}: ShowCompanyProps) {
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Companies',
            href: '/companies',
        },
        {
            title: company.name,
            href: `/companies/${company.id}`,
        },
    ];

    const structureTypeLabels = {
        thai_limited: 'Thai Limited Company',
        boi_promoted: 'BOI Promoted',
        fbl: 'Foreign Business License',
        treaty_of_amity: 'Treaty of Amity',
    };

    const totalEmployees = company.thai_employees + company.foreign_employees;
    const capitalInMillions = company.registered_capital / 1_000_000;

    const priorityColors = {
        critical: 'destructive' as const,
        high: 'secondary' as const,
        medium: 'outline' as const,
        low: 'outline' as const,
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={company.name} />

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-6">
                {/* Header */}
                <div className="flex items-start justify-between">
                    <div className="flex-1">
                        <div className="flex items-center gap-3">
                            <Building2 className="text-muted-foreground size-8" />
                            <div>
                                <h1 className="text-3xl font-bold tracking-tight">{company.name}</h1>
                                <p className="text-muted-foreground mt-1">
                                    {structureTypeLabels[company.structure_type]}
                                </p>
                            </div>
                        </div>
                        {company.tax_id && (
                            <p className="text-muted-foreground mt-2 text-sm">
                                Tax ID: {company.tax_id}
                            </p>
                        )}
                    </div>
                    <div className="flex gap-2">
                        <Button variant="outline" onClick={() => router.visit('/companies')}>
                            <ArrowLeft />
                            Back
                        </Button>
                        <Button asChild>
                            <Link href={`/companies/${company.id}/edit`}>
                                <Edit />
                                Edit Company
                            </Link>
                        </Button>
                    </div>
                </div>

                {/* Compliance Status Overview */}
                <Card>
                    <CardHeader>
                        <div className="flex items-center justify-between">
                            <div>
                                <CardTitle>Compliance Status</CardTitle>
                                <CardDescription>Overall compliance health</CardDescription>
                            </div>
                            <div className="flex items-center gap-4">
                                <ComplianceStatusBadge status={complianceStatus.status} size="lg" />
                                <RiskScoreGauge score={complianceStatus.risk_score} size="lg" />
                            </div>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <div className="grid gap-4 md:grid-cols-4">
                            <div className="flex items-center gap-3">
                                {complianceStatus.ratio_compliant ? (
                                    <CheckCircle2 className="text-green-600 dark:text-green-500 size-5" />
                                ) : (
                                    <AlertCircle className="text-red-600 dark:text-red-500 size-5" />
                                )}
                                <div>
                                    <p className="text-sm font-medium">4:1 Ratio</p>
                                    <p className="text-muted-foreground text-xs">
                                        {complianceStatus.ratio_compliant ? 'Compliant' : 'Non-compliant'}
                                    </p>
                                </div>
                            </div>

                            <div className="flex items-center gap-3">
                                {complianceStatus.capital_compliant ? (
                                    <CheckCircle2 className="text-green-600 dark:text-green-500 size-5" />
                                ) : (
                                    <AlertCircle className="text-red-600 dark:text-red-500 size-5" />
                                )}
                                <div>
                                    <p className="text-sm font-medium">Capital</p>
                                    <p className="text-muted-foreground text-xs">
                                        {complianceStatus.capital_compliant ? 'Sufficient' : 'Insufficient'}
                                    </p>
                                </div>
                            </div>

                            <div className="flex items-center gap-3">
                                {complianceStatus.hotel_license_valid ? (
                                    <CheckCircle2 className="text-green-600 dark:text-green-500 size-5" />
                                ) : (
                                    <AlertCircle className="text-red-600 dark:text-red-500 size-5" />
                                )}
                                <div>
                                    <p className="text-sm font-medium">Hotel License</p>
                                    <p className="text-muted-foreground text-xs">
                                        {complianceStatus.hotel_license_valid ? 'Valid' : 'Invalid/Missing'}
                                    </p>
                                </div>
                            </div>

                            <div className="flex items-center gap-3">
                                {complianceStatus.work_permits_valid ? (
                                    <CheckCircle2 className="text-green-600 dark:text-green-500 size-5" />
                                ) : (
                                    <AlertCircle className="text-red-600 dark:text-red-500 size-5" />
                                )}
                                <div>
                                    <p className="text-sm font-medium">Work Permits</p>
                                    <p className="text-muted-foreground text-xs">
                                        {complianceStatus.work_permits_valid ? 'All valid' : 'Issues found'}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>

                {/* Stats Grid */}
                <div className="grid gap-6 md:grid-cols-3">
                    {/* Capital */}
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-sm font-medium">Registered Capital</CardTitle>
                            <Wallet className="text-muted-foreground size-4" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">
                                {capitalInMillions >= 1
                                    ? `${capitalInMillions.toFixed(1)}M`
                                    : company.registered_capital.toLocaleString()}{' '}
                                THB
                            </div>
                            <p className="text-muted-foreground text-xs">
                                Required: {(requiredCapital / 1_000_000).toFixed(1)}M THB
                            </p>
                        </CardContent>
                    </Card>

                    {/* Employees */}
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-sm font-medium">Employees</CardTitle>
                            <Users className="text-muted-foreground size-4" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{totalEmployees}</div>
                            <div className="mt-2 flex gap-4 text-xs">
                                <div className="flex items-center gap-1">
                                    <TrendingUp className="text-green-600 dark:text-green-500 size-3" />
                                    <span>{company.thai_employees} Thai</span>
                                </div>
                                <div className="flex items-center gap-1">
                                    <TrendingDown className="text-blue-600 dark:text-blue-500 size-3" />
                                    <span>{company.foreign_employees} Foreign</span>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    {/* Required Thai Employees */}
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between pb-2">
                            <CardTitle className="text-sm font-medium">Required Thai Employees</CardTitle>
                            <Users className="text-muted-foreground size-4" />
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{requiredThaiEmployees}</div>
                            <p className="text-muted-foreground text-xs">
                                For {company.foreign_employees} foreign employee{company.foreign_employees !== 1 ? 's' : ''}
                            </p>
                        </CardContent>
                    </Card>
                </div>

                {/* Recommendations */}
                {recommendations.length > 0 && (
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                <AlertCircle className="size-5" />
                                Recommendations
                            </CardTitle>
                            <CardDescription>Actions to improve compliance</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-3">
                                {recommendations.map((rec, index) => (
                                    <div key={index} className="flex items-start gap-3">
                                        <Badge variant={priorityColors[rec.priority as keyof typeof priorityColors]}>
                                            {rec.priority}
                                        </Badge>
                                        <p className="flex-1 text-sm">{rec.message}</p>
                                    </div>
                                ))}
                            </div>
                        </CardContent>
                    </Card>
                )}

                {/* Licenses */}
                <Card>
                    <CardHeader>
                        <div className="flex items-center justify-between">
                            <div>
                                <CardTitle className="flex items-center gap-2">
                                    <FileText className="size-5" />
                                    Licenses
                                </CardTitle>
                                <CardDescription>{licenses.length} active license{licenses.length !== 1 ? 's' : ''}</CardDescription>
                            </div>
                            <Button variant="outline" size="sm" asChild>
                                <Link href={`/companies/${company.id}/licenses/create`}>Add License</Link>
                            </Button>
                        </div>
                    </CardHeader>
                    <CardContent>
                        {licenses.length === 0 ? (
                            <p className="text-muted-foreground text-center text-sm">No licenses added yet</p>
                        ) : (
                            <div className="space-y-3">
                                {licenses.map((license) => (
                                    <div key={license.id} className="border-sidebar-border/70 dark:border-sidebar-border flex items-center justify-between rounded-lg border p-3">
                                        <div className="flex-1">
                                            <p className="font-medium">{license.type_name}</p>
                                            {license.license_number && (
                                                <p className="text-muted-foreground text-xs">
                                                    #{license.license_number}
                                                </p>
                                            )}
                                        </div>
                                        <div className="flex items-center gap-3">
                                            <div className="text-right">
                                                <p className="text-xs">Expires: {license.expires_at}</p>
                                                <p className="text-muted-foreground text-xs">
                                                    {license.days_until_expiry} days
                                                </p>
                                            </div>
                                            <Badge
                                                variant={
                                                    license.status === 'valid'
                                                        ? 'default'
                                                        : license.status === 'expiring_soon'
                                                        ? 'secondary'
                                                        : 'destructive'
                                                }
                                            >
                                                {license.status.replace('_', ' ')}
                                            </Badge>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </CardContent>
                </Card>

                {/* Employees Table */}
                <Card>
                    <CardHeader>
                        <div className="flex items-center justify-between">
                            <div>
                                <CardTitle className="flex items-center gap-2">
                                    <Users className="size-5" />
                                    Employees
                                </CardTitle>
                                <CardDescription>{employees.length} employee{employees.length !== 1 ? 's' : ''}</CardDescription>
                            </div>
                            <Button variant="outline" size="sm" asChild>
                                <Link href={`/companies/${company.id}/employees/create`}>Add Employee</Link>
                            </Button>
                        </div>
                    </CardHeader>
                    <CardContent>
                        {employees.length === 0 ? (
                            <p className="text-muted-foreground text-center text-sm">No employees added yet</p>
                        ) : (
                            <div className="space-y-3">
                                {employees.map((employee) => (
                                    <div key={employee.id} className="border-sidebar-border/70 dark:border-sidebar-border flex items-center justify-between rounded-lg border p-3">
                                        <div className="flex-1">
                                            <p className="font-medium">{employee.name}</p>
                                            <p className="text-muted-foreground text-xs">
                                                {employee.position_level} • {employee.nationality}
                                            </p>
                                        </div>
                                        <div className="flex items-center gap-3">
                                            <div className="text-right">
                                                <p className="text-sm font-medium">
                                                    {employee.monthly_salary.toLocaleString()} THB
                                                </p>
                                                <p className="text-muted-foreground text-xs">
                                                    {employee.is_thai_national ? 'Thai' : 'Foreign'}
                                                </p>
                                            </div>
                                            {!employee.is_thai_national && (
                                                <Badge
                                                    variant={
                                                        employee.work_permit_status === 'valid'
                                                            ? 'default'
                                                            : 'destructive'
                                                    }
                                                >
                                                    Work Permit: {employee.work_permit_status}
                                                </Badge>
                                            )}
                                        </div>
                                    </div>
                                ))}
                            </div>
                        )}
                    </CardContent>
                </Card>

                {/* Upcoming Deadlines */}
                {upcomingDeadlines.length > 0 && (
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                <Clock className="size-5" />
                                Upcoming Deadlines
                            </CardTitle>
                            <CardDescription>Next 90 days</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-3">
                                {upcomingDeadlines.map((deadline) => (
                                    <div key={deadline.id} className="border-sidebar-border/70 dark:border-sidebar-border flex items-center justify-between rounded-lg border p-3">
                                        <div className="flex items-center gap-3">
                                            <Calendar className="text-muted-foreground size-4" />
                                            <div>
                                                <p className="font-medium">{deadline.type}</p>
                                                <p className="text-muted-foreground text-xs">
                                                    {deadline.deadline_date}
                                                </p>
                                            </div>
                                        </div>
                                        <div className="flex items-center gap-3">
                                            <p className="text-muted-foreground text-sm">
                                                {deadline.days_until} days
                                            </p>
                                            <Badge variant={priorityColors[deadline.priority as keyof typeof priorityColors]}>
                                                {deadline.priority}
                                            </Badge>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </CardContent>
                    </Card>
                )}
            </div>
        </AppLayout>
    );
}
