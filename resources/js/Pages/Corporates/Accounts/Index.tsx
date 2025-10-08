import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, Account } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import CorporatesLayout from '@/Layouts/Corporates/Layout';
import { AccountsTable } from '@/components/Accounts/AccountsTable';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Corporates',
        href: '/corporates',
    },
    {
        title: 'Accounts',
        href: '',
    },
];

export default function Index() {
    const { corporate, accounts } = usePage<{ accounts: Account[] }>().props;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Accounts" />

            <CorporatesLayout corporate={corporate}>
                <Card>
                    <CardContent className="px-0">
                        <AccountsTable
                            accounts={accounts}
                            entityType="corporates"
                            entityId={corporate.id}
                        />
                    </CardContent>
                </Card>
            </CorporatesLayout>
        </AppLayout>
    );
}
