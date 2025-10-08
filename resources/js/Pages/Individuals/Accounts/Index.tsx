import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, Account } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import IndividualsLayout from '@/Layouts/Individuals/Layout';
import { AccountsTable } from '@/components/Accounts/AccountsTable';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Individuals',
        href: '/individuals',
    },
    {
        title: 'Accounts',
        href: '',
    },
];

export default function Index() {
    const { individual, accounts } = usePage<{ accounts: Account[] }>().props;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Accounts" />

            <IndividualsLayout individual={individual}>
                <Card>
                    <CardContent className="px-0">
                        <AccountsTable
                            accounts={accounts}
                            entityType="individuals"
                            entityId={individual.id}
                        />
                    </CardContent>
                </Card>
            </IndividualsLayout>
        </AppLayout>
    );
}
