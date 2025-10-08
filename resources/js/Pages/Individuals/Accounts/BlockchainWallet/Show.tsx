import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, BlockchainWallet, BlockchainTransaction } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import IndividualsLayout from '@/Layouts/Individuals/Layout';
import { ArrowLeftIcon } from 'lucide-react';
import TextLink from '@/components/TextLink';
import { AccountStatisticsCards } from '@/components/Accounts/AccountStatisticsCards';
import { BlockchainWalletDetails } from '@/components/Accounts/BlockchainWalletDetails';
import { BlockchainTransactionsTable } from '@/components/Accounts/BlockchainTransactionsTable';

export default function Show() {
    const { individual, wallet, transactions } = usePage<{
        wallet: BlockchainWallet;
        transactions: BlockchainTransaction[];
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
            title: `${wallet.network} Wallet`,
            href: '',
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`${wallet.network} Wallet`} />

            <IndividualsLayout individual={individual}>
                <div className="space-y-4 lg:space-y-8">
                    <TextLink href={`/individuals/${individual.id}/accounts`} className="inline-flex">
                        <ArrowLeftIcon className="size-5" />
                        Back
                    </TextLink>

                    <BlockchainWalletDetails wallet={wallet} />
                    <AccountStatisticsCards account={wallet} />

                    <Card>
                        <CardContent className="px-0">
                            <BlockchainTransactionsTable
                                transactions={transactions}
                                entityType="individuals"
                                entityId={individual.id}
                                walletId={wallet.id}
                            />
                        </CardContent>
                    </Card>
                </div>
            </IndividualsLayout>
        </AppLayout>
    );
}
