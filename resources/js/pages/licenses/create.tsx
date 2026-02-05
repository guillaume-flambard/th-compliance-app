import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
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
import { AlertCircle, ArrowLeft, FileText, Save } from 'lucide-react';
import { type FormEvent } from 'react';
import { Alert, AlertDescription } from '@/components/ui/alert';

interface CreateLicenseProps extends SharedData {
    company: {
        id: number;
        name: string;
    };
}

export default function CreateLicense({ company }: CreateLicenseProps) {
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
            title: 'Add License',
            href: `/companies/${company.id}/licenses/create`,
        },
    ];

    const { data, setData, post, processing, errors } = useForm({
        type: 'hotel_type_1',
        license_number: '',
        issued_at: '',
        expires_at: '',
        rooms: '',
        metadata: {
            max_guests: '',
        },
    });

    const handleSubmit = (e: FormEvent) => {
        e.preventDefault();
        post(`/companies/${company.id}/licenses`);
    };

    const licenseTypes = [
        {
            value: 'hotel_type_1',
            label: 'Hotel Type 1',
            description: 'Up to 50 rooms',
        },
        {
            value: 'hotel_type_2',
            label: 'Hotel Type 2',
            description: '51-100 rooms',
        },
        {
            value: 'hotel_type_3',
            label: 'Hotel Type 3',
            description: '101-200 rooms',
        },
        {
            value: 'hotel_type_4',
            label: 'Hotel Type 4',
            description: '201+ rooms',
        },
        {
            value: 'non_hotel_accommodation',
            label: 'Non-Hotel Accommodation',
            description: '≤8 rooms, ≤30 guests (2023 reform)',
        },
        {
            value: 'work_permit',
            label: 'Work Permit',
            description: 'Foreign employee work authorization',
        },
        {
            value: 'food_license',
            label: 'Food License',
            description: 'Food service permit',
        },
        {
            value: 'liquor_license',
            label: 'Liquor License',
            description: 'Alcohol sales permit',
        },
        {
            value: 'entertainment_license',
            label: 'Entertainment License',
            description: 'Entertainment venue permit',
        },
        {
            value: 'building_permit',
            label: 'Building Permit',
            description: 'Construction authorization',
        },
    ];

    const isHotelLicense = data.type.startsWith('hotel_') || data.type === 'non_hotel_accommodation';
    const isNonHotel = data.type === 'non_hotel_accommodation';
    const rooms = parseInt(data.rooms) || 0;
    const maxGuests = parseInt(data.metadata.max_guests) || 0;

    const showRoomsWarning = isNonHotel && rooms > 8;
    const showGuestsWarning = isNonHotel && maxGuests > 30;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Add License - ${company.name}`} />

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-6">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold tracking-tight">Add License</h1>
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
                        {/* License Information */}
                        <Card>
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2">
                                    <FileText className="size-5" />
                                    License Information
                                </CardTitle>
                                <CardDescription>
                                    Select license type and enter details
                                </CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-4">
                                {/* License Type */}
                                <div className="space-y-2">
                                    <Label htmlFor="type">
                                        License Type <span className="text-destructive">*</span>
                                    </Label>
                                    <Select
                                        value={data.type}
                                        onValueChange={(value) => setData('type', value)}
                                    >
                                        <SelectTrigger id="type">
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {licenseTypes.map((type) => (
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
                                    <InputError message={errors.type} />
                                </div>

                                {/* License Number */}
                                <div className="space-y-2">
                                    <Label htmlFor="license_number">License Number</Label>
                                    <Input
                                        id="license_number"
                                        value={data.license_number}
                                        onChange={(e) =>
                                            setData('license_number', e.target.value)
                                        }
                                        placeholder="e.g., HT1-2024-001"
                                        aria-invalid={!!errors.license_number}
                                    />
                                    <InputError message={errors.license_number} />
                                </div>

                                {/* Dates */}
                                <div className="grid gap-4 md:grid-cols-2">
                                    <div className="space-y-2">
                                        <Label htmlFor="issued_at">Issue Date</Label>
                                        <Input
                                            id="issued_at"
                                            type="date"
                                            value={data.issued_at}
                                            onChange={(e) => setData('issued_at', e.target.value)}
                                            aria-invalid={!!errors.issued_at}
                                        />
                                        <InputError message={errors.issued_at} />
                                    </div>

                                    <div className="space-y-2">
                                        <Label htmlFor="expires_at">
                                            Expiry Date <span className="text-destructive">*</span>
                                        </Label>
                                        <Input
                                            id="expires_at"
                                            type="date"
                                            value={data.expires_at}
                                            onChange={(e) => setData('expires_at', e.target.value)}
                                            aria-invalid={!!errors.expires_at}
                                        />
                                        <InputError message={errors.expires_at} />
                                    </div>
                                </div>
                            </CardContent>
                        </Card>

                        {/* Hotel-Specific Details */}
                        {isHotelLicense && (
                            <Card>
                                <CardHeader>
                                    <CardTitle>Hotel Details</CardTitle>
                                    <CardDescription>
                                        Room count and guest capacity
                                    </CardDescription>
                                </CardHeader>
                                <CardContent className="space-y-4">
                                    {/* Rooms */}
                                    <div className="space-y-2">
                                        <Label htmlFor="rooms">Number of Rooms</Label>
                                        <Input
                                            id="rooms"
                                            type="number"
                                            min="0"
                                            value={data.rooms}
                                            onChange={(e) => setData('rooms', e.target.value)}
                                            placeholder="e.g., 45"
                                            aria-invalid={!!errors.rooms}
                                        />
                                        <InputError message={errors.rooms} />
                                    </div>

                                    {/* Max Guests (Non-Hotel Only) */}
                                    {isNonHotel && (
                                        <div className="space-y-2">
                                            <Label htmlFor="max_guests">
                                                Maximum Guests (Capacity)
                                            </Label>
                                            <Input
                                                id="max_guests"
                                                type="number"
                                                min="0"
                                                value={data.metadata.max_guests}
                                                onChange={(e) =>
                                                    setData('metadata', {
                                                        ...data.metadata,
                                                        max_guests: e.target.value,
                                                    })
                                                }
                                                placeholder="e.g., 24"
                                                aria-invalid={!!errors['metadata.max_guests']}
                                            />
                                            <InputError message={errors['metadata.max_guests']} />
                                        </div>
                                    )}

                                    {/* 2023 Hotel Act Warnings */}
                                    {showRoomsWarning && (
                                        <Alert variant="destructive">
                                            <AlertCircle className="size-4" />
                                            <AlertDescription>
                                                Non-hotel accommodation is limited to 8 rooms. With{' '}
                                                {rooms} rooms, you need a Hotel License instead.
                                            </AlertDescription>
                                        </Alert>
                                    )}

                                    {showGuestsWarning && (
                                        <Alert variant="destructive">
                                            <AlertCircle className="size-4" />
                                            <AlertDescription>
                                                Non-hotel accommodation is limited to 30 guests. With
                                                capacity for {maxGuests} guests, you need a Hotel
                                                License instead.
                                            </AlertDescription>
                                        </Alert>
                                    )}

                                    {isNonHotel && !showRoomsWarning && !showGuestsWarning && rooms > 0 && (
                                        <Alert>
                                            <AlertCircle className="size-4" />
                                            <AlertDescription>
                                                This qualifies as non-hotel accommodation under the 2023
                                                Hotel Act reform (≤8 rooms, ≤30 guests).
                                            </AlertDescription>
                                        </Alert>
                                    )}
                                </CardContent>
                            </Card>
                        )}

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
                                {processing ? 'Adding...' : 'Add License'}
                            </Button>
                        </div>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
