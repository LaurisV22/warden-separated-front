import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, BlockchainWallet, BlockchainTransaction } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import CorporatesLayout from '@/Layouts/Corporates/Layout';
import TextLink from '@/components/TextLink';
import { ArrowLeftIcon } from 'lucide-react';
import { AccountStatisticsCards } from '@/components/Accounts/AccountStatisticsCards';
import { BlockchainWalletDetails } from '@/components/Accounts/BlockchainWalletDetails';
import { BlockchainTransactionsTable } from '@/components/Accounts/BlockchainTransactionsTable';

export default function Show() {
    const { corporate, wallet, transactions } = usePage<{
        wallet: BlockchainWallet;
        transactions: BlockchainTransaction[];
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
            title: wallet.network,
            href: '',
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`${wallet.network} - Blockchain Wallet`} />

            <CorporatesLayout corporate={corporate}>
                <div className="space-y-4 lg:space-y-8">
                    <TextLink href={`/corporates/${corporate.id}/accounts`} className="inline-flex">
                        <ArrowLeftIcon className="size-5" />
                        Back
                    </TextLink>

                    <BlockchainWalletDetails wallet={wallet} />
                    <AccountStatisticsCards account={wallet} />

                    <Card>
                        <CardContent className="px-0">
                            <BlockchainTransactionsTable
                                transactions={transactions}
                                entityType="corporates"
                                entityId={corporate.id}
                                walletId={wallet.id}
                            />
                        </CardContent>
                    </Card>
                </div>
            </CorporatesLayout>
        </AppLayout>
    );
}
