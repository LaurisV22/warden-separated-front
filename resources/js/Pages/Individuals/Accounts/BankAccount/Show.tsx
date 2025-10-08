import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, BankAccount, BankTransaction } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import IndividualsLayout from '@/Layouts/Individuals/Layout';
import TextLink from '@/components/TextLink';
import { ArrowLeftIcon } from 'lucide-react';
import { AccountStatisticsCards } from '@/components/Accounts/AccountStatisticsCards';
import { BankAccountDetails } from '@/components/Accounts/BankAccountDetails';
import { BankTransactionsTable } from '@/components/Accounts/BankTransactionsTable';

export default function Show() {
    const { individual, account, transactions } = usePage<{
        account: BankAccount;
        transactions: BankTransaction[];
    }>().props;

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Individuals',
            href: '/individuals',
        },
        {
            title: 'Accounts',
            href: `/individuals/${individual.id}/accounts`,
        },
        {
            title: account.bank_name,
            href: '',
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`${account.bank_name} - Bank Account`} />

            <IndividualsLayout individual={individual}>
                <div className="space-y-4 lg:space-y-8">
                    <TextLink href={`/individuals/${individual.id}/accounts`} className="inline-flex">
                        <ArrowLeftIcon className="size-5" />
                        Back
                    </TextLink>

                    <BankAccountDetails account={account} />
                    <AccountStatisticsCards account={account} />

                    <Card>
                        <CardContent className="px-0">
                            <BankTransactionsTable
                                transactions={transactions}
                                entityType="individuals"
                                entityId={individual.id}
                                accountId={account.id}
                            />
                        </CardContent>
                    </Card>
                </div>
            </IndividualsLayout>
        </AppLayout>
    );
}
