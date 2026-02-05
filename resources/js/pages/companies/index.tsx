import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { type Company } from '@/types/company';
import { Head, Link, usePage } from '@inertiajs/react';
import { Building2, Plus } from 'lucide-react';
import { CompanyCard } from './components/company-card';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Companies',
        href: '/companies',
    },
];

interface CompaniesIndexProps extends SharedData {
    companies: Company[];
}

export default function CompaniesIndex() {
    const { companies } = usePage<CompaniesIndexProps>().props;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Companies" />

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-6">
                {/* Header */}
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-3xl font-bold tracking-tight">Companies</h1>
                        <p className="text-muted-foreground mt-2">
                            Manage your Thai companies and compliance status
                        </p>
                    </div>
                    <Button asChild>
                        <Link href="/companies/create">
                            <Plus />
                            Add Company
                        </Link>
                    </Button>
                </div>

                {/* Companies Grid */}
                {companies.length === 0 ? (
                    <div className="border-sidebar-border/70 dark:border-sidebar-border flex min-h-[400px] flex-col items-center justify-center rounded-xl border border-dashed">
                        <Building2 className="text-muted-foreground mb-4 size-12" />
                        <h3 className="mb-2 text-lg font-semibold">No companies yet</h3>
                        <p className="text-muted-foreground mb-6 text-center text-sm">
                            Get started by adding your first Thai company to track compliance
                        </p>
                        <Button asChild>
                            <Link href="/companies/create">
                                <Plus />
                                Add Your First Company
                            </Link>
                        </Button>
                    </div>
                ) : (
                    <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                        {companies.map((company) => (
                            <CompanyCard key={company.id} company={company} />
                        ))}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}
