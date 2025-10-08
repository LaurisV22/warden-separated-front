import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, BankAccount, BankTransaction } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import CorporatesLayout from '@/Layouts/Corporates/Layout';
import TextLink from '@/components/TextLink';
import { ArrowLeftIcon } from 'lucide-react';
import { AccountStatisticsCards } from '@/components/Accounts/AccountStatisticsCards';
import { BankAccountDetails } from '@/components/Accounts/BankAccountDetails';
import { BankTransactionsTable } from '@/components/Accounts/BankTransactionsTable';

export default function Show() {
    const { corporate, account, transactions } = usePage<{
        account: BankAccount;
        transactions: BankTransaction[];
    }>().props;

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Corporates',
            href: '/corporates',
        },
        {
            title: 'Accounts',
            href: `/corporates/${corporate.id}/accounts`,
        },
        {
            title: account.bank_name,
            href: '',
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`${account.bank_name} - Bank Account`} />

            <CorporatesLayout corporate={corporate}>
                <div className="space-y-4 lg:space-y-8">
                    <TextLink href={`/corporates/${corporate.id}/accounts`} className="inline-flex">
                        <ArrowLeftIcon className="size-5" />
                        Back
                    </TextLink>

                    <BankAccountDetails account={account} />
                    <AccountStatisticsCards account={account} />

                    <Card>
                        <CardContent className="px-0">
                            <BankTransactionsTable
                                transactions={transactions}
                                entityType="corporates"
                                entityId={corporate.id}
                                accountId={account.id}
                            />
                        </CardContent>
                    </Card>
                </div>
            </CorporatesLayout>
        </AppLayout>
    );
}
