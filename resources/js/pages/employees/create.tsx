import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { Head, router, useForm } from '@inertiajs/react';
import { AlertCircle, ArrowLeft, Save, Users } from 'lucide-react';
import { type FormEvent } from 'react';
import { Alert, AlertDescription } from '@/components/ui/alert';

interface CreateEmployeeProps extends SharedData {
    company: {
        id: number;
        name: string;
    };
}

export default function CreateEmployee({ company }: CreateEmployeeProps) {
    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Companies',
            href: '/companies',
        },
        {
            title: company.name,
            href: `/companies/${company.id}`,
        },
        {
            title: 'Add Employee',
            href: `/companies/${company.id}/employees/create`,
        },
    ];

    const { data, setData, post, processing, errors } = useForm({
        name: '',
        nationality: '',
        is_thai_national: true,
        position_level: 'entry',
        hired_at: '',
        work_permit_expires_at: '',
        monthly_salary: '',
        social_security_enrolled: true,
        metadata: {},
    });

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        post(`/companies/${company.id}/employees`);
    };

    const positionLevels = [
        {
            value: 'entry',
            label: 'Entry Level',
            description: 'Junior positions, basic roles',
        },
        {
            value: 'mid',
            label: 'Mid Level',
            description: 'Experienced staff',
        },
        {
            value: 'senior',
            label: 'Senior Level',
            description: 'Senior specialists',
        },
        {
            value: 'manager',
            label: 'Manager',
            description: 'Management positions',
        },
        {
            value: 'executive',
            label: 'Executive',
            description: 'C-level, directors',
        },
    ];

    const salary = parseFloat(data.monthly_salary) || 0;
    const thaiMinWage = 10890; // Minimum wage for Thai employees
    const foreignMinWage = 35000; // Minimum wage for foreign employees

    const showSalaryWarning = data.is_thai_national
        ? salary > 0 && salary < thaiMinWage
        : salary > 0 && salary < foreignMinWage;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Add Employee - ${company.name}`} />

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-6">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold tracking-tight">Add Employee</h1>
                        <p className="text-muted-foreground mt-2">{company.name}</p>
                    </div>
                    <Button
                        variant="outline"
                        onClick={() => router.visit(`/companies/${company.id}`)}
                    >
                        <ArrowLeft />
                        Back to Company
                    </Button>
                </div>

                {/* Form */}
                <form onSubmit={handleSubmit}>
                    <div className="mx-auto max-w-3xl space-y-6">
                        {/* Personal Information */}
                        <Card>
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2">
                                    <Users className="size-5" />
                                    Personal Information
                                </CardTitle>
                                <CardDescription>
                                    Employee name and nationality details
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                {/* Name */}
                                <div className="space-y-2">
                                    <Label htmlFor="name">
                                        Full Name <span className="text-destructive">*</span>
                                    </Label>
                                    <Input
                                        id="name"
                                        value={data.name}
                                        onChange={(e) => setData('name', e.target.value)}
                                        placeholder="e.g., John Doe"
                                        aria-invalid={!!errors.name}
                                    />
                                    <InputError message={errors.name} />
                                </div>

                                {/* Nationality */}
                                <div className="space-y-2">
                                    <Label htmlFor="nationality">
                                        Nationality <span className="text-destructive">*</span>
                                    </Label>
                                    <Input
                                        id="nationality"
                                        value={data.nationality}
                                        onChange={(e) => setData('nationality', e.target.value)}
                                        placeholder="e.g., Thai, USA, UK"
                                        aria-invalid={!!errors.nationality}
                                    />
                                    <InputError message={errors.nationality} />
                                </div>

                                {/* Thai National Checkbox */}
                                <div className="flex items-start space-x-3 space-y-0">
                                    <Checkbox
                                        id="is_thai_national"
                                        checked={data.is_thai_national}
                                        onCheckedChange={(checked) =>
                                            setData('is_thai_national', checked === true)
                                        }
                                    />
                                    <div className="space-y-1 leading-none">
                                        <Label htmlFor="is_thai_national" className="cursor-pointer">
                                            Thai National
                                        </Label>
                                        <p className="text-muted-foreground text-xs">
                                            Affects 4:1 ratio calculation and minimum wage requirements
                                        </p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Employment Details */}
                        <Card>
                            <CardHeader>
                                <CardTitle>Employment Details</CardTitle>
                                <CardDescription>Position and salary information</CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                {/* Position Level */}
                                <div className="space-y-2">
                                    <Label htmlFor="position_level">
                                        Position Level <span className="text-destructive">*</span>
                                    </Label>
                                    <Select
                                        value={data.position_level}
                                        onValueChange={(value) => setData('position_level', value)}
                                    >
                                        <SelectTrigger id="position_level">
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {positionLevels.map((level) => (
                                                <SelectItem key={level.value} value={level.value}>
                                                    <div className="flex flex-col">
                                                        <span className="font-medium">
                                                            {level.label}
                                                        </span>
                                                        <span className="text-muted-foreground text-xs">
                                                            {level.description}
                                                        </span>
                                                    </div>
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    <InputError message={errors.position_level} />
                                </div>

                                {/* Monthly Salary */}
                                <div className="space-y-2">
                                    <Label htmlFor="monthly_salary">
                                        Monthly Salary (THB){' '}
                                        <span className="text-destructive">*</span>
                                    </Label>
                                    <Input
                                        id="monthly_salary"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value={data.monthly_salary}
                                        onChange={(e) => setData('monthly_salary', e.target.value)}
                                        placeholder={
                                            data.is_thai_national ? '10,890' : '35,000'
                                        }
                                        aria-invalid={!!errors.monthly_salary}
                                    />
                                    <p className="text-muted-foreground text-xs">
                                        Minimum wage:{' '}
                                        {data.is_thai_national
                                            ? `${thaiMinWage.toLocaleString()} THB (Thai)`
                                            : `${foreignMinWage.toLocaleString()} THB (Foreign)`}
                                    </p>
                                    <InputError message={errors.monthly_salary} />
                                </div>

                                {/* Salary Warning */}
                                {showSalaryWarning && (
                                    <Alert variant="destructive">
                                        <AlertCircle className="size-4" />
                                        <AlertDescription>
                                            Salary below legal minimum wage for{' '}
                                            {data.is_thai_national ? 'Thai' : 'foreign'} employees
                                            ({data.is_thai_national
                                                ? thaiMinWage.toLocaleString()
                                                : foreignMinWage.toLocaleString()}{' '}
                                            THB).
                                        </AlertDescription>
                                    </Alert>
                                )}

                                {/* Dates */}
                                <div className="grid gap-4 md:grid-cols-2">
                                    <div className="space-y-2">
                                        <Label htmlFor="hired_at">Hire Date</Label>
                                        <Input
                                            id="hired_at"
                                            type="date"
                                            value={data.hired_at}
                                            onChange={(e) => setData('hired_at', e.target.value)}
                                            aria-invalid={!!errors.hired_at}
                                        />
                                        <InputError message={errors.hired_at} />
                                    </div>

                                    {!data.is_thai_national && (
                                        <div className="space-y-2">
                                            <Label htmlFor="work_permit_expires_at">
                                                Work Permit Expiry
                                            </Label>
                                            <Input
                                                id="work_permit_expires_at"
                                                type="date"
                                                value={data.work_permit_expires_at}
                                                onChange={(e) =>
                                                    setData(
                                                        'work_permit_expires_at',
                                                        e.target.value
                                                    )
                                                }
                                                aria-invalid={!!errors.work_permit_expires_at}
                                            />
                                            <InputError message={errors.work_permit_expires_at} />
                                        </div>
                                    )}
                                </div>

                                {/* Social Security */}
                                <div className="flex items-start space-x-3 space-y-0">
                                    <Checkbox
                                        id="social_security_enrolled"
                                        checked={data.social_security_enrolled}
                                        onCheckedChange={(checked) =>
                                            setData('social_security_enrolled', checked === true)
                                        }
                                    />
                                    <div className="space-y-1 leading-none">
                                        <Label
                                            htmlFor="social_security_enrolled"
                                            className="cursor-pointer"
                                        >
                                            Enrolled in Social Security
                                        </Label>
                                        <p className="text-muted-foreground text-xs">
                                            Required for compliance (5% contribution, 750 THB cap)
                                        </p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Compliance Note */}
                        <Card className="bg-muted/50">
                            <CardHeader>
                                <CardTitle className="text-sm">Automatic Updates</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <p className="text-muted-foreground text-sm">
                                    When you add this employee, the company's{' '}
                                    {data.is_thai_national ? 'Thai' : 'foreign'} employee count will
                                    be automatically updated, and the 4:1 ratio compliance will be
                                    recalculated.
                                </p>
                            </CardContent>
                        </Card>

                        {/* Actions */}
                        <div className="flex justify-end gap-3">
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => router.visit(`/companies/${company.id}`)}
                                disabled={processing}
                            >
                                Cancel
                            </Button>
                            <Button type="submit" disabled={processing}>
                                <Save />
                                {processing ? 'Adding...' : 'Add Employee'}
                            </Button>
                        </div>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
