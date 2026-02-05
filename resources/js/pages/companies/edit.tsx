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
import { type Company } from '@/types/company';
import { Head, router, useForm } from '@inertiajs/react';
import { ArrowLeft, Building2, Save } from 'lucide-react';
import { type FormEvent } from 'react';

interface EditCompanyProps extends SharedData {
    company: Company;
}

export default function EditCompany({ company }: EditCompanyProps) {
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
            title: 'Edit',
            href: `/companies/${company.id}/edit`,
        },
    ];

    const { data, setData, put, processing, errors } = useForm({
        name: company.name || '',
        tax_id: company.tax_id || '',
        registration_number: company.registration_number || '',
        registered_capital: String(company.registered_capital || '0'),
        thai_shareholders: String(company.thai_shareholders || '0'),
        foreign_shareholders: String(company.foreign_shareholders || '0'),
        structure_type: company.structure_type || 'thai_limited',
        metadata: {
            married_to_thai: company.metadata?.married_to_thai || false,
        },
    });

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        put(`/companies/${company.id}`);
    };

    const structureTypes = [
        {
            value: 'thai_limited',
            label: 'Thai Limited Company',
            description: 'Standard Thai company (majority Thai ownership)',
        },
        {
            value: 'boi_promoted',
            label: 'BOI Promoted',
            description: 'Board of Investment promoted company',
        },
        {
            value: 'fbl',
            label: 'Foreign Business License',
            description: 'Foreign Business License holder',
        },
        {
            value: 'treaty_of_amity',
            label: 'Treaty of Amity',
            description: 'US Treaty of Amity company',
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Edit ${company.name}`} />

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-6">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold tracking-tight">Edit Company</h1>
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
                        {/* Basic Information */}
                        <Card>
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2">
                                    <Building2 className="size-5" />
                                    Basic Information
                                </CardTitle>
                                <CardDescription>
                                    Company name and registration details
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                {/* Company Name */}
                                <div className="space-y-2">
                                    <Label htmlFor="name">
                                        Company Name <span className="text-destructive">*</span>
                                    </Label>
                                    <Input
                                        id="name"
                                        value={data.name}
                                        onChange={(e) => setData('name', e.target.value)}
                                        placeholder="e.g., Thai Hotel Co., Ltd."
                                        aria-invalid={!!errors.name}
                                    />
                                    <InputError message={errors.name} />
                                </div>

                                <div className="grid gap-4 md:grid-cols-2">
                                    {/* Tax ID */}
                                    <div className="space-y-2">
                                        <Label htmlFor="tax_id">Tax ID (13 digits)</Label>
                                        <Input
                                            id="tax_id"
                                            value={data.tax_id}
                                            onChange={(e) => setData('tax_id', e.target.value)}
                                            placeholder="1234567890123"
                                            maxLength={13}
                                            aria-invalid={!!errors.tax_id}
                                        />
                                        <InputError message={errors.tax_id} />
                                    </div>

                                    {/* Registration Number */}
                                    <div className="space-y-2">
                                        <Label htmlFor="registration_number">
                                            Registration Number
                                        </Label>
                                        <Input
                                            id="registration_number"
                                            value={data.registration_number}
                                            onChange={(e) =>
                                                setData('registration_number', e.target.value)
                                            }
                                            placeholder="0105..."
                                            aria-invalid={!!errors.registration_number}
                                        />
                                        <InputError message={errors.registration_number} />
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Structure Type */}
                        <Card>
                            <CardHeader>
                                <CardTitle>Company Structure</CardTitle>
                                <CardDescription>
                                    Select your company type and ownership structure
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                {/* Structure Type Selection */}
                                <div className="space-y-2">
                                    <Label htmlFor="structure_type">
                                        Structure Type <span className="text-destructive">*</span>
                                    </Label>
                                    <Select
                                        value={data.structure_type}
                                        onValueChange={(value) => setData('structure_type', value as 'thai_limited' | 'boi_promoted' | 'fbl' | 'treaty_of_amity')}
                                    >
                                        <SelectTrigger id="structure_type">
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {structureTypes.map((type) => (
                                                <SelectItem key={type.value} value={type.value}>
                                                    <div className="flex flex-col">
                                                        <span className="font-medium">
                                                            {type.label}
                                                        </span>
                                                        <span className="text-muted-foreground text-xs">
                                                            {type.description}
                                                        </span>
                                                    </div>
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    <InputError message={errors.structure_type} />
                                </div>

                                {/* Shareholders */}
                                <div className="grid gap-4 md:grid-cols-2">
                                    <div className="space-y-2">
                                        <Label htmlFor="thai_shareholders">
                                            Thai Shareholders{' '}
                                            <span className="text-destructive">*</span>
                                        </Label>
                                        <Input
                                            id="thai_shareholders"
                                            type="number"
                                            min="0"
                                            value={data.thai_shareholders}
                                            onChange={(e) =>
                                                setData('thai_shareholders', e.target.value)
                                            }
                                            aria-invalid={!!errors.thai_shareholders}
                                        />
                                        <InputError message={errors.thai_shareholders} />
                                    </div>

                                    <div className="space-y-2">
                                        <Label htmlFor="foreign_shareholders">
                                            Foreign Shareholders{' '}
                                            <span className="text-destructive">*</span>
                                        </Label>
                                        <Input
                                            id="foreign_shareholders"
                                            type="number"
                                            min="0"
                                            value={data.foreign_shareholders}
                                            onChange={(e) =>
                                                setData('foreign_shareholders', e.target.value)
                                            }
                                            aria-invalid={!!errors.foreign_shareholders}
                                        />
                                        <InputError message={errors.foreign_shareholders} />
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Capital & Special Considerations */}
                        <Card>
                            <CardHeader>
                                <CardTitle>Registered Capital & Special Cases</CardTitle>
                                <CardDescription>
                                    Capital requirements and ratio exemptions
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                {/* Registered Capital */}
                                <div className="space-y-2">
                                    <Label htmlFor="registered_capital">
                                        Registered Capital (THB){' '}
                                        <span className="text-destructive">*</span>
                                    </Label>
                                    <Input
                                        id="registered_capital"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value={data.registered_capital}
                                        onChange={(e) =>
                                            setData('registered_capital', e.target.value)
                                        }
                                        placeholder="2000000"
                                        aria-invalid={!!errors.registered_capital}
                                    />
                                    <p className="text-muted-foreground text-xs">
                                        Minimum 2,000,000 THB per foreign employee
                                    </p>
                                    <InputError message={errors.registered_capital} />
                                </div>

                                {/* Married to Thai */}
                                <div className="flex items-start space-x-3 space-y-0">
                                    <Checkbox
                                        id="married_to_thai"
                                        checked={data.metadata.married_to_thai}
                                        onCheckedChange={(checked) =>
                                            setData('metadata', {
                                                ...data.metadata,
                                                married_to_thai: checked === true,
                                            })
                                        }
                                    />
                                    <div className="space-y-1 leading-none">
                                        <Label
                                            htmlFor="married_to_thai"
                                            className="cursor-pointer"
                                        >
                                            Foreign shareholder married to Thai national
                                        </Label>
                                        <p className="text-muted-foreground text-xs">
                                            If checked, 2:1 ratio applies instead of 4:1
                                        </p>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Current Employee Info */}
                        <Card className="bg-muted/50">
                            <CardHeader>
                                <CardTitle className="text-sm">Current Employee Counts</CardTitle>
                                <CardDescription>
                                    Employee counts are managed separately
                                </CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div className="grid gap-4 md:grid-cols-2">
                                    <div>
                                        <p className="text-muted-foreground text-xs">Thai Employees</p>
                                        <p className="text-2xl font-bold">{company.thai_employees}</p>
                                    </div>
                                    <div>
                                        <p className="text-muted-foreground text-xs">
                                            Foreign Employees
                                        </p>
                                        <p className="text-2xl font-bold">
                                            {company.foreign_employees}
                                        </p>
                                    </div>
                                </div>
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
                                {processing ? 'Saving...' : 'Save Changes'}
                            </Button>
                        </div>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
